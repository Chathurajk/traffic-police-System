<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

// Get user's fines with status
$user_id = $_SESSION['user_id'];

// Get filter parameters
$status = isset($_GET['status']) ? $_GET['status'] : 'all';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

// Build query based on filters
$query = "SELECT f.*, 
          DATE_FORMAT(f.created_at, '%M %d, %Y') as fine_date,
          DATE_FORMAT(f.due_date, '%M %d, %Y') as formatted_due_date,
          DATE_FORMAT(f.paid_at, '%M %d, %Y %h:%i %p') as payment_date,
          DATEDIFF(f.due_date, CURDATE()) as days_remaining
          FROM fines f 
          WHERE f.user_id = ?";

// Add status filter
if ($status !== 'all') {
    $query .= " AND f.status = ?";
}

// Add sorting
$query .= " ORDER BY " . ($sort === 'newest' ? "f.created_at DESC" : "f.created_at ASC");

$stmt = $conn->prepare($query);

if ($status !== 'all') {
    $stmt->bind_param("is", $user_id, $status);
} else {
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();
$fines = $result->fetch_all(MYSQLI_ASSOC);

// Get statistics
$stats_query = "SELECT 
                COUNT(*) as total_fines,
                SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_fines,
                SUM(CASE WHEN status != 'paid' THEN 1 ELSE 0 END) as pending_fines,
                SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as total_paid,
                SUM(CASE WHEN status != 'paid' THEN amount ELSE 0 END) as total_pending
                FROM fines 
                WHERE user_id = ?";

$stmt = $conn->prepare($stats_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();

include_once '../header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fine History - Fines Lanka</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --primary-color: #0a1e3c;
            --secondary-color: #1a3b6d;
            --accent-color: #2d5ba9;
            --text-light: #ffffff;
            --success-color: #00c853;
            --warning-color: #ffd600;
            --danger-color: #d50000;
            --border-radius: 15px;
            --card-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            --gradient-light: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
        }

        .history-container {
            padding: 2rem;
            margin-top: 60px;
            min-height: 100vh;
            background: var(--primary-color);
            color: var(--text-light);
        }

        .page-header {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
            animation: fadeInDown 0.8s ease-out;
        }

        .page-header h2 {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.8rem;
        }

        .page-header h2 i {
            color: var(--accent-color);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
            animation: fadeIn 1s ease-out;
        }

        .stat-card {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
            animation: float 6s ease-in-out infinite;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.05) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            transform: rotate(45deg);
            animation: shimmer 3s infinite;
            pointer-events: none;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 600;
            margin: 0.5rem 0;
            background: linear-gradient(45deg, var(--accent-color), #4a8eff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            animation: pulse 2s infinite;
        }

        .stat-label {
            opacity: 0.7;
            font-size: 0.9rem;
        }

        .filters {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .filter-select {
            padding: 0.75rem 1rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.05), 
                rgba(255, 255, 255, 0.02)
            );
            color: var(--text-light);
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--accent-color);
        }

        .filter-select:hover {
            border-color: var(--accent-color);
            box-shadow: 0 4px 20px rgba(45, 91, 169, 0.2);
        }

        .fine-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .fine-card {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
            animation: slideIn 0.5s forwards;
        }

        .fine-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .fine-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .fine-date {
            font-size: 0.9rem;
            opacity: 0.7;
        }

        .fine-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            position: relative;
            overflow: hidden;
        }

        .fine-status::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.1) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            transform: rotate(45deg);
            animation: shimmer 2s infinite;
            pointer-events: none;
        }

        .status-paid {
            background: linear-gradient(135deg, rgba(0, 200, 83, 0.2), rgba(0, 200, 83, 0.3));
            border: 1px solid rgba(0, 200, 83, 0.3);
        }

        .status-pending {
            background: linear-gradient(135deg, rgba(255, 214, 0, 0.2), rgba(255, 214, 0, 0.3));
            border: 1px solid rgba(255, 214, 0, 0.3);
        }

        .status-overdue {
            background: linear-gradient(135deg, rgba(213, 0, 0, 0.2), rgba(213, 0, 0, 0.3));
            border: 1px solid rgba(213, 0, 0, 0.3);
        }

        .fine-details {
            margin-bottom: 1rem;
        }

        .fine-detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            position: relative;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .fine-detail-row:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .detail-label {
            opacity: 0.7;
        }

        .detail-value {
            font-weight: 500;
            position: relative;
            padding-right: 20px;
        }

        .detail-value::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--accent-color);
            transition: width 0.3s ease;
        }

        .fine-detail-row:hover .detail-value::after {
            width: 100%;
        }

        .fine-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .action-button {
            flex: 1;
            padding: 0.75rem;
            border-radius: 8px;
            text-decoration: none;
            color: var(--text-light);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .action-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.2) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            transition: all 0.5s ease;
        }

        .action-button:hover::before {
            left: 100%;
        }

        .btn-pay {
            background: linear-gradient(135deg, var(--accent-color), #4a8eff);
            border: none;
            box-shadow: 0 4px 15px rgba(45, 91, 169, 0.3);
        }

        .btn-pay:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(45, 91, 169, 0.4);
        }

        .btn-receipt {
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.1), 
                rgba(255, 255, 255, 0.05)
            );
        }

        .btn-receipt:hover {
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.15), 
                rgba(255, 255, 255, 0.1)
            );
        }

        .no-fines {
            text-align: center;
            padding: 3rem;
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            backdrop-filter: blur(10px);
            animation: scaleIn 0.5s ease-out;
        }

        .no-fines i {
            font-size: 3rem;
            color: var(--accent-color);
            margin-bottom: 1rem;
        }

        .no-fines p {
            font-size: 1.2rem;
            margin: 0;
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .history-container {
                padding: 1rem;
            }

            .page-header {
                padding: 1.5rem;
            }

            .filters {
                flex-direction: column;
            }

            .filter-select {
                width: 100%;
            }
        }

        /* Enhanced Animations and Effects */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fine-card:nth-child(1) { animation-delay: 0.1s; }
        .fine-card:nth-child(2) { animation-delay: 0.2s; }
        .fine-card:nth-child(3) { animation-delay: 0.3s; }
        .fine-card:nth-child(4) { animation-delay: 0.4s; }

        .fine-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .fine-status {
            position: relative;
            overflow: hidden;
        }

        .fine-status::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.1) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            transform: rotate(45deg);
            animation: shimmer 2s infinite;
            pointer-events: none;
        }

        .status-paid {
            background: linear-gradient(135deg, rgba(0, 200, 83, 0.2), rgba(0, 200, 83, 0.3));
            border: 1px solid rgba(0, 200, 83, 0.3);
        }

        .status-pending {
            background: linear-gradient(135deg, rgba(255, 214, 0, 0.2), rgba(255, 214, 0, 0.3));
            border: 1px solid rgba(255, 214, 0, 0.3);
        }

        .status-overdue {
            background: linear-gradient(135deg, rgba(213, 0, 0, 0.2), rgba(213, 0, 0, 0.3));
            border: 1px solid rgba(213, 0, 0, 0.3);
        }

        .action-button {
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .action-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.2) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            transition: all 0.5s ease;
        }

        .action-button:hover::before {
            left: 100%;
        }

        .btn-pay {
            background: linear-gradient(135deg, var(--accent-color), #4a8eff);
            border: none;
            box-shadow: 0 4px 15px rgba(45, 91, 169, 0.3);
        }

        .btn-pay:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(45, 91, 169, 0.4);
        }

        .btn-receipt {
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.1), 
                rgba(255, 255, 255, 0.05)
            );
        }

        .btn-receipt:hover {
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.15), 
                rgba(255, 255, 255, 0.1)
            );
        }

        .filter-select {
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.05), 
                rgba(255, 255, 255, 0.02)
            );
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .filter-select:hover {
            border-color: var(--accent-color);
            box-shadow: 0 4px 20px rgba(45, 91, 169, 0.2);
        }

        .page-header {
            animation: fadeInDown 0.8s ease-out;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stats-grid {
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .no-fines {
            animation: scaleIn 0.5s ease-out;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .fine-detail-row {
            position: relative;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .fine-detail-row:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .detail-value {
            position: relative;
            padding-right: 20px;
        }

        .detail-value::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--accent-color);
            transition: width 0.3s ease;
        }

        .fine-detail-row:hover .detail-value::after {
            width: 100%;
        }

        /* Loading animation for initial page load */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--primary-color);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            animation: fadeOut 0.5s forwards 1s;
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                visibility: hidden;
            }
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            border-top-color: var(--accent-color);
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Add loading overlay -->
    <div class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    <div class="history-container">
        <div class="page-header">
            <h2><i class='bx bx-history'></i> Fine History</h2>
            <p>View and manage your fine records</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['total_fines']; ?></div>
                <div class="stat-label">Total Fines</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['paid_fines']; ?></div>
                <div class="stat-label">Paid Fines</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['pending_fines']; ?></div>
                <div class="stat-label">Pending Fines</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">Rs. <?php echo number_format($stats['total_pending'], 2); ?></div>
                <div class="stat-label">Amount Due</div>
            </div>
        </div>

        <div class="filters">
            <select class="filter-select" onchange="updateFilters()" id="statusFilter">
                <option value="all" <?php echo $status === 'all' ? 'selected' : ''; ?>>All Fines</option>
                <option value="paid" <?php echo $status === 'paid' ? 'selected' : ''; ?>>Paid</option>
                <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
            </select>
            <select class="filter-select" onchange="updateFilters()" id="sortFilter">
                <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                <option value="oldest" <?php echo $sort === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
            </select>
        </div>

        <?php if (empty($fines)): ?>
            <div class="no-fines">
                <i class='bx bx-check-circle'></i>
                <p>No fines found matching your filters.</p>
            </div>
        <?php else: ?>
            <div class="fine-cards">
                <?php foreach ($fines as $fine): ?>
                    <?php
                    $status_class = '';
                    $status_text = '';
                    
                    if ($fine['status'] === 'paid') {
                        $status_class = 'status-paid';
                        $status_text = 'Paid';
                    } elseif ($fine['days_remaining'] < 0) {
                        $status_class = 'status-overdue';
                        $status_text = 'Overdue';
                    } else {
                        $status_class = 'status-pending';
                        $status_text = 'Pending';
                    }
                    ?>
                    <div class="fine-card">
                        <div class="fine-header">
                            <span class="fine-date"><?php echo $fine['fine_date']; ?></span>
                            <span class="fine-status <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                        </div>
                        <div class="fine-details">
                            <div class="fine-detail-row">
                                <span class="detail-label">Vehicle No:</span>
                                <span class="detail-value"><?php echo htmlspecialchars($fine['vehicle_no']); ?></span>
                            </div>
                            <div class="fine-detail-row">
                                <span class="detail-label">Violation:</span>
                                <span class="detail-value"><?php echo htmlspecialchars($fine['violation']); ?></span>
                            </div>
                            <div class="fine-detail-row">
                                <span class="detail-label">Amount:</span>
                                <span class="detail-value">Rs. <?php echo number_format($fine['amount'], 2); ?></span>
                            </div>
                            <div class="fine-detail-row">
                                <span class="detail-label">Due Date:</span>
                                <span class="detail-value"><?php echo $fine['formatted_due_date']; ?></span>
                            </div>
                            <?php if ($fine['status'] !== 'paid' && $fine['days_remaining'] > 0): ?>
                                <div class="fine-detail-row">
                                    <span class="detail-label">Days Remaining:</span>
                                    <span class="detail-value"><?php echo $fine['days_remaining']; ?> days</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="fine-actions">
                            <?php if ($fine['status'] !== 'paid'): ?>
                                <a href="make_payment.php?fine_id=<?php echo $fine['id']; ?>" class="action-button btn-pay">
                                    <i class='bx bx-credit-card'></i> Pay Now
                                </a>
                            <?php else: ?>
                                <a href="download_receipt.php?fine_id=<?php echo $fine['id']; ?>" class="action-button btn-receipt">
                                    <i class='bx bx-download'></i> Download Receipt
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Add smooth scroll animation when filters change
        function smoothScrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Enhance filter updates with animation
        function updateFilters() {
            const status = document.getElementById('statusFilter').value;
            const sort = document.getElementById('sortFilter').value;
            
            // Add fade out animation
            document.querySelector('.fine-cards').style.opacity = '0';
            document.querySelector('.fine-cards').style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                window.location.href = `fine_history.php?status=${status}&sort=${sort}`;
            }, 300);
        }

        // Add animation classes to cards on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.fine-card');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1
            });

            cards.forEach(card => {
                observer.observe(card);
            });
        });
    </script>

    <?php include_once '../footer.php'; ?>
</body>
</html> 
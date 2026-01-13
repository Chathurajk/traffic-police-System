<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

// Get user's fines with status
$user_id = $_SESSION['user_id'];
$query = "SELECT f.*, 
          DATE_FORMAT(f.created_at, '%M %d, %Y') as fine_date,
          DATE_FORMAT(f.due_date, '%M %d, %Y') as formatted_due_date,
          DATEDIFF(f.due_date, CURDATE()) as days_remaining
          FROM fines f 
          WHERE f.user_id = ? 
          ORDER BY f.created_at DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$fines = $result->fetch_all(MYSQLI_ASSOC);

include_once '../header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Fine Status - Fines Lanka</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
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

        .status-container {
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

        .fine-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .fine-card {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
        }

        .fine-card:hover {
            transform: translateY(-5px);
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
        }

        .status-paid {
            background: rgba(0, 200, 83, 0.2);
            color: var(--success-color);
        }

        .status-pending {
            background: rgba(255, 214, 0, 0.2);
            color: var(--warning-color);
        }

        .status-overdue {
            background: rgba(213, 0, 0, 0.2);
            color: var(--danger-color);
        }

        .fine-details {
            margin-bottom: 1rem;
        }

        .fine-detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .detail-label {
            opacity: 0.7;
        }

        .detail-value {
            font-weight: 500;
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
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .btn-pay {
            background: var(--accent-color);
        }

        .btn-pay:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        .btn-receipt {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-receipt:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .no-fines {
            text-align: center;
            padding: 3rem;
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            backdrop-filter: blur(10px);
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
            .status-container {
                padding: 1rem;
            }

            .page-header {
                padding: 1.5rem;
            }

            .fine-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="status-container">
        <div class="page-header">
            <h2><i class='bx bx-search-alt-2'></i> Fine Status</h2>
            <p>View and manage your current fines</p>
        </div>

        <?php if (empty($fines)): ?>
            <div class="no-fines">
                <i class='bx bx-check-circle'></i>
                <p>You have no fines at the moment.</p>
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
                            <?php endif; ?>
                            <?php if ($fine['status'] === 'paid'): ?>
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

    <?php include_once '../footer.php'; ?>
</body>
</html> 
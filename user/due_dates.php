<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

// Get user's upcoming due dates for pending fines
$user_id = $_SESSION['user_id'];
$query = "SELECT f.*, 
          DATE_FORMAT(f.created_at, '%M %d, %Y') as fine_date,
          DATE_FORMAT(f.due_date, '%M %d, %Y') as formatted_due_date,
          DATEDIFF(f.due_date, CURDATE()) as days_remaining
          FROM fines f 
          WHERE f.user_id = ? AND f.status != 'paid'
          ORDER BY f.due_date ASC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$due_dates = $result->fetch_all(MYSQLI_ASSOC);

include_once '../header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Due Dates - Fines Lanka</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --primary-color: #0a1e3c;
            --secondary-color: #1a3b6d;
            --accent-color: #2d5ba9;
            --text-light: #ffffff;
            --warning-color: #ffd600;
            --danger-color: #d50000;
            --border-radius: 15px;
            --card-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            --gradient-light: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
        }

        .due-dates-container {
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

        .timeline {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            top: 0;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
            width: calc(50% - 30px);
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
        }

        .timeline-item:hover {
            transform: translateY(-5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: var(--accent-color);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
        }

        .timeline-item:nth-child(odd) {
            left: 0;
        }

        .timeline-item:nth-child(even) {
            left: 50%;
            margin-left: 30px;
        }

        .timeline-item:nth-child(odd)::before {
            right: -40px;
        }

        .timeline-item:nth-child(even)::before {
            left: -40px;
        }

        .due-date-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .countdown {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .urgent {
            background: rgba(213, 0, 0, 0.2);
            color: var(--danger-color);
        }

        .warning {
            background: rgba(255, 214, 0, 0.2);
            color: var(--warning-color);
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

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: var(--accent-color);
            color: var(--text-light);
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .action-button:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        .no-dues {
            text-align: center;
            padding: 3rem;
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            backdrop-filter: blur(10px);
            max-width: 600px;
            margin: 0 auto;
        }

        .no-dues i {
            font-size: 3rem;
            color: var(--accent-color);
            margin-bottom: 1rem;
        }

        .no-dues p {
            font-size: 1.2rem;
            margin: 0;
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .due-dates-container {
                padding: 1rem;
            }

            .timeline::before {
                left: 20px;
            }

            .timeline-item {
                width: calc(100% - 50px);
                margin-left: 50px !important;
            }

            .timeline-item::before {
                left: -30px !important;
            }

            .timeline-item:nth-child(odd),
            .timeline-item:nth-child(even) {
                left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="due-dates-container">
        <div class="page-header">
            <h2><i class='bx bx-calendar-exclamation'></i> Upcoming Due Dates</h2>
            <p>Track your fine payment deadlines</p>
        </div>

        <?php if (empty($due_dates)): ?>
            <div class="no-dues">
                <i class='bx bx-calendar-check'></i>
                <p>You have no pending fine payments.</p>
            </div>
        <?php else: ?>
            <div class="timeline">
                <?php foreach ($due_dates as $fine): ?>
                    <div class="timeline-item">
                        <div class="due-date-header">
                            <span class="detail-value"><?php echo $fine['formatted_due_date']; ?></span>
                            <?php if ($fine['days_remaining'] < 0): ?>
                                <span class="countdown urgent">Overdue</span>
                            <?php elseif ($fine['days_remaining'] <= 7): ?>
                                <span class="countdown urgent"><?php echo $fine['days_remaining']; ?> days left</span>
                            <?php else: ?>
                                <span class="countdown warning"><?php echo $fine['days_remaining']; ?> days left</span>
                            <?php endif; ?>
                        </div>
                        <div class="fine-details">
                            <div class="fine-detail-row">
                                <span class="detail-label">Fine Date:</span>
                                <span class="detail-value"><?php echo $fine['fine_date']; ?></span>
                            </div>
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
                        </div>
                        <a href="make_payment.php?fine_id=<?php echo $fine['id']; ?>" class="action-button">
                            <i class='bx bx-credit-card'></i> Pay Now
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php include_once '../footer.php'; ?>
</body>
</html> 
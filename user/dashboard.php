<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

// Get user statistics
$user_id = $_SESSION['user_id'];
$stats = [
    'total_fines' => 0, // You'll need to create fines table first
    'paid_fines' => 0,
    'pending_fines' => 0,
    'total_amount' => 0
];

include_once '../header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Fines Lanka</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --primary-color: #0a1e3c;
            --secondary-color: #1a3b6d;
            --accent-color: #2d5ba9;
            --text-light: #ffffff;
            --text-dark: #333333;
            --success-color: #00c853;
            --warning-color: #ffd600;
            --danger-color: #d50000;
            --transition: all 0.3s ease;
            --border-radius: 15px;
            --card-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            --gradient-dark: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            --gradient-light: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
        }

        body {
            background: var(--primary-color);
            color: var(--text-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .dashboard-container {
            padding: 2rem;
            margin-top: 60px;
            min-height: 100vh;
            background: var(--primary-color);
            position: relative;
            overflow: hidden;
        }

        .dashboard-container::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: url('../images/pattern.png');
            opacity: 0.03;
            pointer-events: none;
        }

        .dashboard-header {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
        }

        .dashboard-header h2 {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.8rem;
            color: var(--text-light);
        }

        .dashboard-header h2 i {
            font-size: 2rem;
            color: var(--accent-color);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn-logout {
            background: rgba(220, 53, 69, 0.1);
            color: var(--text-light);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .btn-logout:hover {
            background: rgba(220, 53, 69, 0.2);
            transform: translateY(-2px);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.05);
        }

        .stat-card h4 {
            margin: 0 0 1rem 0;
            color: rgba(255, 255, 255, 0.7);
            font-size: 1rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: var(--text-light);
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .dashboard-card {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
            transition: var(--transition);
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.05);
        }

        .dashboard-card h3 {
            margin: 0 0 1.5rem 0;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.3rem;
        }

        .dashboard-card h3 i {
            color: var(--accent-color);
            font-size: 1.5rem;
        }

        .dashboard-card ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .dashboard-card ul li {
            margin-bottom: 1rem;
        }

        .dashboard-card ul li:last-child {
            margin-bottom: 0;
        }

        .dashboard-card ul li a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .dashboard-card ul li a:hover {
            background: var(--accent-color);
            color: var(--text-light);
            transform: translateX(5px);
        }

        .dashboard-card ul li a i {
            font-size: 1.2rem;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1rem;
            }

            .dashboard-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .dashboard-header h2 {
                justify-content: center;
            }

            .user-info {
                flex-direction: column;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .stat-card {
                text-align: center;
            }
        }

        .welcome-text {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: var(--accent-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            box-shadow: 0 0 20px rgba(45, 91, 169, 0.3);
        }

        .stat-icon i {
            font-size: 24px;
            color: white;
        }

        .quick-actions {
            margin-bottom: 2rem;
        }

        .quick-actions h3 {
            color: var(--text-light);
            margin-bottom: 1rem;
            font-size: 1.3rem;
            opacity: 0.9;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
        }

        .action-card {
            background: rgba(255, 255, 255, 0.9);
            color: #000;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .action-icon {
            width: 50px;
            height: 50px;
            background: var(--accent-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .action-icon i {
            font-size: 24px;
            color: white;
        }

        .action-details {
            flex: 1;
        }

        .action-details h4 {
            color: #000;
            margin: 0 0 0.5rem 0;
            font-size: 1.1rem;
        }

        .action-details p {
            color: #444;
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .card-description {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 1.2rem;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        @media (max-width: 768px) {
            .actions-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h2><i class='bx bxs-dashboard'></i> User Dashboard</h2>
            <div class="user-info">
                <span class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3><i class='bx bxs-flag-alt'></i> Fine Status</h3>
                <p class="card-description">Check the status of your current fines and due dates</p>
                <ul>
                    <li><a href="check_status.php"><i class='bx bx-search-alt-2'></i> Check Current Status</a></li>
                    <li><a href="due_dates.php"><i class='bx bx-calendar'></i> View Due Dates</a></li>
                </ul>
            </div>

            <div class="dashboard-card">
                <h3><i class='bx bxs-file'></i> Fine History</h3>
                <p class="card-description">Access your complete fine history and payment receipts</p>
                <ul>
                    <li><a href="fine_history.php"><i class='bx bx-history'></i> View All Fines</a></li>
                </ul>
            </div>
        </div>

        <div class="quick-actions">
            <h3>Quick Links</h3>
            <div class="actions-grid">
                <a href="check_status.php" class="action-card">
                    <div class="action-icon">
                        <i class='bx bx-search-alt'></i>
                    </div>
                    <div class="action-details">
                        <h4>Check Fine Status</h4>
                        <p>View status of your traffic fines</p>
                    </div>
                </a>
                
                <a href="make_payment.php" class="action-card">
                    <div class="action-icon">
                        <i class='bx bx-credit-card'></i>
                    </div>
                    <div class="action-details">
                        <h4>Make Payment</h4>
                        <p>Pay your pending traffic fines</p>
                    </div>
                </a>
                
                <a href="fine_history.php" class="action-card">
                    <div class="action-icon">
                        <i class='bx bx-history'></i>
                    </div>
                    <div class="action-details">
                        <h4>Fine History</h4>
                        <p>View your complete fine history</p>
                    </div>
                </a>
                
                <a href="view-notices.php" class="action-card">
                    <div class="action-icon">
                        <i class='bx bx-bell'></i>
                    </div>
                    <div class="action-details">
                        <h4>Traffic Notices</h4>
                        <p>View latest regulations & updates</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <?php include_once '../footer.php'; ?>
</body>
</html> 
<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is an officer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') {
    header('Location: ../login.php');
    exit();
}

// Get officer's statistics
$officer_id = $_SESSION['user_id'];
$stats = [
    'total_fines' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM fines WHERE officer_id = $officer_id"))['count'],
    'today_fines' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM fines WHERE officer_id = $officer_id AND DATE(created_at) = CURDATE()"))['count'],
    'total_violators' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as count FROM fines WHERE officer_id = $officer_id"))['count'],
    'pending_emails' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM fines WHERE officer_id = $officer_id AND email_status = 'not_sent'"))['count']
];

include '../header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Officer Dashboard</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- <style>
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
        }

        .officer-dashboard {
            padding: 2rem;
            margin-top: 60px;
            min-height: 100vh;
            background: var(--primary-color);
            position: relative;
            overflow: hidden;
        }

        .officer-dashboard::before {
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

        .welcome-section {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 3rem;
            margin-bottom: 3rem;
            color: var(--text-light);
            position: relative;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 300px;
            background: url('../images/pattern.png');
            opacity: 0.05;
            animation: rotate 60s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .welcome-content h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
            color: var(--text-light);
        }

        .welcome-content h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 80px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
            box-shadow: 0 0 10px rgba(45, 91, 169, 0.5);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: var(--accent-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            position: relative;
            box-shadow: 0 0 20px rgba(45, 91, 169, 0.3);
        }

        .stat-icon::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: inherit;
            border-radius: inherit;
            opacity: 0.3;
            transform: scale(1.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1.3); opacity: 0.3; }
            50% { transform: scale(1.6); opacity: 0.1; }
            100% { transform: scale(1.3); opacity: 0.3; }
        }

        .stat-icon i {
            font-size: 28px;
            color: white;
        }

        .stat-info h3 {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            opacity: 0.9;
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: bold;
            color: var(--text-light);
            margin-bottom: 0.5rem;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
        }

        .functions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .function-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: var(--border-radius);
            overflow: hidden;
            position: relative;
            height: 280px;
            transition: var(--transition);
            box-shadow: var(--card-shadow);
            cursor: pointer;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .function-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .function-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0.05;
            transition: var(--transition);
        }

        .function-card:hover .function-bg {
            opacity: 0.08;
            transform: scale(1.1);
        }

        .function-content {
            position: relative;
            z-index: 1;
            padding: 2rem;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .function-icon {
            width: 70px;
            height: 70px;
            background: var(--accent-color);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 0 20px rgba(45, 91, 169, 0.3);
        }

        .function-icon i {
            font-size: 32px;
            color: white;
            transition: var(--transition);
        }

        .function-card:hover .function-icon i {
            transform: scale(1.2);
        }

        .function-title {
            font-size: 1.5rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .function-description {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .function-action {
            margin-top: auto;
            color: var(--text-light);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(45, 91, 169, 0.2);
            padding: 0.75rem 1.25rem;
            border-radius: 8px;
            transition: var(--transition);
        }

        .function-card:hover .function-action {
            background: var(--accent-color);
            transform: translateY(-2px);
            box-shadow: 0 0 15px rgba(45, 91, 169, 0.4);
        }

        .function-action i {
            transition: var(--transition);
            color: var(--text-light);
            font-size: 1.25rem;
        }

        .function-card:hover .function-action i {
            transform: translateX(5px);
            color: var(--text-light);
        }

        @media (max-width: 768px) {
            .officer-dashboard {
                padding: 1rem;
            }

            .welcome-section {
                padding: 2rem;
            }

            .welcome-content h1 {
                font-size: 2rem;
            }

            .stat-card {
                padding: 1.5rem;
            }

            .function-card {
                height: auto;
                min-height: 250px;
            }
        }
    </style> -->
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
        }

        .officer-dashboard {
            padding: 2rem;
            margin-top: 60px;
            min-height: 100vh;
            background: var(--primary-color);
            position: relative;
            overflow: hidden;
        }

        .officer-dashboard::before {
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

        .welcome-section {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 3rem;
            margin-bottom: 3rem;
            color: var(--text-light);
            position: relative;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 300px;
            background: url('../images/pattern.png');
            opacity: 0.05;
            animation: rotate 60s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .welcome-content h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
            color: var(--text-light);
        }

        .welcome-content h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 80px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
            box-shadow: 0 0 10px rgba(45, 91, 169, 0.5);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: var(--accent-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            position: relative;
            box-shadow: 0 0 20px rgba(45, 91, 169, 0.3);
        }

        .stat-icon::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: inherit;
            border-radius: inherit;
            opacity: 0.3;
            transform: scale(1.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1.3); opacity: 0.3; }
            50% { transform: scale(1.6); opacity: 0.1; }
            100% { transform: scale(1.3); opacity: 0.3; }
        }

        .stat-icon i {
            font-size: 28px;
            color: white;
        }

        .stat-info h3 {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            opacity: 0.9;
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: bold;
            color: var(--text-light);
            margin-bottom: 0.5rem;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
        }

        .functions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .function-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: var(--border-radius);
            overflow: hidden;
            position: relative;
            height: 280px;
            transition: var(--transition);
            box-shadow: var(--card-shadow);
            cursor: pointer;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .function-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .function-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0.05;
            transition: var(--transition);
        }

        .function-card:hover .function-bg {
            opacity: 0.08;
            transform: scale(1.1);
        }

        .function-content {
            position: relative;
            z-index: 1;
            padding: 2rem;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .function-icon {
            width: 70px;
            height: 70px;
            background: var(--accent-color);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 0 20px rgba(45, 91, 169, 0.3);
        }

        .function-icon i {
            font-size: 32px;
            color: white;
            transition: var(--transition);
        }

        .function-card:hover .function-icon i {
            transform: scale(1.2);
        }

        .function-title {
            font-size: 1.5rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .function-description {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .function-action {
            margin-top: auto;
            color: var(--text-light);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(45, 91, 169, 0.2);
            padding: 0.75rem 1.25rem;
            border-radius: 8px;
            transition: var(--transition);
        }

        .function-card:hover .function-action {
            background: var(--accent-color);
            transform: translateY(-2px);
            box-shadow: 0 0 15px rgba(45, 91, 169, 0.4);
        }

        .function-action i {
            transition: var(--transition);
            color: var(--text-light);
            font-size: 1.25rem;
        }

        .function-card:hover .function-action i {
            transform: translateX(5px);
            color: var(--text-light);
        }

        .function-details {
            color: #ffffff;
            margin-bottom: 1.5rem;
        }

        .function-details h3 {
            font-size: 1.5rem;
            color: #ffffff;
            margin-bottom: 0.8rem;
            font-weight: 600;
        }

        .function-details p {
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.5;
            font-size: 1rem;
        }

        .function-arrow {
            margin-top: auto;
            align-self: flex-end;
            width: 40px;
            height: 40px;
            background: rgba(45, 91, 169, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .function-arrow i {
            color: #ffffff;
            font-size: 22px;
            transition: var(--transition);
        }

        .function-card:hover .function-arrow {
            background: var(--accent-color);
            transform: translateX(5px);
        }

        .function-card:hover .function-arrow i {
            transform: translateX(2px);
        }

        @media (max-width: 768px) {
            .officer-dashboard {
                padding: 1rem;
            }

            .welcome-section {
                padding: 2rem;
            }

            .welcome-content h1 {
                font-size: 2rem;
            }

            .stat-card {
                padding: 1.5rem;
            }

            .function-card {
                height: auto;
                min-height: 250px;
            }
        }
    </style>
</head>
<body>
    <div class="officer-dashboard">
        <div class="welcome-section">
            <div class="welcome-content">
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
                <p>Manage traffic violations and fines efficiently</p>
            </div>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class='bx bxs-receipt'></i>
                </div>
                <div class="stat-info">
                    <h3>Total Fines Issued</h3>
                    <p class="stat-value"><?php echo $stats['total_fines']; ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class='bx bxs-calendar'></i>
                </div>
                <div class="stat-info">
                    <h3>Today's Fines</h3>
                    <p class="stat-value"><?php echo $stats['today_fines']; ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class='bx bxs-user'></i>
                </div>
                <div class="stat-info">
                    <h3>Total Violators</h3>
                    <p class="stat-value"><?php echo $stats['total_violators']; ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class='bx bxs-envelope'></i>
                </div>
                <div class="stat-info">
                    <h3>Pending Emails</h3>
                    <p class="stat-value"><?php echo $stats['pending_emails']; ?></p>
                </div>
            </div>
        </div>

        <div class="functions-grid">
            <a href="add-fine.php" class="function-card">
                <div class="function-bg" style="background-image: url('../images/add-fine.jpg');"></div>
                <div class="function-content">
                    <div class="function-icon">
                        <i class='bx bx-receipt'></i>
                    </div>
                    <div class="function-details">
                        <h3>Add Fine</h3>
                        <p>Create and issue new traffic fines to violators</p>
                    </div>
                    <div class="function-arrow">
                        <i class='bx bx-chevron-right'></i>
                    </div>
                </div>
            </a>
            
            <a href="register-violator.php" class="function-card">
                <div class="function-bg" style="background-image: url('../images/register-violator.jpg');"></div>
                <div class="function-content">
                    <div class="function-icon">
                        <i class='bx bx-user-plus'></i>
                    </div>
                    <div class="function-details">
                        <h3>Register Violator</h3>
                        <p>Add new violator to the system database</p>
                    </div>
                    <div class="function-arrow">
                        <i class='bx bx-chevron-right'></i>
                    </div>
                </div>
            </a>
            
            <a href="fine-history.php" class="function-card">
                <div class="function-bg" style="background-image: url('../images/fine-history.jpg');"></div>
                <div class="function-content">
                    <div class="function-icon">
                        <i class='bx bx-history'></i>
                    </div>
                    <div class="function-details">
                        <h3>Fine History</h3>
                        <p>View and manage all issued traffic fines</p>
                    </div>
                    <div class="function-arrow">
                        <i class='bx bx-chevron-right'></i>
                    </div>
                </div>
            </a>

            <a href="view-notices.php" class="function-card">
                <div class="function-bg" style="background-image: url('../images/notice.jpg');"></div>
                <div class="function-content">
                    <div class="function-icon">
                        <i class='bx bx-bell'></i>
                    </div>
                    <div class="function-details">
                        <h3>Traffic Notices</h3>
                        <p>View latest regulations, penalties, and announcements</p>
                    </div>
                    <div class="function-arrow">
                        <i class='bx bx-chevron-right'></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <?php include '../footer.php'; ?>
</body>
</html> 
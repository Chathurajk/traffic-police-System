<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get admin details
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Get admin statistics
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM fines) as total_fines,
    (SELECT COUNT(*) FROM fines WHERE status = 'paid') as paid_fines,
    (SELECT COUNT(*) FROM fines WHERE status = 'pending') as pending_fines,
    (SELECT COUNT(*) FROM users WHERE role = 'officer') as total_officers";
$result = $conn->query($stats_query);
$stats = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile - Traffic Fine Management System</title>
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: var(--primary-color);
            color: var(--text-light);
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .profile-section {
            background: var(--secondary-color);
            border-radius: var(--border-radius);
            padding: 3rem 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
        }

        .profile-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--gradient-light);
            pointer-events: none;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 3rem;
            position: relative;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            background: var(--accent-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border: 4px solid rgba(255, 255, 255, 0.1);
        }

        .profile-avatar i {
            font-size: 3.5rem;
            color: var(--text-light);
        }

        .profile-info {
            flex: 1;
        }

        .profile-name {
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-light);
        }

        .profile-role {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 1rem;
        }

        .profile-email {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.9rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 2rem;
            margin-top: 2.5rem;
            padding: 1rem;
        }

        .stat-card {
            background: #061428;
            border-radius: var(--border-radius);
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            border: 1px solid rgba(45, 91, 169, 0.3);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(145deg, rgba(26, 59, 109, 0.2), rgba(10, 30, 60, 0.1));
            border-radius: var(--border-radius);
            pointer-events: none;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            border-color: var(--accent-color);
            background: #051224;
        }

        .stat-icon {
            font-size: 3rem;
            color: var(--accent-color);
            margin-bottom: 1.5rem;
            position: relative;
            text-shadow: 0 2px 10px rgba(45, 91, 169, 0.5);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-light);
            margin-bottom: 1rem;
            position: relative;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.95);
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            font-weight: 500;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .quick-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.5rem;
            background: var(--accent-color);
            color: var(--text-light);
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            font-weight: 500;
        }

        .action-button:hover {
            background: #3d6cbd;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            .profile-avatar {
                margin: 0 auto;
            }

            .profile-name {
                font-size: 1.8rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="container">
        <div class="profile-section">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class='bx bxs-shield-alt-2'></i>
                </div>
                <div class="profile-info">
                    <h1 class="profile-name"><?php echo htmlspecialchars($user['username']); ?></h1>
                    <div class="profile-role">System Administrator</div>
                    <div class="profile-email">
                        <i class='bx bxs-envelope'></i>
                        <?php echo htmlspecialchars($user['email']); ?>
                    </div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class='bx bxs-receipt'></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['total_fines']; ?></div>
                    <div class="stat-label">Total Fines</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class='bx bxs-check-circle'></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['paid_fines']; ?></div>
                    <div class="stat-label">Paid Fines</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class='bx bxs-time'></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['pending_fines']; ?></div>
                    <div class="stat-label">Pending Fines</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class='bx bxs-user-badge'></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['total_officers']; ?></div>
                    <div class="stat-label">Total Officers</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 
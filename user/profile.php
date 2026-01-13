<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

// Get user details
$user_id = $_SESSION['user_id'];
$query = "SELECT u.*, 
          DATE_FORMAT(u.created_at, '%M %d, %Y') as join_date
          FROM users u 
          WHERE u.id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Get user statistics
$stats_query = "SELECT 
                COUNT(*) as total_fines,
                SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_fines,
                SUM(CASE WHEN status != 'paid' THEN 1 ELSE 0 END) as pending_fines,
                SUM(amount) as total_amount,
                SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as total_paid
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
    <title>My Profile - Fines Lanka</title>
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

        .profile-container {
            padding: 2rem;
            margin-top: 60px;
            min-height: 100vh;
            background: var(--primary-color);
            color: var(--text-light);
        }

        .profile-header {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            gap: 2rem;
            animation: fadeIn 0.8s ease-out;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            background: var(--gradient-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
            animation: float 6s ease-in-out infinite;
        }

        .profile-avatar i {
            font-size: 4rem;
            color: var(--accent-color);
        }

        .profile-info h2 {
            margin: 0;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .profile-info p {
            margin: 0.5rem 0 0 0;
            opacity: 0.8;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .profile-details, .profile-stats {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
            animation: slideIn 0.5s ease-out;
        }

        .profile-section {
            margin-bottom: 1.5rem;
        }

        .profile-section:last-child {
            margin-bottom: 0;
        }

        .profile-section h3 {
            margin: 0 0 1rem 0;
            color: var(--accent-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin-bottom: 0.5rem;
            background: rgba(255, 255, 255, 0.03);
        }

        .detail-row:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(5px);
        }

        .detail-label {
            opacity: 0.7;
        }

        .detail-value {
            font-weight: 500;
        }

        .stat-card {
            padding: 1rem;
            border-radius: var(--border-radius);
            background: rgba(255, 255, 255, 0.03);
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateY(-3px);
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
            background: linear-gradient(45deg, var(--accent-color), #4a8eff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .stat-label {
            opacity: 0.7;
            font-size: 0.9rem;
        }

        .edit-profile-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.5rem;
            background: var(--accent-color);
            color: var(--text-light);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            margin-top: 1rem;
        }

        .edit-profile-btn:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        @media (max-width: 768px) {
            .profile-container {
                padding: 1rem;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
                padding: 1.5rem;
            }

            .profile-grid {
                grid-template-columns: 1fr;
            }

            .profile-avatar {
                width: 100px;
                height: 100px;
            }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <i class='bx bxs-user'></i>
            </div>
            <div class="profile-info">
                <h2><?php echo htmlspecialchars($user['username']); ?></h2>
                <p>Member since <?php echo $user['join_date']; ?></p>
                <button class="edit-profile-btn" onclick="location.href='edit_profile.php'">
                    <i class='bx bxs-edit'></i> Edit Profile
                </button>
            </div>
        </div>

        <div class="profile-grid">
            <div class="profile-details">
                <div class="profile-section">
                    <h3><i class='bx bxs-user-detail'></i> Personal Information</h3>
                    <div class="detail-row">
                        <span class="detail-label">Email</span>
                        <span class="detail-value"><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>
                </div>

                <div class="profile-section">
                    <h3><i class='bx bxs-id-card'></i> License Information</h3>
                    <div class="detail-row">
                        <span class="detail-label">License Number</span>
                        <span class="detail-value"><?php echo htmlspecialchars($user['license_number']); ?></span>
                    </div>
                </div>
            </div>

            <div class="profile-stats">
                <div class="profile-section">
                    <h3><i class='bx bxs-dashboard'></i> Statistics</h3>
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
                        <div class="stat-value">Rs. <?php echo number_format($stats['total_paid'], 2); ?></div>
                        <div class="stat-label">Total Amount Paid</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once '../footer.php'; ?>
</body>
</html> 
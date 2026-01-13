<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Get statistics
$stats = [
    'police_stations' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM police_stations"))['count'],
    'officers' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'officer'"))['count'],
    'total_fines' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM fines"))['count'],
    'active_notices' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM notices"))['count'],
    'violations' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM violations"))['count']
];

// Include header
include '../header.php';
?>

<div class="admin-dashboard">
    <!-- Welcome Section with Background -->
    <div class="dashboard-welcome">
        <div class="welcome-content">
            <h1>Welcome Back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <p>Manage and monitor the traffic fine system efficiently</p>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon">
                <i class='bx bxs-buildings'></i>
            </div>
            <div class="stat-info">
                <h3>Police Stations</h3>
                <p class="stat-value"><?php echo $stats['police_stations']; ?></p>
            </div>
            <div class="stat-progress">
                <div class="progress-bar" style="width: <?php echo min(($stats['police_stations'] / 100) * 100, 100); ?>%"></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class='bx bxs-user-badge'></i>
            </div>
            <div class="stat-info">
                <h3>Traffic Officers</h3>
                <p class="stat-value"><?php echo $stats['officers']; ?></p>
            </div>
            <div class="stat-progress">
                <div class="progress-bar" style="width: <?php echo min(($stats['officers'] / 200) * 100, 100); ?>%"></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class='bx bxs-receipt'></i>
            </div>
            <div class="stat-info">
                <h3>Total Fines</h3>
                <p class="stat-value"><?php echo $stats['total_fines']; ?></p>
            </div>
            <div class="stat-progress">
                <div class="progress-bar" style="width: <?php echo min(($stats['total_fines'] / 1000) * 100, 100); ?>%"></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class='bx bxs-bell'></i>
            </div>
            <div class="stat-info">
                <h3>Active Notices</h3>
                <p class="stat-value"><?php echo $stats['active_notices']; ?></p>
            </div>
            <div class="stat-progress">
                <div class="progress-bar" style="width: <?php echo min(($stats['active_notices'] / 50) * 100, 100); ?>%"></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class='bx bxs-error-circle'></i>
            </div>
            <div class="stat-info">
                <h3>Violations</h3>
                <p class="stat-value"><?php echo $stats['violations']; ?></p>
            </div>
            <div class="stat-progress">
                <div class="progress-bar" style="width: <?php echo min(($stats['violations'] / 500) * 100, 100); ?>%"></div>
            </div>
        </div>
    </div>

    <!-- Management Section -->
    <div class="management-section">
        <h2>Management Functions</h2>
        <div class="management-grid">
            <a href="police-station-registration.php" class="management-card">
                <div class="card-overlay"></div>
                <div class="card-icon">
                    <i class='bx bxs-buildings'></i>
                </div>
                <div class="card-content">
                    <h3>Police Station Registration</h3>
                    <p>Register and manage police station accounts in the system</p>
                    <span class="card-action">Manage <i class='bx bx-right-arrow-alt'></i></span>
                </div>
                <div class="card-bg" style="background-image: url('../images/police-station.jpg');"></div>
            </a>

            <a href="register-officer.php" class="management-card">
                <div class="card-overlay"></div>
                <div class="card-icon">
                    <i class='bx bxs-user-plus'></i>
                </div>
                <div class="card-content">
                    <h3>Register Traffic Officer</h3>
                    <p>Add new traffic officers to issue fines and manage violations</p>
                    <span class="card-action">Register <i class='bx bx-right-arrow-alt'></i></span>
                </div>
                <div class="card-bg" style="background-image: url('../images/traffic-officer.jpg');"></div>
            </a>

            <a href="remove-officer.php" class="management-card">
                <div class="card-overlay"></div>
                <div class="card-icon">
                    <i class='bx bxs-user-minus'></i>
                </div>
                <div class="card-content">
                    <h3>Remove Traffic Officer</h3>
                    <p>Remove officers who are no longer part of the system</p>
                    <span class="card-action">Manage <i class='bx bx-right-arrow-alt'></i></span>
                </div>
                <div class="card-bg" style="background-image: url('../images/remove-officer.jpg');"></div>
            </a>

            <a href="manage-fines.php" class="management-card">
                <div class="card-overlay"></div>
                <div class="card-icon">
                    <i class='bx bxs-receipt'></i>
                </div>
                <div class="card-content">
                    <h3>Manage Fines</h3>
                    <p>Handle fine extensions and dispute requests from users</p>
                    <span class="card-action">Manage <i class='bx bx-right-arrow-alt'></i></span>
                </div>
                <div class="card-bg" style="background-image: url('../images/manage-fines.jpg');"></div>
            </a>

            <a href="manage-violations.php" class="management-card">
                <div class="card-overlay"></div>
                <div class="card-icon">
                    <i class='bx bxs-error-circle'></i>
                </div>
                <div class="card-content">
                    <h3>Manage Violations</h3>
                    <p>Add, edit, and manage traffic violations and their associated fines</p>
                    <span class="card-action">Manage <i class='bx bx-right-arrow-alt'></i></span>
                </div>
                <div class="card-bg" style="background-image: url('../images/manage-violations.jpg');"></div>
            </a>

            <a href="manage-notice.php" class="management-card">
                <div class="card-overlay"></div>
                <div class="card-icon">
                    <i class='bx bxs-bell'></i>
                </div>
                <div class="card-content">
                    <h3>Manage Notice</h3>
                    <p>Update regulations and penalties information</p>
                    <span class="card-action">Manage <i class='bx bx-right-arrow-alt'></i></span>
                </div>
                <div class="card-bg" style="background-image: url('../images/notice.jpg');"></div>
            </a>
        </div>
    </div>
</div>

<style>
.admin-dashboard {
    padding: 2rem;
    margin-top: 60px;
    background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)),
                url('../images/dashboard-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    position: relative;
}

.dashboard-welcome {
    background: linear-gradient(135deg, var(--main-color), #000066);
    border-radius: 20px;
    padding: 3.5rem;
    margin-bottom: 2rem;
    color: white;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 139, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.1);
    background-image: url('../images/pattern.png');
    background-blend-mode: soft-light;
}

.welcome-content {
    position: relative;
    z-index: 1;
}

.welcome-content h1 {
    font-size: 2.8rem;
    margin-bottom: 1rem;
    color: white;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.welcome-content p {
    font-size: 1.2rem;
    opacity: 0.9;
}

.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1.5rem;
    margin-bottom: 3rem;
}

.stat-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    box-shadow: 0 4px 15px rgba(0, 0, 139, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 139, 0.2);
}

.stat-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--main-color), #000066);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.5rem;
}

.stat-icon i {
    font-size: 30px;
    color: white;
}

.stat-info h3 {
    color: #333;
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
}

.stat-value {
    font-size: 2rem;
    font-weight: bold;
    color: var(--main-color);
    margin-bottom: 0.5rem;
}

.stat-progress {
    height: 6px;
    background: #f0f0f0;
    border-radius: 3px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    background: linear-gradient(to right, var(--main-color), #000066);
    border-radius: 3px;
    transition: width 0.3s ease;
}

.management-section {
    padding: 2rem 0;
}

.management-section h2 {
    font-size: 2rem;
    color: #333;
    margin-bottom: 2rem;
    position: relative;
    display: inline-block;
}

.management-section h2::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 0;
    width: 80px;
    height: 4px;
    background: linear-gradient(to right, var(--main-color), #000066);
    border-radius: 2px;
}

.management-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.management-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    overflow: hidden;
    position: relative;
    height: 300px;
    display: flex;
    flex-direction: column;
    text-decoration: none;
    box-shadow: 0 4px 15px rgba(0, 0, 139, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
}

.management-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 30px rgba(0, 0, 139, 0.2);
}

.card-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, 
        rgba(0, 0, 0, 0.2),
        rgba(0, 0, 0, 0.6)
    );
    opacity: 0;
    transition: opacity 0.3s ease;
}

.management-card:hover .card-overlay {
    opacity: 1;
}

.card-bg {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-size: cover;
    background-position: center;
    opacity: 0.3;
    transition: all 0.3s ease;
}

.management-card:hover .card-bg {
    opacity: 0.5;
    transform: scale(1.1);
}

.card-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, var(--main-color), #000066);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 2rem;
    position: relative;
    z-index: 1;
    box-shadow: 0 4px 15px rgba(0, 0, 139, 0.2);
}

.card-icon i {
    font-size: 35px;
    color: white;
}

.card-content {
    padding: 0 2rem 2rem;
    position: relative;
    z-index: 1;
    margin-top: auto;
    background: linear-gradient(to bottom, 
        rgba(255, 255, 255, 0),
        rgba(255, 255, 255, 0.95) 20%
    );
}

.card-content h3 {
    color: var(--main-color);
    font-size: 1.5rem;
    margin-bottom: 1rem;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
}

.card-content p {
    color: #333;
    margin-bottom: 1.5rem;
    line-height: 1.6;
    font-weight: 500;
}

.card-action {
    color: var(--main-color);
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.9rem;
}

.card-action i {
    transition: transform 0.3s ease;
}

.management-card:hover .card-action i {
    transform: translateX(5px);
}

@media (max-width: 768px) {
    .admin-dashboard {
        padding: 1rem;
    }

    .dashboard-welcome {
        padding: 2rem;
    }

    .welcome-content h1 {
        font-size: 2rem;
    }

    .stat-card {
        padding: 1.2rem;
    }

    .management-card {
        height: 280px;
    }

    .card-icon {
        width: 60px;
        height: 60px;
        margin: 1.5rem;
    }

    .card-icon i {
        font-size: 30px;
    }

    .card-content {
        padding: 0 1.5rem 1.5rem;
    }

    .card-content h3 {
        font-size: 1.3rem;
    }
}
</style>

<?php include '../footer.php'; ?> 
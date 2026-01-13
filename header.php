<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinesLanka</title>
    <!-- CSS -->
    <link rel="stylesheet" href="/new_Finelanka/style.css">
    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <!-- Navbar-->
    <header>
        <a href="/new_Finelanka/index.php" class="logo">
            <img src="/new_Finelanka/images/finelogo.png" alt="">
        </a>

        <!-- Menu Icon-->
        <i class='bx bx-menu' id="menu-icon"></i>
        
        <!--Link-->
        <ul class="navbar">
            <?php if (isset($_SESSION['role'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li><a href="/new_Finelanka/admin/dashboard.php">Dashboard</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle">Manage <i class='bx bx-chevron-down'></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="/new_Finelanka/admin/police-station-registration.php">Police Station Registration</a></li>
                            <li><a href="/new_Finelanka/admin/register-officer.php">Register Traffic Officer</a></li>
                            <li><a href="/new_Finelanka/admin/remove-officer.php">Remove Traffic Officer</a></li>
                            <li><a href="/new_Finelanka/admin/manage-fines.php">Manage Fines</a></li>
                            <li><a href="/new_Finelanka/admin/manage-violations.php">Manage Violations</a></li>
                            <li><a href="/new_Finelanka/admin/manage-notices.php">Manage Notice</a></li>
                        </ul>
                    </li>
                <?php elseif ($_SESSION['role'] === 'officer'): ?>
                    <li><a href="/new_Finelanka/officer/dashboard.php">Dashboard</a></li>
                    <li><a href="/new_Finelanka/officer/view-notices.php">Notices</a></li>
                <?php else: ?>
                    <li><a href="/new_Finelanka/user/dashboard.php">Dashboard</a></li>
                    <li><a href="/new_Finelanka/user/view-notices.php">Notices</a></li>
                <?php endif; ?>
            <?php else: ?>
                <li><a href="/new_Finelanka/index.php">Home</a></li>
            <?php endif; ?>
            <li class="dropdown">
                <a href="#" class="dropdown-toggle">About <i class='bx bx-chevron-down'></i></a>
                <ul class="dropdown-menu">
                    <li><a href="/new_Finelanka/mission.php">Our Mission</a></li>
                    <li><a href="/new_Finelanka/security.php">Secure Platform</a></li>
                    <li><a href="/new_Finelanka/support.php">Customer Support</a></li>
                    <li><a href="/new_Finelanka/offence-form.php">Offence Form</a></li>

                </ul>
            </li>
            <li><a href="/new_Finelanka/contact.php">Contact</a></li>
        </ul>

        <!--Icons-->
        <div class="header-icon">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="user-icon">
                    <a href="/new_Finelanka/<?php echo $_SESSION['role']; ?>/profile.php">
                        <i class='bx bxs-user-circle'></i>
                    </a>
                </div>
                <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <div class="logout-icon">
                    <button type="button" id="logout-btn" class="logout-button">
                        <i class='bx bx-log-out'></i>
                    </button>
                </div>
            <?php else: ?>
                <div class="user-icon">
                    <a href="/new_Finelanka/login.php">
                        <i class='bx bxs-user-circle'></i>
                    </a>
                </div>
                <span>YOUR FINES</span>
            <?php endif; ?>
        </div>

    </header>

    <!-- Logout Popup -->
    <div class="popup-overlay" id="logout-popup">
        <div class="popup-box">
            <div class="popup-icon">
                <i class='bx bx-log-out'></i>
            </div>
            <h3 class="popup-title">Confirm Logout</h3>
            <p class="popup-message">Are you sure you want to log out of your account?</p>
            <div class="popup-buttons">
                <button type="button" class="popup-btn popup-btn-cancel" id="cancel-logout">Cancel</button>
                <button type="button" class="popup-btn popup-btn-confirm" id="confirm-logout">Logout</button>
            </div>
        </div>
    </div>

    <style>
    /* Popup Styles */
    .popup-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .popup-overlay.active {
        display: flex;
    }

    .popup-box {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        width: 90%;
        max-width: 400px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        position: relative;
    }

    .popup-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--main-color), #000066);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }

    .popup-icon i {
        font-size: 32px;
        color: white;
    }

    .popup-title {
        color: #333;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .popup-message {
        color: #666;
        margin-bottom: 2rem;
    }

    .popup-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
    }

    .popup-btn {
        padding: 0.8rem 1.5rem;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .popup-btn-cancel {
        background: #f0f0f0;
        color: #666;
    }

    .popup-btn-cancel:hover {
        background: #e0e0e0;
    }

    .popup-btn-confirm {
        background: linear-gradient(135deg, var(--main-color), #000066);
        color: white;
    }

    .popup-btn-confirm:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 139, 0.3);
    }

    /* Header Icon Styles */
    .logout-button {
        background: none;
        border: none;
        padding: 0.5rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: inherit;
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .logout-button:hover {
        background: rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .logout-button i {
        font-size: 1.5rem;
    }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const logoutBtn = document.getElementById('logout-btn');
        const logoutPopup = document.getElementById('logout-popup');
        const cancelLogout = document.getElementById('cancel-logout');
        const confirmLogout = document.getElementById('confirm-logout');

        if (logoutBtn && logoutPopup && cancelLogout && confirmLogout) {
            logoutBtn.addEventListener('click', function(e) {
                e.preventDefault();
                logoutPopup.classList.add('active');
            });

            cancelLogout.addEventListener('click', function() {
                logoutPopup.classList.remove('active');
            });

            confirmLogout.addEventListener('click', function() {
                window.location.href = '/new_Finelanka/logout.php';
            });

            logoutPopup.addEventListener('click', function(e) {
                if (e.target === logoutPopup) {
                    logoutPopup.classList.remove('active');
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && logoutPopup.classList.contains('active')) {
                    logoutPopup.classList.remove('active');
                }
            });
        }
    });
    </script>
</body>
</html> 
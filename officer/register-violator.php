<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is an officer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') {
    header('Location: ../login.php');
    exit();
}

include '../header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Violator</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --dark-blue: #0a1e3c;
            --medium-blue: #1a3b72;
            --light-blue: #2962ff;
            --accent-blue: #00bcd4;
            --white: #ffffff;
            --gray-100: #f8f9fa;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --text-dark: #2d3748;
            --border-radius: 12px;
            --card-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        .register-container {
            padding: 2rem;
            margin-top: 60px;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--dark-blue), var(--medium-blue));
            color: var(--white);
        }

        .page-title {
            background: linear-gradient(135deg, rgba(26, 59, 114, 0.95), rgba(10, 30, 60, 0.95));
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius);
            padding: 2.5rem;
            margin-bottom: 2rem;
            color: var(--white);
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to right, var(--accent-blue), var(--light-blue));
        }

        .title-content {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .title-content i {
            font-size: 3rem;
            color: var(--accent-blue);
            background: rgba(255, 255, 255, 0.1);
            padding: 1rem;
            border-radius: 50%;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .title-text h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(to right, var(--white), var(--accent-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
        }

        .title-text p {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
            max-width: 500px;
            line-height: 1.5;
        }

        .register-form-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .register-form {
            background: var(--white);
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
        }

        .register-form::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, var(--light-blue), var(--accent-blue));
        }

        .form-title {
            font-size: 1.8rem;
            color: var(--dark-blue);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
        }

        .form-title i {
            color: var(--light-blue);
            font-size: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.8rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group label i {
            color: var(--light-blue);
            font-size: 1.2rem;
        }

        .form-control {
            width: 100%;
            padding: 1rem;
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius);
            transition: var(--transition);
            font-size: 1rem;
            background: var(--gray-100);
        }

        .form-control:focus {
            border-color: var(--light-blue);
            box-shadow: 0 0 0 4px rgba(41, 98, 255, 0.1);
            outline: none;
            background: var(--white);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--light-blue), var(--accent-blue));
            color: var(--white);
            padding: 1.2rem 2.5rem;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-weight: 600;
            font-size: 1.1rem;
            width: 100%;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transform: translateX(-100%);
            transition: 0.5s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(41, 98, 255, 0.3);
        }

        .btn-submit:hover::before {
            transform: translateX(100%);
        }

        @media (max-width: 768px) {
            .register-container {
                padding: 1rem;
            }

            .page-title {
                flex-direction: column;
                gap: 1.5rem;
                padding: 2rem;
                text-align: center;
            }

            .title-content {
                flex-direction: column;
                gap: 1rem;
            }

            .title-text h1 {
                font-size: 2rem;
            }

            .title-text p {
                font-size: 1rem;
            }

            .register-form {
                padding: 1.5rem;
            }

            .form-title {
                font-size: 1.5rem;
            }
        }

        /* Add popup styles */
        .popup {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1.5rem 2rem;
            border-radius: var(--border-radius);
            background: var(--white);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transform: translateX(150%);
            transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .popup.success {
            border-left: 5px solid #00c853;
        }

        .popup.error {
            border-left: 5px solid #f44336;
        }

        .popup.show {
            transform: translateX(0);
        }

        .popup-icon {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .popup.success .popup-icon {
            background: rgba(0, 200, 83, 0.1);
            color: #00c853;
        }

        .popup.error .popup-icon {
            background: rgba(244, 67, 54, 0.1);
            color: #f44336;
        }

        .popup-content {
            flex: 1;
        }

        .popup-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.2rem;
        }

        .popup-message {
            color: #666;
            font-size: 0.9rem;
        }

        .popup-close {
            color: #999;
            cursor: pointer;
            padding: 0.5rem;
            transition: var(--transition);
        }

        .popup-close:hover {
            color: var(--text-dark);
        }

        @keyframes slideIn {
            from { transform: translateX(150%); }
            to { transform: translateX(0); }
        }

        @keyframes slideOut {
            from { transform: translateX(0); }
            to { transform: translateX(150%); }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="page-title">
            <div class="title-content">
                <i class='bx bxs-user-plus'></i>
                <div class="title-text">
                    <h1>Register Violator</h1>
                    <p>Add a new violator to the system</p>
                </div>
            </div>
        </div>

        <div class="register-form-container">
            <div class="register-form">
                <h2 class="form-title">
                    <i class='bx bxs-user-detail'></i>
                    Violator Information
                </h2>
                <form id="registerForm" action="process-violator.php" method="POST">
                    <div class="form-group">
                        <label><i class='bx bxs-user'></i> Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label><i class='bx bxs-envelope'></i> Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label><i class='bx bxs-id-card'></i> License Number</label>
                        <input type="text" name="license_number" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label><i class='bx bxs-lock-alt'></i> Password</label>
                        <input type="password" name="password" class="form-control" required 
                               pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$"
                               title="Password must be at least 8 characters long and include both letters and numbers">
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class='bx bxs-user-plus'></i>
                        Register Violator
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Add popup HTML -->
    <div id="popup" class="popup">
        <div class="popup-icon">
            <i class='bx bx-check'></i>
        </div>
        <div class="popup-content">
            <div class="popup-title">Success</div>
            <div class="popup-message"></div>
        </div>
        <div class="popup-close">
            <i class='bx bx-x'></i>
        </div>
    </div>

    <script>
        // Popup handling functions
        function showPopup(type, title, message) {
            const popup = document.getElementById('popup');
            const popupTitle = popup.querySelector('.popup-title');
            const popupMessage = popup.querySelector('.popup-message');
            const popupIcon = popup.querySelector('.popup-icon i');
            
            // Reset classes
            popup.className = 'popup';
            
            // Set type-specific styles
            if (type === 'success') {
                popup.classList.add('success');
                popupIcon.className = 'bx bx-check';
            } else {
                popup.classList.add('error');
                popupIcon.className = 'bx bx-x';
            }
            
            // Set content
            popupTitle.textContent = title;
            popupMessage.textContent = message;
            
            // Show popup
            popup.classList.add('show');
            
            // Auto hide after 3 seconds
            setTimeout(() => {
                hidePopup();
                if (type === 'success') {
                    window.location.href = 'add-fine.php';
                }
            }, 3000);
        }

        function hidePopup() {
            const popup = document.getElementById('popup');
            popup.classList.remove('show');
        }

        // Add click handler for close button
        document.querySelector('.popup-close').addEventListener('click', hidePopup);

        // Update form submission handler
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('process-violator.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showPopup('success', 'Success!', 'Violator has been registered successfully');
                } else {
                    showPopup('error', 'Error', data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showPopup('error', 'Error', 'An error occurred while registering the violator');
            });
        });
    </script>

    <?php include '../footer.php'; ?>
</body>
</html> 
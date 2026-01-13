<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Fetch all officers
$officers = [];
$query = "SELECT id, username, email, status, created_at, last_login, role 
         FROM users 
         WHERE role = 'officer' 
         ORDER BY created_at DESC";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $officers[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Officers - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --dark-blue: #0A192F;
            --light-blue: #112240;
            --accent-blue: #64FFDA;
            --text-primary: #CCD6F6;
            --text-secondary: #8892B0;
            --danger: #FF5D5D;
            --success: #4CAF50;
            --warning: #FFA500;
            --border-radius: 8px;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--dark-blue);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            padding-top: 2rem;
        }

        .main-container {
            max-width: 1400px;
            margin: 4rem auto 2rem;
            padding: 2rem;
            position: relative;
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 3rem;
            padding: 2.5rem;
            background: var(--light-blue);
            border-radius: var(--border-radius);
            box-shadow: 0 10px 30px -10px rgba(2,12,27,0.7);
        }

        .dashboard-header h1 {
            font-size: 2.5rem;
            color: var(--accent-blue);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .dashboard-header p {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }

        .officers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .officer-card {
            background: var(--light-blue);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: 0 10px 30px -10px rgba(2,12,27,0.7);
            border: 1px solid rgba(100,255,218,0.1);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .officer-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-blue);
        }

        .officer-status {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.3rem 0.8rem;
            border-radius: var(--border-radius);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-active {
            background: rgba(76, 175, 80, 0.1);
            color: var(--success);
            border: 1px solid var(--success);
        }

        .status-inactive {
            background: rgba(255, 93, 93, 0.1);
            color: var(--danger);
            border: 1px solid var(--danger);
        }

        .officer-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(100,255,218,0.1);
        }

        .officer-avatar {
            width: 50px;
            height: 50px;
            background: var(--accent-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--dark-blue);
        }

        .officer-info h3 {
            color: var(--text-primary);
            font-size: 1.2rem;
            margin-bottom: 0.2rem;
        }

        .officer-info p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .officer-details {
            margin-bottom: 1.5rem;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.8rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .detail-item i {
            color: var(--accent-blue);
            font-size: 1rem;
        }

        .officer-actions {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            flex: 1;
            padding: 0.8rem;
            border: none;
            border-radius: var(--border-radius);
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-activate {
            background: rgba(76, 175, 80, 0.1);
            color: var(--success);
            border: 1px solid var(--success);
        }

        .btn-activate:hover {
            background: rgba(76, 175, 80, 0.2);
        }

        .btn-deactivate {
            background: rgba(255, 165, 0, 0.1);
            color: var(--warning);
            border: 1px solid var(--warning);
        }

        .btn-deactivate:hover {
            background: rgba(255, 165, 0, 0.2);
        }

        .btn-delete {
            background: rgba(255, 93, 93, 0.1);
            color: var(--danger);
            border: 1px solid var(--danger);
        }

        .btn-delete:hover {
            background: rgba(255, 93, 93, 0.2);
        }

        .alert {
            position: fixed;
            top: 2rem;
            right: 2rem;
            padding: 1rem 2rem;
            border-radius: var(--border-radius);
            background: var(--light-blue);
            color: var(--text-primary);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            display: none;
            z-index: 1000;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .confirm-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: var(--light-blue);
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            z-index: 1000;
            display: none;
            width: 90%;
            max-width: 400px;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            z-index: 999;
            display: none;
        }

        .modal-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            color: var(--danger);
        }

        .modal-header i {
            font-size: 2rem;
        }

        .modal-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .modal-btn {
            flex: 1;
            padding: 0.8rem;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            font-size: 1rem;
        }

        .btn-confirm {
            background: var(--danger);
            color: white;
        }

        .btn-cancel {
            background: var(--text-secondary);
            color: white;
        }

        @media (max-width: 992px) {
            .main-container {
                margin: 2rem auto 1rem;
                padding: 1rem;
            }

            .dashboard-header {
                padding: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .officers-grid {
                grid-template-columns: 1fr;
            }

            .officer-actions {
                flex-direction: column;
            }

            .action-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="main-container">
        <div class="dashboard-header">
            <h1>
                <i class='bx bxs-user-detail'></i>
                Manage Traffic Officers
            </h1>
            <p>Manage existing traffic officers and their account status</p>
        </div>

        <div class="officers-grid">
            <?php foreach ($officers as $officer): ?>
                <div class="officer-card">
                    <span class="officer-status <?php echo $officer['status'] === 'active' ? 'status-active' : 'status-inactive'; ?>">
                        <?php echo ucfirst($officer['status']); ?>
                    </span>
                    
                    <div class="officer-header">
                        <div class="officer-avatar">
                            <i class='bx bxs-user'></i>
                        </div>
                        <div class="officer-info">
                            <h3><?php echo htmlspecialchars($officer['username']); ?></h3>
                            <p><?php echo htmlspecialchars($officer['email']); ?></p>
                        </div>
                    </div>

                    <div class="officer-details">
                        <div class="detail-item">
                            <i class='bx bxs-calendar'></i>
                            <span>Joined: <?php echo date('M d, Y', strtotime($officer['created_at'])); ?></span>
                        </div>
                        <div class="detail-item">
                            <i class='bx bxs-time'></i>
                            <span>Last Login: <?php echo $officer['last_login'] ? date('M d, Y H:i', strtotime($officer['last_login'])) : 'Never'; ?></span>
                        </div>
                    </div>

                    <div class="officer-actions">
                        <?php if ($officer['status'] === 'active'): ?>
                            <button class="action-btn btn-deactivate" onclick="toggleStatus(<?php echo $officer['id']; ?>, 'deactivate')">
                                <i class='bx bx-pause-circle'></i>
                                Deactivate
                            </button>
                        <?php else: ?>
                            <button class="action-btn btn-activate" onclick="toggleStatus(<?php echo $officer['id']; ?>, 'activate')">
                                <i class='bx bx-play-circle'></i>
                                Activate
                            </button>
                        <?php endif; ?>
                        <button class="action-btn btn-delete" onclick="confirmDelete(<?php echo $officer['id']; ?>)">
                            <i class='bx bx-trash'></i>
                            Delete
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="modal-overlay" id="modalOverlay"></div>
    <div class="confirm-modal" id="confirmModal">
        <div class="modal-header">
            <i class='bx bxs-error-circle'></i>
            <h3>Confirm Delete</h3>
        </div>
        <p>Are you sure you want to delete this officer? This action cannot be undone.</p>
        <div class="modal-actions">
            <button class="modal-btn btn-cancel" onclick="closeModal()">Cancel</button>
            <button class="modal-btn btn-confirm" id="confirmDelete">Delete</button>
        </div>
    </div>

    <div class="alert" id="alert"></div>

    <script>
        let currentOfficerId = null;

        function showAlert(message, success = true) {
            const alert = document.getElementById('alert');
            alert.textContent = message;
            alert.style.background = success ? 'rgba(76, 175, 80, 0.1)' : 'rgba(255, 93, 93, 0.1)';
            alert.style.color = success ? 'var(--success)' : 'var(--danger)';
            alert.style.border = `1px solid ${success ? 'var(--success)' : 'var(--danger)'}`;
            alert.style.display = 'block';
            
            setTimeout(() => {
                alert.style.display = 'none';
            }, 3000);
        }

        function toggleStatus(officerId, action) {
            fetch('process-officer-action.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    officer_id: officerId,
                    action: action
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message);
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showAlert(data.message, false);
                }
            })
            .catch(error => {
                showAlert('An error occurred. Please try again.', false);
            });
        }

        function confirmDelete(officerId) {
            currentOfficerId = officerId;
            document.getElementById('modalOverlay').style.display = 'block';
            document.getElementById('confirmModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('modalOverlay').style.display = 'none';
            document.getElementById('confirmModal').style.display = 'none';
            currentOfficerId = null;
        }

        document.getElementById('confirmDelete').addEventListener('click', function() {
            if (currentOfficerId) {
                fetch('process-officer-action.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        officer_id: currentOfficerId,
                        action: 'delete'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    closeModal();
                    if (data.success) {
                        showAlert(data.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        showAlert(data.message, false);
                    }
                })
                .catch(error => {
                    closeModal();
                    showAlert('An error occurred. Please try again.', false);
                });
            }
        });

        // Close modal when clicking outside
        document.getElementById('modalOverlay').addEventListener('click', closeModal);
    </script>
</body>
</html> 
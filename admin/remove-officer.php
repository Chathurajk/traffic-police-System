<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Get list of traffic officers
$query = "SELECT id, username, email, status, created_at, role 
          FROM users 
          WHERE role = 'officer'
          ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// Check for query execution success
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remove Officers - Admin Dashboard</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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
            border: 1px solid rgba(100,255,218,0.1);
        }

        .dashboard-header h2 {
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
            margin-bottom: 1.5rem;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.5rem;
            background: rgba(100,255,218,0.1);
            color: var(--accent-blue);
            border: 1px solid var(--accent-blue);
            border-radius: var(--border-radius);
            text-decoration: none;
            transition: var(--transition);
            font-weight: 500;
        }

        .btn-back:hover {
            background: rgba(100,255,218,0.2);
            transform: translateY(-2px);
        }

        .table-container {
            background: var(--light-blue);
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: 0 10px 30px -10px rgba(2,12,27,0.7);
            border: 1px solid rgba(100,255,218,0.1);
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .data-table th {
            background: rgba(100,255,218,0.1);
            color: var(--accent-blue);
            padding: 1.2rem 1rem;
            text-align: left;
            font-weight: 600;
            font-size: 1rem;
            white-space: nowrap;
        }

        .data-table td {
            padding: 1.2rem 1rem;
            border-bottom: 1px solid rgba(100,255,218,0.1);
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        .data-table tr:hover td {
            background: rgba(100,255,218,0.05);
            color: var(--text-primary);
        }

        .data-table th i,
        .data-table td i {
            margin-right: 0.5rem;
            font-size: 1.1rem;
            vertical-align: middle;
        }

        .data-table td i {
            color: var(--accent-blue);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.8rem;
            border-radius: var(--border-radius);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .status-badge.active {
            background: rgba(76,175,80,0.1);
            color: var(--success);
            border: 1px solid var(--success);
        }

        .status-badge.inactive {
            background: rgba(255,93,93,0.1);
            color: var(--danger);
            border: 1px solid var(--danger);
        }

        .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1rem;
            background: rgba(255,93,93,0.1);
            color: var(--danger);
            border: 1px solid var(--danger);
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .btn-delete:hover {
            background: rgba(255,93,93,0.2);
            transform: translateY(-2px);
        }

        .success-message,
        .error-messages {
            padding: 1rem 2rem;
            margin-bottom: 2rem;
            border-radius: var(--border-radius);
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-weight: 500;
        }

        .success-message {
            background: rgba(76,175,80,0.1);
            color: var(--success);
            border: 1px solid var(--success);
        }

        .error-messages {
            background: rgba(255,93,93,0.1);
            color: var(--danger);
            border: 1px solid var(--danger);
        }

        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(10,25,47,0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(5px);
        }

        .popup-overlay.active {
            display: flex;
        }

        .popup-box {
            background: var(--light-blue);
            padding: 2.5rem;
            border-radius: var(--border-radius);
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 10px 30px -10px rgba(2,12,27,0.7);
            border: 1px solid rgba(100,255,218,0.1);
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .popup-icon {
            font-size: 3.5rem;
            color: var(--danger);
            margin-bottom: 1.5rem;
        }

        .popup-title {
            color: var(--text-primary);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .popup-message {
            color: var(--text-secondary);
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }

        .popup-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .popup-btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            font-size: 1rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .popup-btn-cancel {
            background: var(--text-secondary);
            color: var(--dark-blue);
        }

        .popup-btn-confirm {
            background: var(--danger);
            color: white;
        }

        .popup-btn:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .main-container {
                margin: 2rem auto 1rem;
                padding: 1rem;
            }

            .dashboard-header {
                padding: 1.5rem;
            }

            .dashboard-header h2 {
                font-size: 2rem;
            }

            .table-container {
                padding: 1rem;
            }

            .data-table th, 
            .data-table td {
                padding: 1rem 0.8rem;
            }

            .popup-box {
                margin: 1rem;
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="main-container">
        <div class="dashboard-header">
            <h2><i class='bx bxs-user-minus'></i> Remove Traffic Officer</h2>
            <p>Manage and remove traffic officers from the system</p>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="success-message">
                <i class='bx bxs-check-circle'></i>
                <?php 
                    echo $_SESSION['success'];
                    unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="error-messages">
                <i class='bx bxs-error-circle'></i>
                <?php 
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th><i class='bx bxs-user'></i> Username</th>
                        <th><i class='bx bxs-envelope'></i> Email</th>
                        <th><i class='bx bxs-circle'></i> Status</th>
                        <th><i class='bx bxs-calendar'></i> Created Date</th>
                        <th><i class='bx bxs-cog'></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <i class='bx bxs-user-circle'></i>
                                <?php echo htmlspecialchars($row['username']); ?>
                            </td>
                            <td>
                                <i class='bx bxs-envelope'></i>
                                <?php echo htmlspecialchars($row['email']); ?>
                            </td>
                            <td>
                                <span class="status-badge <?php echo $row['status'] === 'active' ? 'active' : 'inactive'; ?>">
                                    <i class='bx bxs-circle'></i>
                                    <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <i class='bx bxs-calendar'></i>
                                <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                            </td>
                            <td>
                                <button class="btn-delete" onclick="confirmRemoveOfficer(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['username']); ?>')">
                                    <i class='bx bxs-trash'></i> Remove
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="popup-overlay" id="remove-officer-popup">
        <div class="popup-box">
            <div class="popup-icon">
                <i class='bx bxs-user-minus'></i>
            </div>
            <h3 class="popup-title">Confirm Officer Removal</h3>
            <p class="popup-message">Are you sure you want to remove <span id="officer-name"></span>?</p>
            <div class="popup-buttons">
                <button class="popup-btn popup-btn-cancel" onclick="closeRemovePopup()">
                    <i class='bx bx-x'></i> Cancel
                </button>
                <form id="remove-officer-form" action="process-remove-officer.php" method="POST" style="display: inline;">
                    <input type="hidden" id="officer-id" name="officer_id">
                    <button type="submit" class="popup-btn popup-btn-confirm">
                        <i class='bx bxs-trash'></i> Remove Officer
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function confirmRemoveOfficer(officerId, officerName) {
            document.getElementById('officer-id').value = officerId;
            document.getElementById('officer-name').textContent = officerName;
            document.getElementById('remove-officer-popup').classList.add('active');
        }

        function closeRemovePopup() {
            document.getElementById('remove-officer-popup').classList.remove('active');
        }

        // Close popup when clicking outside
        document.getElementById('remove-officer-popup').addEventListener('click', function(e) {
            if (e.target === this) {
                closeRemovePopup();
            }
        });

        // Close popup on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && document.getElementById('remove-officer-popup').classList.contains('active')) {
                closeRemovePopup();
            }
        });
    </script>

    <?php include '../footer.php'; ?>
</body>
</html> 
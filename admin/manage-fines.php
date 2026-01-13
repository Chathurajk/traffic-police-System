<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Fetch all fines with user information
$query = "SELECT f.*, u.username, u.email, o.username as officer_name,
          CASE 
            WHEN f.status = 'pending' THEN 'Pending'
            WHEN f.status = 'paid' THEN 'Paid'
            WHEN f.status = 'extension_requested' THEN 'Extension Requested'
            WHEN f.status = 'disputed' THEN 'Disputed'
            WHEN f.status = 'overdue' THEN 'Overdue'
          END as status_text
          FROM fines f
          LEFT JOIN users u ON f.user_id = u.id
          LEFT JOIN users o ON f.officer_id = o.id
          ORDER BY f.created_at DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Fines - Admin Dashboard</title>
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

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.5rem;
            border-radius: var(--border-radius);
            text-decoration: none;
            transition: var(--transition);
            font-weight: 500;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: rgba(100,255,218,0.1);
            color: var(--accent-blue);
            border: 1px solid var(--accent-blue);
        }

        .btn-primary:hover {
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
            margin-top: 2rem;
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

        .status-pending {
            background: rgba(255,165,0,0.1);
            color: var(--warning);
            border: 1px solid var(--warning);
        }

        .status-paid {
            background: rgba(76,175,80,0.1);
            color: var(--success);
            border: 1px solid var(--success);
        }

        .status-disputed {
            background: rgba(255,93,93,0.1);
            color: var(--danger);
            border: 1px solid var(--danger);
        }

        .status-extension {
            background: rgba(100,255,218,0.1);
            color: var(--accent-blue);
            border: 1px solid var(--accent-blue);
        }

        .status-overdue {
            background: rgba(255,0,0,0.1);
            color: #FF0000;
            border: 1px solid #FF0000;
        }

        .action-buttons-cell {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            min-width: 120px;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid;
            min-width: 110px;
            white-space: nowrap;
        }

        .action-button i {
            font-size: 1.1rem;
        }

        .action-button:hover {
            transform: translateY(-2px);
        }

        .action-button.view {
            background: rgba(100,255,218,0.1);
            color: var(--accent-blue);
            border-color: var(--accent-blue);
        }

        .action-button.view:hover {
            background: rgba(100,255,218,0.2);
        }

        .action-button.approve {
            background: rgba(76,175,80,0.1);
            color: var(--success);
            border-color: var(--success);
        }

        .action-button.approve:hover {
            background: rgba(76,175,80,0.2);
        }

        .action-button.reject {
            background: rgba(255,93,93,0.1);
            color: var(--danger);
            border-color: var(--danger);
        }

        .action-button.reject:hover {
            background: rgba(255,93,93,0.2);
        }

        .action-button.email {
            background: rgba(100,255,218,0.1);
            color: var(--accent-blue);
            border-color: var(--accent-blue);
        }

        .action-button.email:hover {
            background: rgba(100,255,218,0.2);
        }

        .action-button.delete {
            background: rgba(255,93,93,0.1);
            color: var(--danger);
            border-color: var(--danger);
        }

        .action-button.delete:hover {
            background: rgba(255,93,93,0.2);
        }

        .action-group {
            display: flex;
            gap: 0.5rem;
        }

        /* Modal Styles */
        .modal-overlay {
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

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: var(--light-blue);
            padding: 2rem;
            border-radius: var(--border-radius);
            max-width: 600px;
            width: 90%;
            position: relative;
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

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(100,255,218,0.1);
        }

        .modal-title {
            color: var(--accent-blue);
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .modal-close {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 1.5rem;
            padding: 0.5rem;
            transition: var(--transition);
        }

        .modal-close:hover {
            color: var(--danger);
            transform: rotate(90deg);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid rgba(100,255,218,0.1);
            border-radius: var(--border-radius);
            background: rgba(100,255,218,0.05);
            color: var(--text-primary);
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 2px rgba(100,255,218,0.1);
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(100,255,218,0.1);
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

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .table-container {
                padding: 1rem;
            }

            .data-table th, 
            .data-table td {
                padding: 1rem 0.8rem;
            }

            .action-buttons-cell {
                flex-direction: column;
            }

            .action-button {
                width: 100%;
            }

            .action-group {
                flex-direction: column;
            }

            .modal-content {
                padding: 1.5rem;
                margin: 1rem;
            }
        }

        .btn-danger {
            background: rgba(255,93,93,0.1);
            color: var(--danger);
            border: 1px solid var(--danger);
        }
        
        .btn-danger:hover {
            background: rgba(255,93,93,0.2);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: rgba(136,146,176,0.1);
            color: var(--text-secondary);
            border: 1px solid var(--text-secondary);
        }
        
        .btn-secondary:hover {
            background: rgba(136,146,176,0.2);
            transform: translateY(-2px);
        }

        .modal-body {
            padding: 1.5rem 0;
            color: var(--text-primary);
        }

        /* Fine Details Styles */
        .fine-details {
            padding: 0 1.5rem;
        }

        .fine-details-section {
            background: rgba(100,255,218,0.05);
            border: 1px solid rgba(100,255,218,0.1);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .fine-details-section h3 {
            color: var(--accent-blue);
            margin-bottom: 1rem;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .fine-details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .fine-details-item {
            padding: 0.5rem 0;
        }

        .fine-details-item label {
            display: block;
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }

        .fine-details-item span {
            color: var(--text-primary);
            font-size: 1rem;
        }

        .fine-details-full {
            grid-column: 1 / -1;
        }

        .fine-amount {
            font-size: 1.5rem !important;
            color: var(--accent-blue) !important;
            font-weight: bold;
        }

        .fine-status {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 1rem;
            border-radius: var(--border-radius);
            font-size: 0.9rem;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .fine-details-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="main-container">
        <div class="dashboard-header">
            <h2><i class='bx bxs-receipt'></i> Manage Fines</h2>
            <p>View and manage traffic fines, handle extension requests and disputes</p>
            <div class="action-buttons">
                <button class="btn btn-primary" onclick="showAddFineModal()">
                    <i class='bx bx-plus-circle'></i> Add New Fine
                </button>
            </div>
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
                        <th><i class='bx bxs-user'></i> User</th>
                        <th><i class='bx bxs-car'></i> Vehicle No</th>
                        <th><i class='bx bxs-info-circle'></i> Violation</th>
                        <th><i class='bx bxs-dollar-circle'></i> Amount</th>
                        <th><i class='bx bxs-calendar'></i> Due Date</th>
                        <th><i class='bx bxs-badge'></i> Officer</th>
                        <th><i class='bx bxs-circle'></i> Status</th>
                        <th><i class='bx bxs-envelope'></i> Email Status</th>
                        <th><i class='bx bxs-cog'></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($row['username']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($row['vehicle_no']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($row['violation']); ?>
                            </td>
                            <td>
                                Rs. <?php echo number_format($row['amount'], 2); ?>
                            </td>
                            <td>
                                <?php echo date('M d, Y', strtotime($row['due_date'])); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($row['officer_name']); ?>
                            </td>
                            <td>
                                <?php
                                $statusClass = '';
                                switch($row['status']) {
                                    case 'pending':
                                        $statusClass = 'status-pending';
                                        break;
                                    case 'paid':
                                        $statusClass = 'status-paid';
                                        break;
                                    case 'extension_requested':
                                        $statusClass = 'status-extension';
                                        break;
                                    case 'disputed':
                                        $statusClass = 'status-disputed';
                                        break;
                                    case 'overdue':
                                        $statusClass = 'status-overdue';
                                        break;
                                }
                                ?>
                                <span class="status-badge <?php echo $statusClass; ?>">
                                    <?php echo $row['status_text']; ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $emailStatusClass = '';
                                switch($row['email_status']) {
                                    case 'sent':
                                        $emailStatusClass = 'status-paid';
                                        break;
                                    case 'failed':
                                        $emailStatusClass = 'status-disputed';
                                        break;
                                    default:
                                        $emailStatusClass = 'status-pending';
                                        break;
                                }
                                ?>
                                <span class="status-badge <?php echo $emailStatusClass; ?>">
                                    <?php echo ucfirst($row['email_status'] ?? 'not_sent'); ?>
                                </span>
                            </td>
                            <td class="action-buttons-cell">
                                <button class="action-button view" onclick="viewFineDetails(<?php echo $row['id']; ?>)">
                                    <i class='bx bxs-show'></i> View
                                </button>
                                
                                <?php if ($row['status'] === 'extension_requested'): ?>
                                <div class="action-group">
                                    <button class="action-button approve" onclick="handleExtension(<?php echo $row['id']; ?>, 'approve')">
                                        <i class='bx bxs-check-circle'></i> Approve
                                    </button>
                                    <button class="action-button reject" onclick="handleExtension(<?php echo $row['id']; ?>, 'reject')">
                                        <i class='bx bxs-x-circle'></i> Reject
                                    </button>
                                </div>
                                <?php endif; ?>

                                <?php if ($row['status'] === 'disputed'): ?>
                                <div class="action-group">
                                    <button class="action-button approve" onclick="handleDispute(<?php echo $row['id']; ?>, 'approve')">
                                        <i class='bx bxs-check-circle'></i> Accept
                                    </button>
                                    <button class="action-button reject" onclick="handleDispute(<?php echo $row['id']; ?>, 'reject')">
                                        <i class='bx bxs-x-circle'></i> Reject
                                    </button>
                                </div>
                                <?php endif; ?>

                                <?php if ($row['email_status'] !== 'sent'): ?>
                                <button class="action-button email" onclick="sendFineEmail(<?php echo $row['id']; ?>)">
                                    <i class='bx bxs-envelope'></i> Send Email
                                </button>
                                <?php endif; ?>

                                <button class="action-button delete" onclick="deleteFine(<?php echo $row['id']; ?>)">
                                    <i class='bx bxs-trash'></i> Delete
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Fine Modal -->
    <div class="modal-overlay" id="addFineModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class='bx bxs-plus-circle'></i> Add New Fine
                </h3>
                <button class="modal-close" onclick="closeModal('addFineModal')">
                    <i class='bx bx-x'></i>
                </button>
            </div>
            <form id="addFineForm" action="process-add-fine.php" method="POST">
                <div class="form-group">
                    <label for="user_id">User</label>
                    <select class="form-control" id="user_id" name="user_id" required>
                        <option value="">Select User</option>
                        <?php
                        $users_query = "SELECT id, username FROM users WHERE role = 'user'";
                        $users_result = mysqli_query($conn, $users_query);
                        while ($user = mysqli_fetch_assoc($users_result)) {
                            echo "<option value='" . $user['id'] . "'>" . htmlspecialchars($user['username']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="vehicle_no">Vehicle Number</label>
                    <input type="text" class="form-control" id="vehicle_no" name="vehicle_no" required>
                </div>
                <div class="form-group">
                    <label for="violation">Violation</label>
                    <input type="text" class="form-control" id="violation" name="violation" required>
                </div>
                <div class="form-group">
                    <label for="amount">Amount (Rs.)</label>
                    <input type="number" class="form-control" id="amount" name="amount" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="due_date">Due Date</label>
                    <input type="date" class="form-control" id="due_date" name="due_date" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addFineModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Fine</button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Fine Details Modal -->
    <div class="modal-overlay" id="viewFineModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class='bx bxs-detail'></i> Fine Details
                </h3>
                <button class="modal-close" onclick="closeModal('viewFineModal')">
                    <i class='bx bx-x'></i>
                </button>
            </div>
            <div id="fineDetails"></div>
        </div>
    </div>

    <!-- Add this modal for delete confirmation -->
    <div class="modal-overlay" id="deleteConfirmModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class='bx bxs-trash'></i> Confirm Delete
                </h3>
                <button class="modal-close" onclick="closeModal('deleteConfirmModal')">
                    <i class='bx bx-x'></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this fine? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('deleteConfirmModal')">Cancel</button>
                <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>

    <script>
        function showAddFineModal() {
            document.getElementById('addFineModal').classList.add('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        function viewFineDetails(fineId) {
            // Fetch fine details via AJAX and show in modal
            fetch('get-fine-details.php?id=' + fineId)
                .then(response => response.json())
                .then(data => {
                    // Get status class
                    let statusClass = '';
                    switch(data.status) {
                        case 'pending':
                            statusClass = 'status-pending';
                            break;
                        case 'paid':
                            statusClass = 'status-paid';
                            break;
                        case 'extension_requested':
                            statusClass = 'status-extension';
                            break;
                        case 'disputed':
                            statusClass = 'status-disputed';
                            break;
                        case 'overdue':
                            statusClass = 'status-overdue';
                            break;
                    }

                    // Format the status text
                    const statusText = data.status.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());

                    document.getElementById('fineDetails').innerHTML = `
                        <div class="fine-details">
                            <div class="fine-details-section">
                                <h3><i class='bx bxs-user'></i> User Information</h3>
                                <div class="fine-details-grid">
                                    <div class="fine-details-item">
                                        <label>Name</label>
                                        <span>${data.username}</span>
                                    </div>
                                    <div class="fine-details-item">
                                        <label>Email</label>
                                        <span>${data.email}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="fine-details-section">
                                <h3><i class='bx bxs-car'></i> Vehicle & Violation Details</h3>
                                <div class="fine-details-grid">
                                    <div class="fine-details-item">
                                        <label>Vehicle Number</label>
                                        <span>${data.vehicle_no}</span>
                                    </div>
                                    <div class="fine-details-item">
                                        <label>Violation</label>
                                        <span>${data.violation}</span>
                                    </div>
                                    <div class="fine-details-item fine-details-full">
                                        <label>Fine Amount</label>
                                        <span class="fine-amount">Rs. ${parseFloat(data.amount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="fine-details-section">
                                <h3><i class='bx bxs-time'></i> Dates & Status</h3>
                                <div class="fine-details-grid">
                                    <div class="fine-details-item">
                                        <label>Issue Date</label>
                                        <span>${new Date(data.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</span>
                                    </div>
                                    <div class="fine-details-item">
                                        <label>Due Date</label>
                                        <span>${new Date(data.due_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</span>
                                    </div>
                                    <div class="fine-details-item">
                                        <label>Status</label>
                                        <span class="fine-status ${statusClass}">
                                            <i class='bx bxs-circle'></i>
                                            ${statusText}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            ${data.extension_reason ? `
                            <div class="fine-details-section">
                                <h3><i class='bx bxs-message-dots'></i> Extension Request</h3>
                                <div class="fine-details-grid">
                                    <div class="fine-details-item fine-details-full">
                                        <label>Extension Reason</label>
                                        <span>${data.extension_reason}</span>
                                    </div>
                                </div>
                            </div>
                            ` : ''}

                            ${data.dispute_reason ? `
                            <div class="fine-details-section">
                                <h3><i class='bx bxs-message-dots'></i> Dispute Information</h3>
                                <div class="fine-details-grid">
                                    <div class="fine-details-item fine-details-full">
                                        <label>Dispute Reason</label>
                                        <span>${data.dispute_reason}</span>
                                    </div>
                                </div>
                            </div>
                            ` : ''}
                        </div>
                    `;
                    document.getElementById('viewFineModal').classList.add('active');
                });
        }

        function handleExtension(fineId, action) {
            if (confirm(`Are you sure you want to ${action} this extension request?`)) {
                fetch('process-extension.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        fine_id: fineId,
                        action: action
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }

        function handleDispute(fineId, action) {
            if (confirm(`Are you sure you want to ${action} this dispute?`)) {
                fetch('process-dispute.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        fine_id: fineId,
                        action: action
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }

        function deleteFine(fineId) {
            // Store the fine ID for use in confirmation
            document.getElementById('confirmDeleteBtn').onclick = function() {
                // Call the delete API
                fetch('process-delete-fine.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        fine_id: fineId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
                
                // Close the modal
                closeModal('deleteConfirmModal');
            };
            
            // Show the confirmation modal
            document.getElementById('deleteConfirmModal').classList.add('active');
        }

        // Close modals when clicking outside
        document.querySelectorAll('.modal-overlay').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                }
            });
        });

        // Close modals on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-overlay').forEach(modal => {
                    modal.classList.remove('active');
                });
            }
        });

        function sendFineEmail(fineId) {
            if (confirm('Are you sure you want to send this fine details via email?')) {
                fetch('process-send-fine-email.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        fine_id: fineId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }
    </script>
</body>
</html> 
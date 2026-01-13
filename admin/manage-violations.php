<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Fetch all violations
$query = "SELECT * FROM violations ORDER BY created_at DESC";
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
    <title>Manage Violations - Admin Dashboard</title>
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
        
        .success-message, .error-message {
            margin: 1rem 0;
            padding: 1rem;
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .success-message {
            background: rgba(76,175,80,0.1);
            color: var(--success);
            border: 1px solid var(--success);
        }
        
        .error-message {
            background: rgba(255,93,93,0.1);
            color: var(--danger);
            border: 1px solid var(--danger);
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

        .action-button.edit {
            background: rgba(255,165,0,0.1);
            color: var(--warning);
            border-color: var(--warning);
        }

        .action-button.edit:hover {
            background: rgba(255,165,0,0.2);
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

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(100,255,218,0.1);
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

        /* Details Styles */
        .violation-details {
            padding: 0 1.5rem;
        }

        .violation-details-section {
            background: rgba(100,255,218,0.05);
            border: 1px solid rgba(100,255,218,0.1);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .violation-details-section h3 {
            color: var(--accent-blue);
            margin-bottom: 1rem;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .violation-details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .violation-details-item {
            padding: 0.5rem 0;
        }

        .violation-details-item label {
            display: block;
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }

        .violation-details-item span {
            color: var(--text-primary);
            font-size: 1rem;
        }

        .violation-details-full {
            grid-column: 1 / -1;
        }

        .violation-amount {
            font-size: 1.5rem !important;
            color: var(--accent-blue) !important;
            font-weight: bold;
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

            .modal-content {
                padding: 1.5rem;
                margin: 1rem;
            }
            
            .violation-details-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="main-container">
        <div class="dashboard-header">
            <h2><i class='bx bxs-error-circle'></i> Manage Violations</h2>
            <p>Add, edit, and manage traffic violations and their associated fines</p>
            <div class="action-buttons">
                <button class="btn btn-primary" onclick="showAddViolationModal()">
                    <i class='bx bx-plus-circle'></i> Add New Violation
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
            <div class="error-message">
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
                        <th><i class='bx bxs-id-card'></i> ID</th>
                        <th><i class='bx bxs-message-alt-error'></i> Violation Name</th>
                        <th><i class='bx bxs-dollar-circle'></i> Fine Amount</th>
                        <th><i class='bx bxs-calendar'></i> Created At</th>
                        <th><i class='bx bxs-cog'></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['violation_name']); ?></td>
                            <td>Rs. <?php echo number_format($row['fine_amount'], 2); ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            <td class="action-buttons-cell">
                                <button class="action-button view" onclick="viewViolationDetails(<?php echo $row['id']; ?>)">
                                    <i class='bx bxs-show'></i> View
                                </button>
                                <button class="action-button edit" onclick="editViolation(<?php echo $row['id']; ?>)">
                                    <i class='bx bxs-edit'></i> Edit
                                </button>
                                <button class="action-button delete" onclick="deleteViolation(<?php echo $row['id']; ?>)">
                                    <i class='bx bxs-trash'></i> Delete
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Violation Modal -->
    <div class="modal-overlay" id="addViolationModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class='bx bxs-plus-circle'></i> Add New Violation
                </h3>
                <button class="modal-close" onclick="closeModal('addViolationModal')">
                    <i class='bx bx-x'></i>
                </button>
            </div>
            <form id="addViolationForm" action="process-add-violation.php" method="POST">
                <div class="form-group">
                    <label for="violation_name">Violation Name</label>
                    <input type="text" class="form-control" id="violation_name" name="violation_name" required>
                </div>
                <div class="form-group">
                    <label for="fine_amount">Fine Amount (Rs.)</label>
                    <input type="number" class="form-control" id="fine_amount" name="fine_amount" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addViolationModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Violation</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Violation Modal -->
    <div class="modal-overlay" id="editViolationModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class='bx bxs-edit'></i> Edit Violation
                </h3>
                <button class="modal-close" onclick="closeModal('editViolationModal')">
                    <i class='bx bx-x'></i>
                </button>
            </div>
            <form id="editViolationForm" action="process-update-violation.php" method="POST">
                <input type="hidden" id="edit_violation_id" name="violation_id">
                <div class="form-group">
                    <label for="edit_violation_name">Violation Name</label>
                    <input type="text" class="form-control" id="edit_violation_name" name="violation_name" required>
                </div>
                <div class="form-group">
                    <label for="edit_fine_amount">Fine Amount (Rs.)</label>
                    <input type="number" class="form-control" id="edit_fine_amount" name="fine_amount" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea class="form-control" id="edit_description" name="description"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editViolationModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Violation</button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Violation Details Modal -->
    <div class="modal-overlay" id="viewViolationModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class='bx bxs-detail'></i> Violation Details
                </h3>
                <button class="modal-close" onclick="closeModal('viewViolationModal')">
                    <i class='bx bx-x'></i>
                </button>
            </div>
            <div id="violationDetails"></div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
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
                <p>Are you sure you want to delete this violation? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('deleteConfirmModal')">Cancel</button>
                <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>

    <script>
        function showAddViolationModal() {
            document.getElementById('addViolationModal').classList.add('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        function viewViolationDetails(violationId) {
            // Fetch violation details via AJAX and show in modal
            fetch('get-violation-details.php?id=' + violationId)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('violationDetails').innerHTML = `
                        <div class="violation-details">
                            <div class="violation-details-section">
                                <h3><i class='bx bxs-info-circle'></i> Violation Information</h3>
                                <div class="violation-details-grid">
                                    <div class="violation-details-item">
                                        <label>ID</label>
                                        <span>${data.id}</span>
                                    </div>
                                    <div class="violation-details-item">
                                        <label>Violation Name</label>
                                        <span>${data.violation_name}</span>
                                    </div>
                                    <div class="violation-details-item">
                                        <label>Fine Amount</label>
                                        <span class="violation-amount">Rs. ${parseFloat(data.fine_amount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                                    </div>
                                </div>
                            </div>

                            ${data.description ? `
                            <div class="violation-details-section">
                                <h3><i class='bx bxs-message-detail'></i> Description</h3>
                                <div class="violation-details-grid">
                                    <div class="violation-details-item violation-details-full">
                                        <span>${data.description}</span>
                                    </div>
                                </div>
                            </div>
                            ` : ''}

                            <div class="violation-details-section">
                                <h3><i class='bx bxs-time'></i> Timestamps</h3>
                                <div class="violation-details-grid">
                                    <div class="violation-details-item">
                                        <label>Created At</label>
                                        <span>${new Date(data.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</span>
                                    </div>
                                    <div class="violation-details-item">
                                        <label>Last Updated</label>
                                        <span>${new Date(data.updated_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    document.getElementById('viewViolationModal').classList.add('active');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error fetching violation details');
                });
        }

        function editViolation(violationId) {
            // Fetch violation details for editing
            fetch('get-violation-details.php?id=' + violationId)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_violation_id').value = data.id;
                    document.getElementById('edit_violation_name').value = data.violation_name;
                    document.getElementById('edit_fine_amount').value = data.fine_amount;
                    document.getElementById('edit_description').value = data.description || '';
                    
                    document.getElementById('editViolationModal').classList.add('active');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error fetching violation details for editing');
                });
        }

        function deleteViolation(violationId) {
            // Store the violation ID for use in confirmation
            document.getElementById('confirmDeleteBtn').onclick = function() {
                // Call the delete API
                fetch('process-delete-violation.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        violation_id: violationId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting violation');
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
    </script>
</body>
</html> 
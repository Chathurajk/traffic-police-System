<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is an officer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'officer') {
    header('Location: ../login.php');
    exit();
}

$officer_id = $_SESSION['user_id'];

// Initialize filters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$date_filter = isset($_GET['date']) ? $_GET['date'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Build query
$query = "
    SELECT f.*, u.username as violator_name, u.email as violator_email, u.license_number
    FROM fines f
    LEFT JOIN users u ON f.user_id = u.id
    WHERE f.officer_id = $officer_id";

if ($status_filter) {
    $status_filter = mysqli_real_escape_string($conn, $status_filter);
    $query .= " AND f.status = '$status_filter'";
}

if ($date_filter) {
    $date_filter = mysqli_real_escape_string($conn, $date_filter);
    $query .= " AND DATE(f.created_at) = '$date_filter'";
}

if ($search) {
    $search = mysqli_real_escape_string($conn, $search);
    $query .= " AND (u.username LIKE '%$search%' OR f.vehicle_no LIKE '%$search%' OR f.violation LIKE '%$search%')";
}

$query .= " ORDER BY f.created_at DESC";

$fines = mysqli_query($conn, $query);

// Get total amounts
$totals_query = "
    SELECT 
        COUNT(*) as total_fines,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_fines,
        SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_fines,
        SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue_fines,
        SUM(amount) as total_amount,
        SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as collected_amount
    FROM fines
    WHERE officer_id = $officer_id";

$totals = mysqli_fetch_assoc(mysqli_query($conn, $totals_query));

// Add after the database connection code
$officer_query = "SELECT email FROM users WHERE id = $officer_id";
$officer_result = mysqli_query($conn, $officer_query);
$officer_data = mysqli_fetch_assoc($officer_result);
$officer_email = $officer_data['email'];

include '../header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fine History</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        .history-container {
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-title {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--white);
        }

        .filters {
            background: var(--white);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .filter-control {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius);
            font-size: 0.95rem;
            background: var(--gray-100);
            transition: var(--transition);
        }

        .filter-control:focus {
            border-color: var(--light-blue);
            box-shadow: 0 0 0 3px rgba(41, 98, 255, 0.1);
            outline: none;
        }

        .fines-table {
            background: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }

        .table-responsive {
            overflow-x: auto;
            min-height: 400px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--gray-200);
        }

        th {
            background: var(--gray-100);
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        tr:hover {
            background: var(--gray-100);
        }

        .fine-status {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending { background: #fff3cd; color: #856404; }
        .status-paid { background: #d4edda; color: #155724; }
        .status-extension_requested { background: #cce5ff; color: #004085; }
        .status-disputed { background: #f8d7da; color: #721c24; }
        .status-overdue { background: #ffe5e5; color: #ff0000; }
        .status-resolved { background: #e2e3e5; color: #383d41; }

        .fine-amount {
            font-weight: 600;
            color: var(--dark-blue);
        }

        .email-status {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.85rem;
        }

        .email-status i {
            font-size: 1rem;
        }

        .email-not_sent { color: #856404; }
        .email-sent { color: #155724; }
        .email-failed { color: #721c24; }

        @media (max-width: 768px) {
            .history-container {
                padding: 1rem;
            }

            .page-title {
                padding: 1.5rem;
                flex-direction: column;
                text-align: center;
            }

            .filters {
                padding: 1rem;
            }

            .filter-group {
                min-width: 100%;
            }

            th, td {
                padding: 0.8rem;
                font-size: 0.85rem;
            }
        }

        .btn-send-email {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: var(--border-radius);
            background: var(--light-blue);
            color: var(--white);
            font-size: 0.85rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-send-email:hover {
            background: var(--medium-blue);
            transform: translateY(-1px);
        }

        .btn-send-email:disabled {
            background: var(--gray-300);
            cursor: not-allowed;
            transform: none;
        }

        .btn-send-email i {
            font-size: 1rem;
        }

        /* Update the email preview popup styles */
        .email-preview-popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .email-preview-content {
            background: var(--white);
            padding: 2.5rem;
            border-radius: var(--border-radius);
            width: 90%;
            max-width: 700px;
            max-height: 85vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .email-preview-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
        }

        .email-preview-header h2 {
            color: var(--dark-blue);
            font-size: 1.8rem;
            margin: 0;
        }

        .email-preview-body {
            margin-bottom: 2rem;
            color: var(--text-dark);
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .email-preview-body p {
            margin-bottom: 1rem;
        }

        .email-preview-body .fine-details {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
            border: 1px solid var(--gray-200);
        }

        .email-preview-body .fine-details p {
            margin-bottom: 0.8rem;
            font-size: 1.1rem;
        }

        .email-preview-body .fine-details p:last-child {
            margin-bottom: 0;
        }

        .email-preview-body .important-notice {
            color: #dc3545;
            font-weight: 600;
            padding: 1rem;
            background: #fff5f5;
            border-radius: 8px;
            border-left: 4px solid #dc3545;
            margin: 1.5rem 0;
        }

        .email-preview-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            padding-top: 1.5rem;
            border-top: 2px solid var(--gray-200);
        }

        .btn-preview {
            padding: 1rem 2rem;
            border: none;
            border-radius: var(--border-radius);
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-preview-send {
            background: var(--light-blue);
            color: var(--white);
        }

        .btn-preview-send:hover {
            background: var(--medium-blue);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(41, 98, 255, 0.2);
        }

        .btn-preview-cancel {
            background: var(--gray-200);
            color: var(--text-dark);
        }

        .btn-preview-cancel:hover {
            background: var(--gray-300);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="history-container">
        <div class="page-title">
            <h1>Fine History</h1>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-title">Total Fines</div>
                <div class="stat-value"><?php echo $totals['total_fines']; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Pending Fines</div>
                <div class="stat-value"><?php echo $totals['pending_fines']; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Paid Fines</div>
                <div class="stat-value"><?php echo $totals['paid_fines']; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Total Amount</div>
                <div class="stat-value">Rs. <?php echo number_format($totals['total_amount'], 2); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Collected Amount</div>
                <div class="stat-value">Rs. <?php echo number_format($totals['collected_amount'], 2); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Overdue Fines</div>
                <div class="stat-value"><?php echo $totals['overdue_fines']; ?></div>
            </div>
        </div>

        <div class="filters">
            <div class="filter-group">
                <label>Status</label>
                <select class="filter-control" id="statusFilter">
                    <option value="">All Statuses</option>
                    <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="paid" <?php echo $status_filter === 'paid' ? 'selected' : ''; ?>>Paid</option>
                    <option value="extension_requested" <?php echo $status_filter === 'extension_requested' ? 'selected' : ''; ?>>Extension Requested</option>
                    <option value="disputed" <?php echo $status_filter === 'disputed' ? 'selected' : ''; ?>>Disputed</option>
                    <option value="overdue" <?php echo $status_filter === 'overdue' ? 'selected' : ''; ?>>Overdue</option>
                    <option value="resolved" <?php echo $status_filter === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                </select>
            </div>

            <div class="filter-group">
                <label>Date</label>
                <input type="date" class="filter-control" id="dateFilter" value="<?php echo $date_filter; ?>">
            </div>

            <div class="filter-group">
                <label>Search</label>
                <input type="text" class="filter-control" id="searchFilter" placeholder="Search violator, vehicle, or violation..." value="<?php echo $search; ?>">
            </div>
        </div>

        <div class="fines-table">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Violator</th>
                            <th>Vehicle No</th>
                            <th>Violation</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Email Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($fine = mysqli_fetch_assoc($fines)): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($fine['created_at'])); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($fine['violator_name']); ?>
                                    <div style="font-size: 0.8rem; color: #666;">
                                        <?php echo htmlspecialchars($fine['license_number']); ?>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($fine['vehicle_no']); ?></td>
                                <td><?php echo htmlspecialchars($fine['violation']); ?></td>
                                <td class="fine-amount">Rs. <?php echo number_format($fine['amount'], 2); ?></td>
                                <td>
                                    <?php 
                                        $due_date = strtotime($fine['due_date']);
                                        $today = strtotime('today');
                                        $date_class = $due_date < $today ? 'text-danger' : '';
                                        echo "<span class='$date_class'>" . date('M d, Y', $due_date) . "</span>";
                                    ?>
                                </td>
                                <td>
                                    <span class="fine-status status-<?php echo $fine['status']; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $fine['status'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="email-status email-<?php echo $fine['email_status']; ?>">
                                        <i class='bx bxs-envelope'></i>
                                        <?php echo ucfirst($fine['email_status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn-send-email" 
                                            onclick="showEmailPreview(<?php echo htmlspecialchars(json_encode([
                                                'id' => $fine['id'],
                                                'violator_name' => $fine['violator_name'],
                                                'violator_email' => $fine['violator_email'],
                                                'vehicle_no' => $fine['vehicle_no'],
                                                'violation' => $fine['violation'],
                                                'amount' => $fine['amount'],
                                                'due_date' => $fine['due_date'],
                                                'officer_email' => $officer_email
                                            ])); ?>)"
                                            <?php echo $fine['email_status'] === 'sent' ? 'disabled' : ''; ?>>
                                        <i class='bx bxs-envelope-send'></i>
                                        <?php echo $fine['email_status'] === 'sent' ? 'Sent' : 'Send Email'; ?>
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Initialize date picker
        flatpickr("#dateFilter", {
            dateFormat: "Y-m-d"
        });

        // Filter handling
        function applyFilters() {
            const status = document.getElementById('statusFilter').value;
            const date = document.getElementById('dateFilter').value;
            const search = document.getElementById('searchFilter').value;

            let url = window.location.pathname + '?';
            if (status) url += `status=${status}&`;
            if (date) url += `date=${date}&`;
            if (search) url += `search=${search}&`;

            window.location.href = url.slice(0, -1); // Remove trailing & or ?
        }

        document.getElementById('statusFilter').addEventListener('change', applyFilters);
        document.getElementById('dateFilter').addEventListener('change', applyFilters);
        
        // Add debounce for search
        let searchTimeout;
        document.getElementById('searchFilter').addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(applyFilters, 500);
        });

        let currentFineData = null;

        function showEmailPreview(fineData) {
            currentFineData = fineData;
            const popup = document.getElementById('emailPreviewPopup');
            const previewBody = document.getElementById('emailPreviewBody');

            // Format the email content with improved styling
            const emailContent = `
                <div style="font-family: Arial, sans-serif;">
                    <p style="font-size: 1.1rem; margin-bottom: 1.5rem;">Dear ${fineData.violator_name},</p>
                    
                    <p style="font-size: 1.1rem; margin-bottom: 1.5rem;">This email is to notify you about a traffic violation fine that has been issued:</p>
                    
                    <div class="fine-details">
                        <p><strong>Vehicle Number:</strong> ${fineData.vehicle_no}</p>
                        <p><strong>Violation:</strong> ${fineData.violation}</p>
                        <p><strong>Fine Amount:</strong> Rs. ${parseFloat(fineData.amount).toFixed(2)}</p>
                        <p><strong>Due Date:</strong> ${new Date(fineData.due_date).toLocaleDateString('en-US', { 
                            year: 'numeric', 
                            month: 'long', 
                            day: 'numeric' 
                        })}</p>
                    </div>
                    
                    <div class="important-notice">
                        Please ensure to pay the fine before the due date to avoid additional penalties.
                    </div>
                    
                    <p style="font-size: 1.1rem; margin-bottom: 1.5rem;">You can pay the fine through our online portal or visit the nearest traffic police station.</p>
                    
                    <div style="margin-top: 2rem; font-size: 1.1rem;">
                        <p>Best regards,<br>
                        Traffic Police Department</p>
                    </div>
                </div>
            `;

            previewBody.innerHTML = emailContent;
            popup.style.display = 'flex';
        }

        function closeEmailPreview() {
            document.getElementById('emailPreviewPopup').style.display = 'none';
        }

        function sendEmail() {
            if (!currentFineData) return;

            // Show loading state
            Swal.fire({
                title: 'Sending Email',
                text: 'Please wait...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Send the email
            fetch('send-fine-email.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(currentFineData)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                closeEmailPreview();
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Email Sent!',
                        text: 'The fine notification has been sent to the violator.',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        // Reload the page to update email status
                        window.location.reload();
                    });
                } else {
                    throw new Error(data.message || 'Failed to send email');
                }
            })
            .catch(error => {
                console.error('Error sending email:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.message || 'Failed to send email. Please try again.',
                });
            });
        }
    </script>

    <!-- Email Preview Popup -->
    <div class="email-preview-popup" id="emailPreviewPopup">
        <div class="email-preview-content">
            <div class="email-preview-header">
                <h2>Email Preview</h2>
            </div>
            <div class="email-preview-body" id="emailPreviewBody">
                <!-- Email content will be inserted here -->
            </div>
            <div class="email-preview-actions">
                <button class="btn-preview btn-preview-cancel" onclick="closeEmailPreview()">Cancel</button>
                <button class="btn-preview btn-preview-send" onclick="sendEmail()">Send Email</button>
            </div>
        </div>
    </div>

    <?php include '../footer.php'; ?>
</body>
</html> 
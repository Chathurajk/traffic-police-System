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

// Calculate default due date (14 days from now)
$default_due_date = date('Y-m-d', strtotime('+14 days'));

// Fetch violations from the database
$violations_query = "SELECT * FROM violations ORDER BY violation_name ASC";
$violations_result = mysqli_query($conn, $violations_query);

// Fetch recent fines issued by this officer
$fines_query = "
    SELECT f.*, u.username as violator_name, u.email as violator_email
    FROM fines f
    LEFT JOIN users u ON f.user_id = u.id
    WHERE f.officer_id = $officer_id
    ORDER BY f.created_at DESC
    LIMIT 10";
$recent_fines = mysqli_query($conn, $fines_query);

include '../header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Fine</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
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

        .fine-container {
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

        .title-stats {
            background: rgba(255, 255, 255, 0.1);
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            color: var(--white);
            font-size: 1rem;
        }

        .stat-item i {
            color: var(--accent-blue);
            font-size: 1.2rem;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .fine-form {
            background: var(--white);
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
        }

        .fine-form::before {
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

        .recent-fines {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .fines-title {
            font-size: 1.8rem;
            color: var(--white);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
        }

        .fines-title i {
            color: var(--accent-blue);
        }

        .fine-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            margin-bottom: 1rem;
            transition: var(--transition);
            border-left: 4px solid var(--light-blue);
        }

        .fine-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .fine-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .violator-info {
            font-weight: 600;
            color: var(--text-dark);
        }

        .vehicle-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
            color: var(--medium-blue);
            font-size: 0.9rem;
        }

        .vehicle-info i {
            color: var(--light-blue);
        }

        .fine-amount {
            background: var(--dark-blue);
            color: var(--white);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .violation-type {
            color: var(--text-dark);
            font-size: 1rem;
            margin: 1rem 0;
            line-height: 1.5;
        }

        .fine-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            background: var(--gray-100);
            padding: 1rem;
            border-radius: var(--border-radius);
        }

        .fine-detail {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-dark);
        }

        .fine-detail i {
            color: var(--light-blue);
            font-size: 1.2rem;
        }

        .fine-status {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending { background: #fff3cd; color: #856404; }
        .status-paid { background: #d4edda; color: #155724; }
        .status-extension_requested { background: #cce5ff; color: #004085; }
        .status-disputed { background: #f8d7da; color: #721c24; }
        .status-overdue { background: #ffe5e5; color: #ff0000; }
        .status-resolved { background: #e2e3e5; color: #383d41; }

        .amount-group {
            position: relative;
        }

        .amount-group::before {
            content: 'Rs.';
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-dark);
            font-weight: 600;
            z-index: 1;
        }

        .amount-group input {
            padding-left: 3.5rem;
        }

        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .fine-container {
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

            .title-stats {
                width: 100%;
                text-align: center;
            }

            .stat-item {
                justify-content: center;
            }

            .fine-form, .recent-fines {
                padding: 1.5rem;
            }

            .form-title, .fines-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="fine-container">
        <div class="page-title">
            <div class="title-content">
                <i class='bx bxs-file-plus'></i>
                <div class="title-text">
                    <h1>Add Fine</h1>
                    <p>Issue new traffic violation fines and manage recent penalties</p>
                </div>
            </div>
            <div class="title-stats">
                <div class="stat-item">
                    <i class='bx bxs-calendar-check'></i>
                    <span>Today's Date: <?php echo date('d M Y'); ?></span>
                </div>
            </div>
        </div>

        <div class="content-grid">
            <div class="fine-form">
                <h2 class="form-title">
                    <i class='bx bxs-edit'></i>
                    Issue New Fine
                </h2>
                <form id="fineForm" action="process-fine.php" method="POST">
                    <div class="form-group">
                        <label><i class='bx bxs-id-card'></i> Violator ID/License Number</label>
                        <input type="text" id="user_id" name="user_id" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label><i class='bx bxs-car'></i> Vehicle Number</label>
                        <input type="text" id="vehicle_no" name="vehicle_no" class="form-control" required 
                               placeholder="Ex: ABC-1234" pattern="[A-Za-z0-9-]+" 
                               title="Please enter a valid vehicle number">
                    </div>

                    <div class="form-group">
                        <label><i class='bx bxs-error'></i> Violation</label>
                        <select id="violation" name="violation" class="form-control" required onchange="updateFineAmount()">
                            <option value="">Select Violation</option>
                            <?php while ($violation = mysqli_fetch_assoc($violations_result)): ?>
                                <option value="<?php echo htmlspecialchars($violation['violation_name']); ?>" 
                                        data-amount="<?php echo htmlspecialchars($violation['fine_amount']); ?>">
                                    <?php echo htmlspecialchars($violation['violation_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group amount-group">
                        <label><i class='bx bxs-wallet'></i> Fine Amount</label>
                        <input type="number" id="amount" name="amount" class="form-control" required
                               min="0" step="0.01" placeholder="0.00" readonly>
                    </div>

                    <div class="form-group">
                        <label><i class='bx bxs-calendar'></i> Due Date</label>
                        <input type="date" id="due_date" name="due_date" class="form-control" 
                               required value="<?php echo $default_due_date; ?>">
                    </div>

                    <div class="form-group">
                        <label><i class='bx bxs-map'></i> Location</label>
                        <input type="text" id="location" name="location" class="form-control" required
                               placeholder="Where did the violation occur?">
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class='bx bxs-save'></i>
                        Issue Fine
                    </button>
                </form>
            </div>

            <div class="recent-fines">
                <h2 class="fines-title">
                    <i class='bx bx-history'></i>
                    Recent Fines
                </h2>
                <div class="fines-list">
                    <?php while($fine = mysqli_fetch_assoc($recent_fines)): ?>
                        <div class="fine-card">
                            <div class="fine-header">
                                <div class="violator-info">
                                    <?php echo htmlspecialchars($fine['violator_name']); ?>
                                    <div class="vehicle-info">
                                        <i class='bx bxs-car'></i>
                                        <?php echo htmlspecialchars($fine['vehicle_no']); ?>
                                    </div>
                                </div>
                                <div class="fine-amount">
                                    Rs. <?php echo number_format($fine['amount'], 2); ?>
                                </div>
                            </div>
                            <div class="violation-type">
                                <?php echo htmlspecialchars($fine['violation']); ?>
                            </div>
                            <div class="fine-details">
                                <div class="fine-detail">
                                    <i class='bx bxs-calendar'></i>
                                    <?php echo date('M d, Y h:i A', strtotime($fine['created_at'])); ?>
                                </div>
                                <div class="fine-detail due-date">
                                    <i class='bx bxs-time-five'></i>
                                    Due: <?php echo date('M d, Y', strtotime($fine['due_date'])); ?>
                                </div>
                                <div class="fine-detail">
                                    <i class='bx bxs-envelope'></i>
                                    <?php echo ucfirst($fine['email_status']); ?>
                                </div>
                                <div class="fine-status status-<?php echo $fine['status']; ?>">
                                    <i class='bx bxs-circle'></i>
                                    <?php echo ucfirst(str_replace('_', ' ', $fine['status'])); ?>
                                </div>
                            </div>
                            <?php if($fine['request_reason']): ?>
                                <div class="request-info">
                                    <small>
                                        <i class='bx bxs-message-dots'></i>
                                        Request: <?php echo htmlspecialchars($fine['request_reason']); ?>
                                        (<?php echo date('M d, Y', strtotime($fine['request_date'])); ?>)
                                    </small>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize date picker
        flatpickr("#due_date", {
            minDate: "today",
            defaultDate: "<?php echo $default_due_date; ?>"
        });

        // Function to update fine amount based on selected violation
        function updateFineAmount() {
            const violationSelect = document.getElementById('violation');
            const amountInput = document.getElementById('amount');
            
            if (violationSelect.selectedIndex > 0) {
                const selectedOption = violationSelect.options[violationSelect.selectedIndex];
                const fineAmount = selectedOption.getAttribute('data-amount');
                amountInput.value = fineAmount;
            } else {
                amountInput.value = '';
            }
        }

        // Form submission handling
        document.getElementById('fineForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('process-fine.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Fine has been issued successfully!');
                    window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while processing the fine.');
            });
        });

        // Vehicle number formatting
        document.getElementById('vehicle_no').addEventListener('input', function(e) {
            this.value = this.value.toUpperCase();
        });
    </script>

    <?php include '../footer.php'; ?>
</body>
</html>
<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

// Get fine details
$fine_id = isset($_GET['fine_id']) ? (int)$_GET['fine_id'] : 0;
$user_id = $_SESSION['user_id'];

// Fetch fine details
$query = "SELECT f.*, 
          DATE_FORMAT(f.created_at, '%M %d, %Y') as fine_date,
          DATE_FORMAT(f.due_date, '%M %d, %Y') as formatted_due_date,
          DATEDIFF(f.due_date, CURDATE()) as days_remaining
          FROM fines f 
          WHERE f.id = ? AND f.user_id = ? AND f.status != 'paid'
          LIMIT 1";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $fine_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$fine = $result->fetch_assoc();

// Redirect if fine not found or already paid
if (!$fine) {
    header("Location: dashboard.php");
    exit();
}

include_once '../header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Payment - Fines Lanka</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        .payment-container {
            padding: 2rem;
            margin-top: 60px;
            min-height: 100vh;
            background: var(--primary-color);
            color: var(--text-light);
        }

        .payment-wrapper {
            max-width: 900px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 2rem;
        }

        .fine-summary {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
            height: fit-content;
        }

        .summary-header {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .summary-header h3 {
            margin: 0;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .summary-header i {
            color: var(--accent-color);
        }

        .summary-detail {
            margin-bottom: 0.75rem;
            display: flex;
            justify-content: space-between;
        }

        .detail-label {
            opacity: 0.7;
        }

        .detail-value {
            font-weight: 500;
        }

        .total-amount {
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.2rem;
        }

        .total-amount .detail-value {
            font-size: 1.4rem;
            color: var(--warning-color);
        }

        .payment-form {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 2rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: var(--card-shadow);
        }

        .form-header {
            margin-bottom: 2rem;
        }

        .form-header h2 {
            margin: 0 0 0.5rem 0;
            font-size: 1.8rem;
        }

        .form-header p {
            margin: 0;
            opacity: 0.7;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-light);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-color);
            background: rgba(255, 255, 255, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .submit-button {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 8px;
            background: var(--accent-color);
            color: var(--text-light);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .submit-button:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        .submit-button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .payment-secure {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.9rem;
            opacity: 0.7;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        @media (max-width: 768px) {
            .payment-container {
                padding: 1rem;
            }

            .payment-wrapper {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="payment-wrapper">
            <div class="fine-summary">
                <div class="summary-header">
                    <h3><i class='bx bx-receipt'></i> Fine Summary</h3>
                </div>
                <div class="summary-detail">
                    <span class="detail-label">Fine Date:</span>
                    <span class="detail-value"><?php echo $fine['fine_date']; ?></span>
                </div>
                <div class="summary-detail">
                    <span class="detail-label">Due Date:</span>
                    <span class="detail-value"><?php echo $fine['formatted_due_date']; ?></span>
                </div>
                <div class="summary-detail">
                    <span class="detail-label">Vehicle No:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($fine['vehicle_no']); ?></span>
                </div>
                <div class="summary-detail">
                    <span class="detail-label">Violation:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($fine['violation']); ?></span>
                </div>
                <?php if ($fine['days_remaining'] < 0): ?>
                    <div class="summary-detail">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value" style="color: var(--danger-color);">Overdue</span>
                    </div>
                <?php else: ?>
                    <div class="summary-detail">
                        <span class="detail-label">Days Remaining:</span>
                        <span class="detail-value"><?php echo $fine['days_remaining']; ?> days</span>
                    </div>
                <?php endif; ?>
                <div class="total-amount">
                    <span class="detail-label">Total Amount:</span>
                    <span class="detail-value">Rs. <?php echo number_format($fine['amount'], 2); ?></span>
                </div>
            </div>

            <div class="payment-form">
                <div class="form-header">
                    <h2>Payment Details</h2>
                    <p>Enter your card information to complete the payment</p>
                </div>
                <form id="paymentForm" onsubmit="return processPayment(event)">
                    <input type="hidden" name="fine_id" value="<?php echo $fine_id; ?>">
                    <div class="form-group">
                        <label for="cardName">Cardholder Name</label>
                        <input type="text" id="cardName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="cardNumber">Card Number</label>
                        <input type="text" id="cardNumber" class="form-control" required 
                               pattern="[0-9]{16}" maxlength="16" 
                               placeholder="1234 5678 9012 3456">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="expiryDate">Expiry Date</label>
                            <input type="text" id="expiryDate" class="form-control" required 
                                   pattern="(0[1-9]|1[0-2])\/([0-9]{2})" 
                                   placeholder="MM/YY">
                        </div>
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="text" id="cvv" class="form-control" required 
                                   pattern="[0-9]{3,4}" maxlength="4" 
                                   placeholder="123">
                        </div>
                    </div>
                    <button type="submit" class="submit-button">
                        <i class='bx bx-lock-alt'></i> Pay Rs. <?php echo number_format($fine['amount'], 2); ?>
                    </button>
                    <div class="payment-secure">
                        <i class='bx bx-shield-quarter'></i>
                        Your payment information is secure
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Format card number with spaces
        document.getElementById('cardNumber').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            if (value.length > 16) value = value.slice(0, 16);
            e.target.value = value;
        });

        // Format expiry date
        document.getElementById('expiryDate').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.slice(0, 2) + '/' + value.slice(2, 4);
            }
            e.target.value = value;
        });

        // Format CVV
        document.getElementById('cvv').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 4) value = value.slice(0, 4);
            e.target.value = value;
        });

        function processPayment(event) {
            event.preventDefault();
            const form = event.target;
            const submitButton = form.querySelector('button[type="submit"]');
            
            // Disable submit button
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Processing...';

            // Simulate payment processing
            setTimeout(() => {
                // Send to process-payment.php
                fetch('process_payment.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        fine_id: form.fine_id.value
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Payment Successful!',
                            text: 'Your fine has been paid successfully.',
                            confirmButtonColor: '#2d5ba9'
                        }).then(() => {
                            window.location.href = 'dashboard.php';
                        });
                    } else {
                        throw new Error(data.message || 'Payment failed');
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Payment Failed',
                        text: error.message || 'An error occurred while processing your payment.',
                        confirmButtonColor: '#2d5ba9'
                    });
                    // Re-enable submit button
                    submitButton.disabled = false;
                    submitButton.innerHTML = '<i class="bx bx-lock-alt"></i> Pay Rs. <?php echo number_format($fine["amount"], 2); ?>';
                });
            }, 2000);

            return false;
        }
    </script>

    <?php include_once '../footer.php'; ?>
</body>
</html> 
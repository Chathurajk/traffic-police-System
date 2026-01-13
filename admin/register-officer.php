<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Fetch registered officers
$officers = [];
$query = "SELECT * FROM users WHERE role = 'officer' ORDER BY created_at DESC";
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
    <title>Register Traffic Officer - Admin Dashboard</title>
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

        .content-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            margin-top: 2rem;
        }

        .card {
            background: var(--light-blue);
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: 0 10px 30px -10px rgba(2,12,27,0.7);
            border: 1px solid rgba(100,255,218,0.1);
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-blue);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(100,255,218,0.1);
        }

        .card-header i {
            font-size: 2rem;
            color: var(--accent-blue);
        }

        .card-header h2 {
            color: var(--text-primary);
            font-size: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.5rem;
            background: rgba(100,255,218,0.05);
            border: 1px solid rgba(100,255,218,0.1);
            border-radius: var(--border-radius);
            color: var(--text-primary);
            font-size: 1rem;
            transition: var(--transition);
            height: 2.8rem;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--accent-blue);
            background: rgba(100,255,218,0.1);
        }

        .form-group i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(8px);
            color: var(--accent-blue);
            font-size: 1rem;
            pointer-events: none;
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: transparent;
            border: 1px solid var(--accent-blue);
            border-radius: var(--border-radius);
            color: var(--accent-blue);
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .submit-btn:hover {
            background: rgba(100,255,218,0.1);
            transform: translateY(-2px);
        }

        .officers-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .officers-table th,
        .officers-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(100,255,218,0.1);
        }

        .officers-table th {
            color: var(--accent-blue);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }

        .officers-table tr:hover {
            background: rgba(100,255,218,0.05);
        }

        .officers-table td {
            color: var(--text-secondary);
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: var(--border-radius);
            display: none;
        }

        .alert-success {
            background: rgba(100,255,218,0.1);
            border: 1px solid var(--accent-blue);
            color: var(--accent-blue);
        }

        .alert-error {
            background: rgba(255,99,71,0.1);
            border: 1px solid #ff6347;
            color: #ff6347;
        }

        @media (max-width: 992px) {
            body {
                padding-top: 1rem;
            }
            
            .main-container {
                margin: 2rem auto 1rem;
                padding: 1rem;
            }

            .dashboard-header {
                padding: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .main-container {
                margin: 1rem auto;
            }
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="main-container">
        <div class="dashboard-header">
            <h1>
                <i class='bx bxs-badge-check'></i>
                Traffic Officer Registration
            </h1>
            <p>Manage and register new traffic officers in the system</p>
        </div>

        <div class="content-grid">
            <div class="card">
                <div class="card-header">
                    <i class='bx bxs-user-plus'></i>
                    <h2>New Officer Registration</h2>
                </div>

                <div class="alert alert-success" id="successAlert"></div>
                <div class="alert alert-error" id="errorAlert"></div>
                
                <form id="officerRegistrationForm">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <i class='bx bxs-user'></i>
                        <input type="text" id="username" name="username" required 
                               placeholder="Enter officer's username">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <i class='bx bxs-envelope'></i>
                        <input type="email" id="email" name="email" required 
                               placeholder="Enter officer's email">
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <i class='bx bxs-lock-alt'></i>
                        <input type="password" id="password" name="password" required 
                               placeholder="Create a strong password">
                    </div>

                    <div class="form-group">
                        <label for="license_number">License Number (Optional)</label>
                        <i class='bx bxs-id-card'></i>
                        <input type="text" id="license_number" name="license_number"
                               placeholder="Enter officer's license number if available">
                    </div>

                    <button type="submit" class="submit-btn">
                        <i class='bx bxs-save'></i>
                        Register New Officer
                    </button>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <i class='bx bxs-user-detail'></i>
                    <h2>Registered Officers</h2>
                </div>

                <table class="officers-table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>License</th>
                            <th>Registration Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($officers as $officer): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($officer['username']); ?></td>
                                <td><?php echo htmlspecialchars($officer['email']); ?></td>
                                <td><?php echo $officer['license_number'] ? htmlspecialchars($officer['license_number']) : 'Not provided'; ?></td>
                                <td><?php echo htmlspecialchars($officer['created_at']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('officerRegistrationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('process-officer-registration.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const successAlert = document.getElementById('successAlert');
                const errorAlert = document.getElementById('errorAlert');
                
                if (data.success) {
                    successAlert.textContent = data.message;
                    successAlert.style.display = 'block';
                    errorAlert.style.display = 'none';
                    this.reset();
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    errorAlert.textContent = data.message;
                    errorAlert.style.display = 'block';
                    successAlert.style.display = 'none';
                }
            })
            .catch(error => {
                const errorAlert = document.getElementById('errorAlert');
                errorAlert.textContent = 'An error occurred. Please try again.';
                errorAlert.style.display = 'block';
                document.getElementById('successAlert').style.display = 'none';
            });
        });
    </script>
</body>
</html> 
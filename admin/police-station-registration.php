<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if police station code already exists
    $check_query = "SELECT id FROM police_stations WHERE code = '$code'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error'] = "Police station with this code already exists!";
    } else {
        $query = "INSERT INTO police_stations (name, code, address, phone, email) 
                  VALUES ('$name', '$code', '$address', '$phone', '$email')";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = "Police station registered successfully!";
        } else {
            $_SESSION['error'] = "Error registering police station: " . mysqli_error($conn);
        }
    }
    header('Location: police-station-registration.php');
    exit();
}

// Fetch all police stations for viewing
$stations_query = "SELECT * FROM police_stations ORDER BY name";
$stations_result = mysqli_query($conn, $stations_query);

// Include header
include '../header.php';
?>

<div class="police-station-page">
    <div class="page-header">
        <div class="header-content">
            <h1>Police Station Registration</h1>
            <p>Register and manage police stations in the system</p>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php 
                echo $_SESSION['success'];
                unset($_SESSION['success']);
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?php 
                echo $_SESSION['error'];
                unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>

    <div class="content-container">
        <!-- Registration Form -->
        <div class="registration-form-container">
            <div class="form-header">
                <i class='bx bxs-buildings'></i>
                <h2>Add New Police Station</h2>
            </div>
            <form action="" method="POST" class="registration-form">
                <div class="form-group">
                    <label for="name">Station Name</label>
                    <input type="text" id="name" name="name" required placeholder="Enter station name">
                </div>

                <div class="form-group">
                    <label for="code">Station Code</label>
                    <input type="text" id="code" name="code" required placeholder="Enter unique station code">
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" required placeholder="Enter station address"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" required placeholder="Enter phone number">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required placeholder="Enter email address">
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <i class='bx bx-plus-circle'></i>
                    Register Station
                </button>
            </form>
        </div>

        <!-- View Police Stations -->
        <div class="stations-list-container">
            <div class="list-header">
                <i class='bx bx-list-ul'></i>
                <h2>Registered Police Stations</h2>
            </div>
            <div class="stations-grid">
                <?php while ($station = mysqli_fetch_assoc($stations_result)): ?>
                    <div class="station-card">
                        <div class="station-icon">
                            <i class='bx bxs-buildings'></i>
                        </div>
                        <div class="station-details">
                            <h3><?php echo htmlspecialchars($station['name']); ?></h3>
                            <p class="station-code">Code: <?php echo htmlspecialchars($station['code']); ?></p>
                            <p class="station-address"><?php echo htmlspecialchars($station['address']); ?></p>
                            <div class="station-contacts">
                                <p><i class='bx bxs-phone'></i> <?php echo htmlspecialchars($station['phone']); ?></p>
                                <p><i class='bx bxs-envelope'></i> <?php echo htmlspecialchars($station['email']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<style>
.police-station-page {
    padding: 2rem;
    margin-top: 60px;
    min-height: 100vh;
    background: linear-gradient(rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.95)),
                url('../images/police-station-bg.jpg') no-repeat center center fixed;
    background-size: cover;
}

.page-header {
    background: linear-gradient(135deg, var(--main-color), #000066);
    border-radius: 20px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    color: white;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 139, 0.3);
    position: relative;
    overflow: hidden;
    isolation: isolate;
}

.page-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: url('../images/pattern.png');
    background-blend-mode: soft-light;
    opacity: 0.1;
    z-index: -1;
}

.page-header h1 {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    font-weight: 600;
    letter-spacing: 0.5px;
}

.page-header p {
    font-size: 1.1rem;
    opacity: 1;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
    font-weight: 500;
}

.content-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-top: 2rem;
}

/* Alert Styles */
.alert {
    padding: 1rem;
    border-radius: 10px;
    margin-bottom: 1rem;
    animation: slideIn 0.3s ease;
}

.alert-success {
    background: rgba(40, 167, 69, 0.1);
    border: 1px solid #28a745;
    color: #28a745;
}

.alert-error {
    background: rgba(220, 53, 69, 0.1);
    border: 1px solid #dc3545;
    color: #dc3545;
}

/* Form Styles */
.registration-form-container {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 4px 15px rgba(0, 0, 139, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.form-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
}

.form-header i {
    font-size: 2rem;
    color: var(--main-color);
}

.form-header h2 {
    font-size: 1.8rem;
    color: #333;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

label {
    display: block;
    margin-bottom: 0.5rem;
    color: #555;
    font-weight: 500;
}

input, textarea {
    width: 100%;
    padding: 0.8rem;
    border: 1px solid #ddd;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

textarea {
    height: 100px;
    resize: vertical;
}

input:focus, textarea:focus {
    border-color: var(--main-color);
    box-shadow: 0 0 0 2px rgba(0, 0, 139, 0.1);
    outline: none;
}

.submit-btn {
    background: linear-gradient(135deg, var(--main-color), #000066);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 1rem 2rem;
    font-size: 1.1rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    width: 100%;
    justify-content: center;
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 139, 0.3);
}

.submit-btn i {
    font-size: 1.2rem;
}

/* Stations List Styles */
.stations-list-container {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 4px 15px rgba(0, 0, 139, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.list-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
}

.list-header i {
    font-size: 2rem;
    color: var(--main-color);
}

.list-header h2 {
    font-size: 1.8rem;
    color: #333;
}

.stations-grid {
    display: grid;
    gap: 1.5rem;
    max-height: 600px;
    overflow-y: auto;
    padding-right: 1rem;
}

.stations-grid::-webkit-scrollbar {
    width: 8px;
}

.stations-grid::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.stations-grid::-webkit-scrollbar-thumb {
    background: var(--main-color);
    border-radius: 4px;
}

.station-card {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    display: flex;
    gap: 1.5rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    animation: fadeIn 0.5s ease;
}

.station-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 139, 0.1);
}

.station-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--main-color), #000066);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.station-icon i {
    font-size: 30px;
    color: white;
}

.station-details {
    flex-grow: 1;
}

.station-details h3 {
    color: var(--main-color);
    font-size: 1.3rem;
    margin-bottom: 0.5rem;
}

.station-code {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.station-address {
    color: #444;
    margin-bottom: 1rem;
    line-height: 1.4;
}

.station-contacts {
    display: flex;
    gap: 1rem;
    font-size: 0.9rem;
    color: #666;
}

.station-contacts p {
    display: flex;
    align-items: center;
    gap: 0.3rem;
}

/* Animations */
@keyframes slideIn {
    from {
        transform: translateY(-10px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

/* Responsive Design */
@media (max-width: 1200px) {
    .content-container {
        grid-template-columns: 1fr;
    }

    .registration-form-container,
    .stations-list-container {
        max-width: 800px;
        margin: 0 auto;
    }
}

@media (max-width: 768px) {
    .police-station-page {
        padding: 1rem;
    }

    .page-header {
        padding: 2rem;
    }

    .page-header h1 {
        font-size: 2rem;
    }

    .form-row {
        grid-template-columns: 1fr;
    }

    .station-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .station-contacts {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<?php include '../footer.php'; ?> 
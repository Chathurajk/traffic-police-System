<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
include_once 'header.php';
?>

<section class="about-section">
    <div class="about-container">
        <div class="about-header">
            <h1><i class='bx bx-info-circle'></i> About FinesLanka</h1>
            <p>Your trusted platform for managing and paying traffic fines in Sri Lanka</p>
        </div>

        <div class="about-content">
            <a href="mission.php" class="about-card">
                <div class="card-image">
                    <img src="images/mission.jpg" alt="Our Mission">
                    <div class="card-overlay">
                        <i class='bx bx-bulb'></i>
                    </div>
                </div>
                <div class="card-content">
                    <h3>Our Mission</h3>
                    <p>To provide a transparent, efficient, and user-friendly platform for managing traffic fines in Sri Lanka, making the process of fine payment and management accessible to all citizens.</p>
                    <span class="learn-more">Learn More <i class='bx bx-right-arrow-alt'></i></span>
                </div>
            </a>

            <a href="security.php" class="about-card">
                <div class="card-image">
                    <img src="images/security.jpg" alt="Secure Platform">
                    <div class="card-overlay">
                        <i class='bx bx-shield-check'></i>
                    </div>
                </div>
                <div class="card-content">
                    <h3>Secure Platform</h3>
                    <p>Your data security is our top priority. We use advanced encryption and security measures to protect your information.</p>
                    <span class="learn-more">Learn More <i class='bx bx-right-arrow-alt'></i></span>
                </div>
            </a>

            <a href="support.php" class="about-card">
                <div class="card-image">
                    <img src="images/support.jpg" alt="Customer Support">
                    <div class="card-overlay">
                        <i class='bx bx-support'></i>
                    </div>
                </div>
                <div class="card-content">
                    <h3>Customer Support</h3>
                    <p>Our dedicated support team is always ready to help you with any queries or concerns about your fines or payments.</p>
                    <span class="learn-more">Learn More <i class='bx bx-right-arrow-alt'></i></span>
                </div>
            </a>

            <a href="offence-form.php" class="offence-form">
                <div class="card-image">
                    <img src="images/support.jpg" alt="Customer Support">
                    <div class="card-overlay">
                        <i class='bx bx-support'></i>
                    </div>
                </div>
                <div class="card-content">
                    <h3>Offence Form</h3>
                    <p>Our dedicated support team is always ready to help you with any queries or concerns about your fines or payments.</p>
                    <span class="learn-more">Learn More <i class='bx bx-right-arrow-alt'></i></span>
                </div>
            </a>
        </div>

        <div class="about-features">
            <h2>Key Features</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class='bx bx-search-alt'></i>
                    </div>
                    <h4>Easy Fine Search</h4>
                    <p>Quickly find your fines using your driver's license number</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class='bx bx-credit-card'></i>
                    </div>
                    <h4>Multiple Payment Options</h4>
                    <p>Pay your fines using various secure payment methods</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class='bx bx-history'></i>
                    </div>
                    <h4>Payment History</h4>
                    <p>Access your complete payment history anytime</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class='bx bx-bell'></i>
                    </div>
                    <h4>Notifications</h4>
                    <p>Get instant updates about your fines and payments</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include_once 'footer.php'; ?> 
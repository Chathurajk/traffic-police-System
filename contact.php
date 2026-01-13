<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Add custom stylesheet before including header
echo '<link rel="stylesheet" href="/new_Finelanka/contact.css">';

include_once 'header.php';

$success_message = '';
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } else {
        // Here you would typically send the email or save to database
        // For now, we'll just show a success message
        $success_message = "Thank you for your message. We'll get back to you soon!";
    }
}
?>

<!-- Hero Section -->
<section class="contact-hero">
    <div class="hero-content">
        <h1>Get in Touch</h1>
        <p>We're here to help and answer any question you might have. We look forward to hearing from you.</p>
    </div>
</section>

<!-- Contact Cards -->
<div class="contact-grid">
    <div class="contact-card">
        <div class="contact-icon">
            <i class='bx bx-phone'></i>
        </div>
        <h3>Phone Support</h3>
        <p>Available Monday to Friday<br>9:00 AM - 5:00 PM</p>
        <a href="tel:+94112345678" class="contact-link">
            +94 11 234 5678 <i class='bx bx-right-arrow-alt'></i>
        </a>
    </div>

    <div class="contact-card">
        <div class="contact-icon">
            <i class='bx bx-envelope'></i>
        </div>
        <h3>Email Support</h3>
        <p>Get in touch with our support team<br>24/7 email support</p>
        <a href="mailto:support@fineslanka.lk" class="contact-link">
            support@fineslanka.lk <i class='bx bx-right-arrow-alt'></i>
        </a>
    </div>

    <div class="contact-card">
        <div class="contact-icon">
            <i class='bx bx-map'></i>
        </div>
        <h3>Visit Us</h3>
        <p>Police Headquarters<br>Colombo 01, Sri Lanka</p>
        <a href="#map" class="contact-link">
            View on Map <i class='bx bx-right-arrow-alt'></i>
        </a>
    </div>
</div>

<!-- Contact Form Section -->
<section class="contact-form-section">
    <div class="contact-form-container">
        <div class="form-header">
            <h2>Send us a Message</h2>
            <p>Fill out the form below and we'll get back to you as soon as possible.</p>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="<?php echo $_SESSION['message_type']; ?>-message">
                <i class='bx <?php echo $_SESSION['message_type'] == 'success' ? 'bx-check-circle' : 'bx-error-circle'; ?>'></i>
                <?php 
                    echo $_SESSION['message'];
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                ?>
            </div>
        <?php endif; ?>

        <form action="process_contact.php" method="POST">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" required>
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" required></textarea>
            </div>

            <button type="submit" class="submit-btn">Send Message</button>
        </form>
    </div>
</section>

<!-- Map Section -->
<section id="map" class="map-section">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.798467112574!2d79.85779731477253!3d6.925076993989779!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2591a1d1d0d3d%3A0x3c0b185fd3d7e28f!2sPolice%20Headquarters!5e0!3m2!1sen!2slk!4v1645521547693!5m2!1sen!2slk" allowfullscreen="" loading="lazy"></iframe>
    <div class="map-overlay"></div>
</section>

<?php include_once 'footer.php'; ?> 
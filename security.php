<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
include_once 'header.php';
?>

<section class="security-section">
    <div class="security-container">
        <div class="security-header">
            <h1><i class='bx bx-shield-quarter'></i> Secure Platform</h1>
            <p>Your Data Security is Our Top Priority</p>
        </div>

        <div class="security-content">
            <div class="security-card">
                <div class="card-image">
                    <img src="images/data-protection.jpg" alt="Data Protection">
                    <div class="card-overlay">
                        <i class='bx bx-lock-alt'></i>
                    </div>
                </div>
                <div class="card-content">
                    <h2>Data Protection</h2>
                    <ul>
                        <li><i class='bx bx-check-circle'></i> Implements end-to-end encryption to safeguard user and system data.</li>
                        <li><i class='bx bx-check-circle'></i> Uses secure cloud storage with restricted access for sensitive information.</li>
                        <li><i class='bx bx-check-circle'></i> Regular data backups to prevent loss due to system failures or cyberattacks.</li>
                        <li><i class='bx bx-check-circle'></i> Enforces role-based access control (RBAC) to ensure only authorized personnel can access specific data.</li>
                        <li><i class='bx bx-check-circle'></i> Monitors system activity with audit logs to detect unauthorized access or anomalies.</li>
                    </ul>
                </div>
            </div>

            <div class="security-card">
                <div class="card-image">
                    <img src="images/payment-security.jpg" alt="Payment Security">
                    <div class="card-overlay">
                        <i class='bx bx-credit-card'></i>
                    </div>
                </div>
                <div class="card-content">
                    <h2>Payment Security</h2>
                    <ul>
                        <li><i class='bx bx-check-circle'></i> Utilizes SSL/TLS encryption for secure online transactions.</li>
                        <li><i class='bx bx-check-circle'></i> Integrates trusted payment gateways that comply with PCI-DSS standards.</li>
                        <li><i class='bx bx-check-circle'></i> Implements two-factor authentication (2FA) for payment verifications.</li>
                        <li><i class='bx bx-check-circle'></i> Provides real-time fraud detection and alerts for suspicious activities.</li>
                        <li><i class='bx bx-check-circle'></i> Issues digital payment receipts for transparency and record-keeping.</li>
                    </ul>
                </div>
            </div>

            <div class="security-card">
                <div class="card-image">
                    <img src="images/privacy.jpg" alt="Privacy Measures">
                    <div class="card-overlay">
                        <i class='bx bx-user-check'></i>
                    </div>
                </div>
                <div class="card-content">
                    <h2>Privacy Measures</h2>
                    <ul>
                        <li><i class='bx bx-check-circle'></i> Collects only necessary user data to minimize exposure to risks.</li>
                        <li><i class='bx bx-check-circle'></i> Encrypts personally identifiable information (PII) to protect user identities.</li>
                        <li><i class='bx bx-check-circle'></i> Ensures anonymous dispute resolution to prevent bias or privacy breaches.</li>
                        <li><i class='bx bx-check-circle'></i> Offers user control over data sharing through privacy settings.</li>
                        <li><i class='bx bx-check-circle'></i> Complies with Sri Lanka's data protection laws to safeguard user rights.</li>
                    </ul>
                </div>
            </div>

            <div class="security-card">
                <div class="card-image">
                    <img src="images/compliance.jpg" alt="Compliance">
                    <div class="card-overlay">
                        <i class='bx bx-certification'></i>
                    </div>
                </div>
                <div class="card-content">
                    <h2>Compliance</h2>
                    <ul>
                        <li><i class='bx bx-check-circle'></i> Adheres to Sri Lanka's Cybersecurity Act for secure digital transactions.</li>
                        <li><i class='bx bx-check-circle'></i> Follows GDPR-like principles for data privacy and user consent management.</li>
                        <li><i class='bx bx-check-circle'></i> Ensures compliance with Sri Lanka Payment Card Industry (PCI) regulations.</li>
                        <li><i class='bx bx-check-circle'></i> Conducts regular security audits and vulnerability assessments.</li>
                        <li><i class='bx bx-check-circle'></i> Maintains legal and regulatory transparency for all stakeholders.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include_once 'footer.php'; ?> 
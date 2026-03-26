<?php
require_once 'db.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input data
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $cause = trim($_POST['cause'] ?? '');
    $message_text = trim($_POST['message'] ?? '');

    // Validate required fields
    if (empty($first_name) || empty($last_name) || empty($email) || $amount <= 0) {
        $message = 'Please fill in all required fields and ensure the donation amount is greater than 0.';
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $message_type = 'error';
    } else {
        try {
            // Insert donation into database
            $stmt = $pdo->prepare("
                INSERT INTO donations (first_name, last_name, email, phone, amount, cause, message)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $first_name,
                $last_name,
                $email,
                $phone,
                $amount,
                $cause,
                $message_text
            ]);

            $message = 'Thank you for your generous donation! Your contribution will help make a real difference.';
            $message_type = 'success';

            // Here you would typically integrate with a payment processor
            // For now, we'll just store the donation information

        } catch(PDOException $e) {
            $message = 'There was an error processing your donation. Please try again.';
            $message_type = 'error';
            error_log('Donation error: ' . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Donation Processed — HopeRoots</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
    .message {
        padding: 2rem;
        border-radius: 12px;
        margin: 2rem 0;
        text-align: center;
        font-size: 1.1rem;
    }
    .message.success {
        background: rgba(74,124,89,0.1);
        border: 2px solid var(--moss);
        color: var(--earth);
    }
    .message.error {
        background: rgba(212,133,74,0.1);
        border: 2px solid var(--amber);
        color: var(--earth);
    }
    .back-link {
        display: inline-block;
        margin-top: 2rem;
        padding: 12px 24px;
        background: var(--earth);
        color: var(--cream);
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s;
    }
    .back-link:hover {
        background: var(--moss);
        transform: translateY(-2px);
    }
</style>
</head>
<body>
  <!-- Navigation -->
  <nav>
    <div class="logo">HopeRoots <span>🌱</span></div>
    <ul class="nav-links">
      <li><a href="index.html">Home</a></li>
      <li><a href="causes.html">Causes</a></li>
      <li><a href="donate.html">Donate</a></li>
      <li><a href="volunteers.html">Volunteers</a></li>
      <li><a href="contact.html">Contact</a></li>
      <li><a href="donate.html" class="nav-donate">Donate Now</a></li>
    </ul>
  </nav>

  <!-- Result Section -->
  <section style="min-height: 60vh; display: flex; align-items: center; justify-content: center; text-align: center;">
    <div style="max-width: 600px;">
      <div class="section-tag">Donation Status</div>
      <h2>Thank You for Your Support</h2>

      <?php if ($message): ?>
        <div class="message <?php echo $message_type; ?>">
          <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>

      <p>Your generosity helps us continue our mission of creating lasting change in communities around the world.</p>

      <a href="index.html" class="back-link">Return to Home</a>
      <a href="causes.html" class="back-link" style="margin-left: 1rem;">View Our Causes</a>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="logo">HopeRoots <span>🌱</span></div>
        <p>Empowering communities through sustainable development and compassionate action. Join us in creating lasting change.</p>
      </div>
      <div class="footer-col">
        <h4>Programs</h4>
        <ul>
          <li><a href="causes.html">Education</a></li>
          <li><a href="causes.html">Healthcare</a></li>
          <li><a href="causes.html">Clean Water</a></li>
          <li><a href="causes.html">Food Security</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Get Involved</h4>
        <ul>
          <li><a href="volunteers.html">Volunteer</a></li>
          <li><a href="donate.html">Donate</a></li>
          <li><a href="causes.html">Our Causes</a></li>
          <li><a href="contact.html">Contact Us</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Connect</h4>
        <ul>
          <li><a href="#">Newsletter</a></li>
          <li><a href="#">Facebook</a></li>
          <li><a href="#">Twitter</a></li>
          <li><a href="#">Instagram</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2024 HopeRoots. All rights reserved.</p>
      <div class="social-links">
        <a href="#" class="social-link">📘</a>
        <a href="#" class="social-link">🐦</a>
        <a href="#" class="social-link">📷</a>
      </div>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>
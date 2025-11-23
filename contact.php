<?php
require_once 'includes/config.php';

// Initialize
$alert = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $to = "admin@quickcon.in";
        $subject = "Contact Form Message from $name";
        $body =
            "Name: $name\n" .
            "Email: $email\n\n" .
            "Message:\n$message";
        $headers = "From: $email\r\nReply-To: $email\r\n";
        if (mail($to, $subject, $body, $headers)) {
            $alert = '<div class="alert alert-success mt-3">Thank you! Your message has been sent.</div>';
        } else {
            $alert = '<div class="alert alert-danger mt-3">Sorry, something went wrong. Please try again later.</div>';
        }
    } else {
        $alert = '<div class="alert alert-warning mt-3">Please fill all fields with a valid email address.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - <?php echo SITE_NAME; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap & Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="/css/style.css" rel="stylesheet">
    <style>
        .contact-header {
            background-color: #2568ef;
            color: #fff;
            padding: 42px 24px 24px 24px;
            border-radius: 0 0 20px 20px;
            margin-bottom: 40px;
            text-align: center;
        }
        .contact-header h1 {
            font-size: 2rem;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 0;
        }
        .contact-section {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 12px 0 rgba(96,112,170,0.09);
            padding: 2rem;
            margin-bottom: 40px;
        }
        body {
            background: #f5f8fa;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/index.php">
      <i class="fas fa-graduation-cap me-2"></i>Gov Exam Quiz Portal
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/index.php"><i class="fas fa-home me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/user/leaderboard.php"><i class="fas fa-trophy me-1"></i>Leaderboard</a></li>
        <li class="nav-item"><a class="nav-link" href="/terms.php"><i class="fas fa-file-contract me-1"></i>Terms</a></li>
        <li class="nav-item"><a class="nav-link" href="/privacy.php"><i class="fas fa-user-shield me-1"></i>Privacy</a></li>
        <li class="nav-item"><a class="nav-link" href="/contact.php"><i class="fas fa-envelope me-1"></i>Contact Us</a></li>
        <li class="nav-item"><a class="nav-link" href="/user/profile.php"><i class="fas fa-user me-1"></i>Profile</a></li>
      </ul>
      <!-- User dropdown, show only if user logged-in -->
      <!-- You can add PHP logic here if needed for login/logout -->
    </div>
  </div>
</nav>

<!-- Navbar matching old theme -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/index.php">
      <i class="fas fa-graduation-cap me-2"></i><?php echo SITE_NAME; ?>
    </a>
    <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/index.php"><i class="fas fa-home me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/user/leaderboard.php"><i class="fas fa-trophy me-1"></i>Leaderboard</a></li>
        <li class="nav-item"><a class="nav-link" href="/user/profile.php"><i class="fas fa-user me-1"></i>Profile</a></li>
    </ul>
  </div>
</nav>
<div class="container mt-5"style="padding-top:90px;>
    <div class="contact-header shadow">
        <i class="fas fa-envelope-open-text fa-2x mb-3"></i>
        <h1>Contact Us</h1>
    </div>
    <div class="contact-section shadow">
        <p>We’d love to hear from you! Fill out the form below and we’ll get back to you as soon as possible.</p>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="name" class="form-label">Your Name</label>
                <input class="form-control" id="name" name="name" type="text" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Your Email</label>
                <input class="form-control" id="email" name="email" type="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" name="message" rows="5" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-1"></i>Send Message</button>
        </form>
        <?php echo $alert; ?>
        <p class="mt-4 text-muted">Or email us directly at <strong>admin@quickcon.in</strong></p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

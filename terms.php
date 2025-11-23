<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Terms and Conditions - <?php echo SITE_NAME; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
    <style>
        .policy-header {
            background-color: #2568ef;
            color: #fff;
            padding: 42px 24px 24px 24px;
            border-radius: 0 0 20px 20px;
            margin-bottom: 40px;
            text-align: center;
        }
        .policy-header h1 {
            font-size: 2rem;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 0;
        }
        .terms-section {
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

    <!-- Navbar (old theme) -->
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

    <!-- Main -->
    <div class="container mt-5">
        <div class="policy-header shadow">
            <i class="fas fa-file-contract fa-2x mb-3"></i>
            <h1>Terms and Conditions</h1>
        </div>
        <div class="terms-section shadow">
            <p>
                Please read these Terms and Conditions ("Terms", "Terms and Conditions") carefully before using <strong><?php echo SITE_NAME; ?></strong> (the "Service"). By accessing or using the Service, you agree to be bound by these terms.
            </p>
            <ul>
                <li>
                    <b>Use of Service:</b> You must use this site for lawful purposes only. Do not attempt to disrupt or harm the site or its users.
                </li>
                <li>
                    <b>Account Responsibility:</b> You are responsible for maintaining the security of your account and password.
                </li>
                <li>
                    <b>Intellectual Property:</b> All content, quizzes, and resources belong to <?php echo SITE_NAME; ?> unless otherwise specified. Do not reproduce without permission.
                </li>
                <li>
                    <b>Content Changes:</b> We reserve the right to update, change, or remove quizzes and features at any time.
                </li>
                <li>
                    <b>Termination:</b> We may suspend or terminate accounts found violating our terms.
                </li>
                <li>
                    <b>Limitation of Liability:</b> We are not liable for any damages or losses resulting from use of the site.
                </li>
                <li>
                    <b>Policy Updates:</b> We may update these terms. Changes will be posted here.
                </li>
                <li>
                    <b>Contact:</b> If you have questions about these terms, email us at <b>admin@quickcon.in</b>.
                </li>
            </ul>
            <p>
                If you do not agree to these terms, please do not use <?php echo SITE_NAME; ?>.
            </p>
        </div>
    </div>
    <!-- End Main -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

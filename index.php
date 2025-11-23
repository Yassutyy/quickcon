<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';


// ...any other includes...

$today = date('Y-m-d');
$today_quizzes = getTodaysQuizzes($today);

// Choose which to feature as the daily challenge (first one for example)
$daily_quiz = !empty($today_quizzes) ? $today_quizzes[0] : null;

// Get today's date
$today = date('Y-m-d');

// Get today's quizzes
$today_quizzes = getTodaysQuizzes($today);

// Get statistics
$total_users = getTotalUsers();
$total_quizzes = getTotalQuizzes();  
$today_attempts = getTodayAttempts($today);

// Get top performers for today
$top_performers = getTopPerformers(null, $today, 3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Master Government Exam Preparation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Navigation -->
    <!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo SITE_URL; ?>index.php">
            <i class="fas fa-graduation-cap me-2"></i>
            <?php echo SITE_NAME; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="<?php echo SITE_URL; ?>index.php">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo SITE_URL; ?>user/leaderboard.php" class="nav-link">
                        <i class="fas fa-trophy me-1"></i>Leaderboard
                    </a>
                </li>
                <li class="nav-item">
                      <a href="<?php echo SITE_URL; ?>terms.php" class="nav-link">
                           <i class="fas fa-file-contract me-1"></i>Terms
                      </a>
                </li>
<li class="nav-item">
    <a href="<?php echo SITE_URL; ?>privacy.php" class="nav-link">
        <i class="fas fa-user-shield me-1"></i>Privacy
    </a>
</li>
<li class="nav-item">
    <a href="<?php echo SITE_URL; ?>contact.php" class="nav-link">
        <i class="fas fa-envelope me-1"></i>Contact Us
    </a>
</li>

                <?php if (isUserLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>user/profile.php">
                            <i class="fas fa-user me-1"></i>Profile
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if (isUserLoggedIn()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>user/profile.php">
                                <i class="fas fa-user me-2"></i>Profile
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>user/logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>user/login.php">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light ms-2" href="<?php echo SITE_URL; ?>user/register.php">
                            <i class="fas fa-user-plus me-1"></i>Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

    <!-- Hero Section -->
    <section class="hero-section py-5 mt-5 bg-light text-center">
  <div class="container">
    <h1 class="display-3 fw-bold text-primary mb-4">
      Master English for Government Exams
    </h1>
    <p class="lead text-secondary mb-5" style="max-width: 700px; margin: 0 auto; font-size: 1.3rem;">
      Master English vocabulary, idioms, phrasal verbs, and one-word substitutions from daily newspaper editorials.<br>
      Prepare for SSC, SBI PO, IBPS, RBI, UPSC, and other government job exams.
    </p>
    <?php if (!isUserLoggedIn()): ?>
      <div class="d-flex justify-content-center gap-4">
        <a href="/user/register.php" class="btn btn-primary btn-lg px-5">
          <i class="fas fa-rocket me-2"></i>Start Learning
        </a>
        <a href="#today-quizzes" class="btn btn-outline-primary btn-lg px-5">
          <i class="fas fa-play me-2"></i>Take Quiz
        </a>
      </div>
    <?php endif; ?>
  </div>
  </section>
  
  
  <?php if (!empty($today_quizzes)): ?>
<section class="py-5 bg-warning bg-opacity-10 text-center">
  <div class="container">
    <!-- Daily Challenge -->
    <h2 class="fw-bold mb-2 text-warning"><i class="fas fa-star me-2"></i>Today's Quiz Challenge</h2>
    <h4 class="mb-3"><?php echo htmlspecialchars($daily_quiz['title']); ?></h4>
    <p class="mb-4 text-secondary">
      <?php echo htmlspecialchars($daily_quiz['category_name']); ?> &mdash;
      <?php echo $daily_quiz['question_count']; ?> Questions • 
      <span class="fw-bold text-primary">Time: 1 minute 30 seconds</span>

    </p>
    <a href="/user/quiz.php?quiz_id=<?php echo $daily_quiz['id']; ?>" class="btn btn-primary btn-lg mb-2">
      <i class="fas fa-bolt me-1"></i>Take Challenge
    </a>

    <!-- Quick Links to Other Quizzes -->
    <?php if (count($today_quizzes) > 1): ?>
      <div class="mt-4">
        <h5 class="fw-bold mb-3 text-secondary">Also Try Today's Other Quizzes:</h5>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <?php foreach ($today_quizzes as $quiz): ?>
            <?php if ($quiz['id'] != $daily_quiz['id']): ?>
              <a href="/user/quiz.php?quiz_id=<?php echo $quiz['id']; ?>" class="btn btn-outline-primary">
                <?php echo htmlspecialchars($quiz['title']); ?>
              </a>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>







    <!-- Today's Quizzes -->
    <section id="today-quizzes" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Today's Quizzes</h2>
                <p class="text-secondary">Challenge yourself with today's carefully curated questions</p>
            </div>
            
            <?php if (empty($today_quizzes)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                    <h4>No quizzes available for today</h4>
                    <p class="text-muted">Please check back tomorrow for new quizzes!</p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($today_quizzes as $quiz): ?>
                        <?php
                        $user_attempted = false;
                        $user_result = null;
                        
                        if (isUserLoggedIn()) {
                            $user_result = getUserQuizResult($_SESSION['user_id'], $quiz['id']);
                            $user_attempted = !empty($user_result);
                        }
                        ?>
                        <div class="col-lg-6 col-xl-3">
                            <div class="quiz-card h-100 card border-0 shadow-sm">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="quiz-icon me-3">
                                            <i class="<?php echo $quiz['icon']; ?> fa-2x"></i>
                                        </div>
                                        <div>
                                            <h5 class="card-title mb-1"><?php echo htmlspecialchars($quiz['category_name']); ?></h5>
                                            <small class="text-muted"><?php echo $quiz['question_count']; ?> Questions</small>
                                        </div>
                                    </div>
                                    
                                    <p class="card-text text-secondary mb-3">
                                        <?php echo htmlspecialchars($quiz['title']); ?>
                                    </p>
                                    
                                    <div class="quiz-meta mb-3">
                                        <div class="d-flex justify-content-between text-sm">
                                            <span class="text-primary">Time: 10 minutes </span>
                                            <span><i class="fas fa-calendar me-1"></i><?php echo formatDate($quiz['quiz_date']); ?></span>
                                        </div>
                                    </div>
                                    
                                    <?php if ($user_attempted): ?>
                                        <div class="user-result mb-3 p-3 bg-light rounded">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong class="text-success">Completed</strong><br>
                                                    <small>Score: <?php echo round($user_result['score'], 1); ?>%</small>
                                                </div>
                                                <div class="text-end">
                                                    <small>Time: <?php echo formatTime($user_result['time_taken']); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <a href="/user/result.php?quiz_id=<?php echo $quiz['id']; ?>" class="btn btn-outline-primary">
                                                <i class="fas fa-chart-line me-1"></i>View Results
                                            </a>
                                            <a href="/user/leaderboard.php?category=<?php echo $quiz['category_id']; ?>" class="btn btn-outline-secondary btn-sm">
                                                <i class="fas fa-trophy me-1"></i>Leaderboard
                                            </a>
                                        </div>
                                    <?php elseif (isUserLoggedIn()): ?>
                                        <div class="d-grid">
                                            <a href="/user/quiz.php?quiz_id=<?php echo $quiz['id']; ?>" class="btn btn-primary">
                                                <i class="fas fa-play me-1"></i>Start Quiz
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center">
                                            <p class="text-muted mb-2">No attempts yet.</p>
                                            <p class="mb-3"><strong>Be the first to take the quiz!</strong></p>
                                            <div class="d-grid gap-2">
                                                <a href="/user/login.php?redirect=<?php echo urlencode('/user/quiz.php?quiz_id=' . $quiz['id']); ?>" class="btn btn-primary">
                                                    <i class="fas fa-sign-in-alt me-1"></i>Login to Start
                                                </a>
                                                <a href="/user/register.php" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-user-plus me-1"></i>Register
                                                </a>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Top Performers Section -->
    <?php if (!empty($top_performers)): ?>
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">🏆 Today's Top Performers</h2>
                <p class="text-secondary">Outstanding achievements in today's quizzes</p>
            </div>
            <div class="row justify-content-center">
                <?php foreach ($top_performers as $index => $performer): ?>
                    <div class="col-md-4 mb-4">
                        <div class="performer-card text-center p-4 rounded shadow-sm h-100">
                            <div class="position-badge mb-3">
                                <?php
                                $badges = ['🥇', '🥈', '🥉'];
                                $colors = ['warning', 'secondary', 'warning'];
                                echo '<span class="badge bg-' . $colors[$index] . ' fs-4">' . $badges[$index] . '</span>';
                                ?>
                            </div>
                            <h5 class="fw-bold"><?php echo htmlspecialchars($performer['name']); ?></h5>
                            <p class="text-muted mb-2"><?php echo htmlspecialchars($performer['category_name']); ?></p>
                            <div class="performance-stats">
                                <div class="stat-item">
                                    <strong class="text-success"><?php echo round($performer['score'], 1); ?>%</strong>
                                    <small class="d-block text-muted">Score</small>
                                </div>
                                <div class="stat-item mt-2">
                                    <strong class="text-primary"><?php echo formatTime($performer['time_taken']); ?></strong>
                                    <small class="d-block text-muted">Time Taken</small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="/user/leaderboard.php" class="btn btn-outline-primary">
                    <i class="fas fa-trophy me-2"></i>View Full Leaderboard
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Why Choose Our Platform?</h2>
                <p class="text-secondary">Everything you need to excel in government exams</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-newspaper fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Editorial Based</h5>
                        <p class="text-muted">Questions sourced from leading newspaper editorials</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-chart-line fa-3x text-success"></i>
                        </div>
                        <h5 class="fw-bold">Performance Tracking</h5>
                        <p class="text-muted">Detailed analytics and progress monitoring</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-trophy fa-3x text-warning"></i>
                        </div>
                        <h5 class="fw-bold">Competitive Learning</h5>
                        <p class="text-muted">Leaderboards and peer comparison</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-mobile-alt fa-3x text-info"></i>
                        </div>
                        <h5 class="fw-bold">Mobile Friendly</h5>
                        <p class="text-muted">Study anywhere, anytime on any device</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <?php if (!isUserLoggedIn()): ?>
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="fw-bold mb-3">Ready to Start Your Journey?</h2>
            <p class="lead mb-4">
                Join thousands of aspirants and boost your government exam preparation
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="/user/register.php" class="btn btn-light btn-lg">
                    <i class="fas fa-user-plus me-2"></i>Register Now
                </a>
                <a href="/user/login.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-primary text-light pt-4 pb-2">
  <div class="container">
    <div class="row align-items-center mb-3">
      <div class="col-md-6 mb-2 mb-md-0">
        <h5 class="fw-bold mb-1" style="letter-spacing:1px"><?php echo SITE_NAME; ?></h5>
        <p class="mb-0 text-white-50" style="font-size:1rem;">
            Your gateway to <span class="text-warning">government exam</span> success through <span class="text-info">English mastery</span>.
        </p>
      </div>
      <div class="col-md-6 text-md-end text-center">
        <div class="social-links mb-2">
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="fab fa-twitter"></i></a>
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle me-2"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="fab fa-youtube"></i></a>
        </div>
        <p class="text-white-50 mb-0" style="font-size:0.98rem;">
            &copy; <?php echo date('Y'); ?> <span class="text-light"><?php echo SITE_NAME; ?></span>. All rights reserved.
        </p>
      </div>
    </div>
  </div>
</footer>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^=\"#\"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Auto-refresh session
        setInterval(() => {
            fetch('/includes/refresh_session.php')
                .catch(error => console.log('Session refresh failed:', error));
        }, 300000); // Every 5 minutes
    </script>
</body>
</html>
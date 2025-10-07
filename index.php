<?php
include 'headerfooter.php';
include 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// If already logged in, redirect directly
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin_dashboard.php');
        exit;
    } elseif ($_SESSION['role'] === 'student') {
        header('Location: student_dashboard.php');
        exit;
    }
}

displayHeader("Welcome | Exam Portal");
?>
<link rel="stylesheet" href="index.css">

<div class="hero-section fade-in">
  <h1>🎓 Welcome to the Exam Result Portal</h1>
  <p class="tagline">A simple and secure way to manage and view student results online.</p>

  <div class="cta-buttons">
    <a href="login.php" class="btn primary">🔑 Login</a>
    <a href="#about" class="btn secondary">📘 Learn More</a>
  </div>
</div>

<section id="about" class="about-section">
  <h2>About Our Portal</h2>
  <p>This portal helps institutions easily manage students, subjects, exams, and results — all in one place. Students can view their personalized results securely, and administrators can manage everything effortlessly.</p>

  <div class="features-grid">
    <div class="feature-card">
      <div class="icon">📊</div>
      <h3>Result Management</h3>
      <p>Admins can add, update, and view results instantly.</p>
    </div>

    <div class="feature-card">
      <div class="icon">🎓</div>
      <h3>Student Dashboard</h3>
      <p>Students can view their results and profile easily.</p>
    </div>

    <div class="feature-card">
      <div class="icon">🧪</div>
      <h3>Exam Management</h3>
      <p>Manage exam schedules and subjects seamlessly.</p>
    </div>

    <div class="feature-card">
      <div class="icon">🔐</div>
      <h3>Secure Login</h3>
      <p>Role-based login ensures data safety for students and admins.</p>
    </div>
  </div>
</section>

<?php displayFooter(); ?>

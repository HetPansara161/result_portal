<?php
include 'headerfooter.php';
include 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

displayHeader("About | Exam Portal");
?>
<link rel="stylesheet" href="about.css">

<div class="about-hero fade-in">
  <h1>📘 About Our Exam Portal</h1>
  <p>Your complete solution for managing exams, students, and results in one place.</p>
</div>

<section class="about-section fade-in">
  <h2>🎓 What is the Exam Portal?</h2>
  <p>
    The Exam Portal is a web-based system designed to simplify how educational institutions
    manage students, subjects, exams, and results. With secure login, user-friendly dashboards,
    and robust features, it ensures a smooth experience for both administrators and students.
  </p>
</section>

<section class="mission-section fade-in">
  <h2>🎯 Our Mission</h2>
  <p>
    To make result management effortless and accessible. We aim to replace manual processes with
    automated, error-free, and secure digital workflows — saving time and improving accuracy.
  </p>
</section>

<section class="features-section fade-in">
  <h2>🛠️ Key Features</h2>
  <div class="features-grid">
    <div class="feature-card">
      <div class="icon">📊</div>
      <h3>Result Management</h3>
      <p>Admins can add, edit, and publish student results in real-time.</p>
    </div>

    <div class="feature-card">
      <div class="icon">🎓</div>
      <h3>Student Dashboard</h3>
      <p>Students can view their results, profile, and subjects anytime.</p>
    </div>

    <div class="feature-card">
      <div class="icon">🧪</div>
      <h3>Exam Scheduling</h3>
      <p>Manage exam names, subjects, and schedules with ease.</p>
    </div>

    <div class="feature-card">
      <div class="icon">🔐</div>
      <h3>Secure Access</h3>
      <p>Role-based login for students and admins ensures data privacy.</p>
    </div>
  </div>
</section>

<section class="developer-section fade-in">
  <h2>👨‍💻 Developed By</h2>
  <p>
    This project was developed as part of the <strong>Web Development Fundamentals (WDF)</strong> course,
    combining HTML, CSS, JavaScript, PHP, and MySQL to build a real-world application.
  </p>
</section>

<?php displayFooter(); ?>

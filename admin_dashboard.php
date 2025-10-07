<?php
include 'headerfooter.php';
include 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

displayHeader("Admin Dashboard");
?>
<link rel="stylesheet" href="admin_dashboard.css">

<div class="dashboard-container fade-in">
  <h1>👨‍💼 Welcome, Admin</h1>
  <p class="subtitle">Manage and monitor all parts of the Exam Portal from one place.</p>

  <div class="dashboard-grid">
    <a href="manage_students.php" class="card">
      <div class="icon">🎓</div>
      <h2>Manage Students</h2>
      <p>Add, update, delete students and view their details.</p>
    </a>

    <a href="manage_results.php" class="card">
      <div class="icon">📈</div>
      <h2>Manage Results</h2>
      <p>Add or edit exam results and view performance.</p>
    </a>

    <a href="manage_subjects.php" class="card">
      <div class="icon">📚</div>
      <h2>Manage Subjects</h2>
      <p>Add, update, or delete subjects easily.</p>
    </a>

    <a href="manage_exams.php" class="card">
      <div class="icon">🧪</div>
      <h2>Manage Exams</h2>
      <p>Create, update, or remove exams and dates.</p>
    </a>

    <a href="view_reports.php" class="card">
      <div class="icon">📊</div>
      <h2>Reports & Stats</h2>
      <p>Analyze student performance and generate reports.</p>
    </a>

    <a href="logout.php" onclick="return confirmLogout();" class="card danger">
      <div class="icon">🚪</div>
      <h2>Logout</h2>
      <p>Sign out of the admin panel safely.</p>
    </a>
  </div>
</div>

<?php displayFooter(); ?>

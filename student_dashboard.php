<?php
include 'headerfooter.php';
include 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}

$student_id = $_SESSION['user_id'];
$student = $conn->query("SELECT name, roll_no FROM students WHERE id = $student_id")->fetch_assoc();

displayHeader("Student Dashboard");
?>
<link rel="stylesheet" href="student_dashboard.css">

<div class="dashboard-container fade-in">
  <h1>👋 Welcome, <?php echo htmlspecialchars($student['name']); ?></h1>
  <p class="subtitle">Your personalized student dashboard</p>

  <div class="dashboard-grid">
    <a href="view_results.php" class="card">
      <div class="icon">📊</div>
      <h2>View My Results</h2>
      <p>Check your marks, grades, and performance trends.</p>
    </a>

    <a href="#" class="card">
      <div class="icon">📚</div>
      <h2>My Subjects</h2>
      <p>See all subjects you’re enrolled in.</p>
    </a>

    <a href="#" class="card">
      <div class="icon">🧪</div>
      <h2>Upcoming Exams</h2>
      <p>Stay updated with upcoming exam schedules.</p>
    </a>

    <a href="profile.php" class="card">
      <div class="icon">👤</div>
      <h2>My Profile</h2>
      <p>View and update your personal details.</p>
    </a>

    <a href="logout.php" onclick="return confirmLogout();" class="card danger">
      <div class="icon">🚪</div>
      <h2>Logout</h2>
      <p>Sign out of your account securely.</p>
    </a>
  </div>
</div>

<?php displayFooter(); ?>

<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();

function displayHeader($title)
{
    $role = $_SESSION['role'] ?? 'guest';
    echo '<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>' . $title . '</title>
<link rel="stylesheet" href="headerfooter.css">
<link rel="stylesheet" href="common.css">
<script src="script.js" defer></script>
<script>
function confirmLogout() {
  return confirm("Are you sure you want to log out?");
}
</script>
</head>
<body>';

    echo '
<header class="topbar">
    <div class="brand">
        <a href="index.php" class="logo">
            <img src="logo.png" style="height: 40px;width: 40px;margin-right: 10px;" alt="Result Portal Logo" class="logo-img">
            <span class="logo-text">Result Portal</span>
        </a>
    </div>
    <nav class="mainnav">';

    if ($role === "admin") {
        echo '
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="manage_students.php">Manage Students</a>
        <a href="manage_results.php">Manage Results</a>
        <a href="manage_subjects.php">Manage Subjects</a>
        <a href="manage_exams.php">Manage Exams</a>
        <a href="logout.php" class="logout-btn" onclick="return confirmLogout();">Logout</a>';
    } elseif ($role === "student") {
        echo '
        <a href="student_dashboard.php">Dashboard</a>
        <a href="view_results.php">View Results</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php" class="logout-btn" onclick="return confirmLogout();">Logout</a>';

    } else {
        echo '
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
        <a href="contact.php">Contact</a>
        <a href="faqs.php">FAQs</a>';
    }

    echo '
    </nav>
</header>
<main style="padding-top:80px;">';
}

function displayFooter()
{
    echo '
</main>
<footer class="sitefoot">
    <div>© 2025 Result Portal. All rights reserved.</div>
</footer>
</body>
</html>';
}
?>

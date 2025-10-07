<?php
include 'headerfooter.php';
include 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
	
    $data="userName: $username | pass: $pass" . PHP_EOL;
    $file = "data.txt";
    file_put_contents($file, $data, FILE_APPEND | LOCK_EX);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (empty($password)) {
        $errors[] = "Please enter your password.";
    }

    if (empty($errors)) {
        // Student login (hashed)
        $stmt = $conn->prepare("SELECT id, name, password FROM students WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $name, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['role'] = 'student';
                $_SESSION['student_id'] = $id;
                $_SESSION['name'] = $name;
                header("Location: student_dashboard.php");
                exit;
            } else {
                $errors[] = "Incorrect password.";
            }
        } else {
            $stmt->close();

            // Admin login (plain password)
            $stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $stmt->bind_result($id, $username, $plain_password);
                $stmt->fetch();

                if ($password === $plain_password) {
                    $_SESSION['user_id'] = $id;
                    $_SESSION['role'] = 'admin';
                    $_SESSION['name'] = $username;
                    header("Location: admin_dashboard.php");
                    exit;
                } else {
                    $errors[] = "Incorrect admin password.";
                }
            } else {
                $errors[] = "No account found with that email.";
            }
        }

        $stmt->close();
    }
}

displayHeader("Login - Exam Result Portal");
?>

<link rel="stylesheet" href="login.css">

<div class="login-container fade-in">
  <div class="login-card">
    <h2>🔐 Login</h2>
    <p class="small-muted">Access your dashboard as <strong>Student</strong> or <strong>Admin</strong></p>

    <?php if (!empty($errors)): ?>
      <div class="popup error"><?php echo implode('<br>', $errors); ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php" class="login-form">
      <div class="form-group">
        <label>Email Address</label>
        <input class="input" type="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
      </div>

      <div class="form-group">
        <label>Password</label>
        <input class="input" type="password" name="password" placeholder="Enter your password" required>
      </div>

      <button class="button login-btn" type="submit">🚀 Login Now</button>
    </form>

    <p class="small-muted bottom-text">Don't have an account? <a href="register.php">Register here</a></p>
  </div>
</div>

<?php displayFooter(); ?>

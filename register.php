<?php 
include 'headerfooter.php'; 
include 'db.php'; 
if (session_status() === PHP_SESSION_NONE) session_start();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $roll = trim($_POST['roll_no'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($name) < 3) $errors[] = 'Name must be at least 3 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
    if (!preg_match('/^[A-Za-z0-9\-]{3,20}$/', $roll)) $errors[] = 'Invalid roll number format.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('SELECT id FROM students WHERE email=? OR roll_no=?');
        $stmt->bind_param('ss', $email, $roll);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = 'Email or Roll Number already registered.';
        } else {
            $stmt->close();
            $stmt = $conn->prepare('INSERT INTO students (name, email, password, roll_no) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $name, $email, $hash, $roll);
            if ($stmt->execute()) {
                $success = true;
            } else {
                $errors[] = 'Database error. Please try again.';
            }
            $stmt->close();
        }
    }
}

displayHeader('Student Registration');
?>
<link rel="stylesheet" href="register.css">

<div class="register-container fade-in">
  <div class="register-card">
    <h2>📝 Student Registration</h2>
    <p class="small-muted">Create your account to access your dashboard and results.</p>

    <?php if ($success): ?>
      <div class="popup success">✅ Registered successfully! <a href="login.php">Login here</a>.</div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="popup error">
        <?php foreach ($errors as $e) echo '<p>⚠️ ' . htmlspecialchars($e) . '</p>'; ?>
      </div>
    <?php endif; ?>

    <form method="post" class="register-form">
      <div class="form-group">
        <label>Full Name</label>
        <input class="input" name="name" placeholder="Enter your full name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input class="input" name="email" type="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
      </div>

      <div class="form-group">
        <label>Roll Number</label>
        <input class="input" name="roll_no" placeholder="Enter your roll number" value="<?php echo htmlspecialchars($_POST['roll_no'] ?? ''); ?>" required>
      </div>

      <div class="form-group">
        <label>Password</label>
        <input class="input" name="password" type="password" placeholder="Create a password" required>
      </div>

      <button class="button register-btn" type="submit">🚀 Register</button>
    </form>

    <p class="small-muted bottom-text">Already have an account? <a href="login.php">Login here</a></p>
  </div>
</div>

<?php displayFooter(); ?>

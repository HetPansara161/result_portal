<?php
include 'headerfooter.php';
include 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}

$student_id = $_SESSION['user_id'];

// Fetch student details
$stmt = $conn->prepare("SELECT name, email, roll_no FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

$success = "";
$error = "";

// Update profile info
if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if (!empty($name) && !empty($email)) {
        $stmt = $conn->prepare("UPDATE students SET name = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $email, $student_id);
        if ($stmt->execute()) {
            $success = "Profile updated successfully!";
            $student['name'] = $name;
            $student['email'] = $email;
        } else {
            $error = "Failed to update profile.";
        }
        $stmt->close();
    } else {
        $error = "All fields are required.";
    }
}

// Change password
if (isset($_POST['change_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];

    if (!empty($current_pass) && !empty($new_pass)) {
        $stmt = $conn->prepare("SELECT password FROM students WHERE id = ?");
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $stmt->bind_result($hashed_pass);
        $stmt->fetch();
        $stmt->close();

        if (password_verify($current_pass, $hashed_pass)) {
            $new_hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE students SET password = ? WHERE id = ?");
            $update->bind_param("si", $new_hashed, $student_id);
            $update->execute();
            $update->close();
            $success = "Password updated successfully!";
        } else {
            $error = "Current password is incorrect.";
        }
    } else {
        $error = "Both fields are required to change password.";
    }
}

displayHeader("My Profile");
?>
<link rel="stylesheet" href="profile.css">

<div class="profile-container fade-in">
  <h1>👤 My Profile</h1>
  <p class="subtitle">View and update your personal details</p>

  <?php if ($success): ?><div class="popup success"><?php echo $success; ?></div><?php endif; ?>
  <?php if ($error): ?><div class="popup error"><?php echo $error; ?></div><?php endif; ?>

  <div class="profile-card">
    <form method="POST">
      <div class="form-group">
        <label>Full Name</label>
        <input class="input" type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input class="input" type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>
      </div>

      <div class="form-group">
        <label>Roll Number</label>
        <input class="input" type="text" value="<?php echo htmlspecialchars($student['roll_no']); ?>" disabled>
      </div>

      <button class="button update" type="submit" name="update_profile">💾 Update Profile</button>
    </form>
  </div>

  <div class="profile-card password-card">
    <h2>🔐 Change Password</h2>
    <form method="POST">
      <div class="form-group">
        <label>Current Password</label>
        <input class="input" type="password" name="current_password" required>
      </div>

      <div class="form-group">
        <label>New Password</label>
        <input class="input" type="password" name="new_password" required>
      </div>

      <button class="button update" type="submit" name="change_password">🔄 Change Password</button>
    </form>
  </div>
</div>

<?php displayFooter(); ?>

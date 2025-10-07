<?php
include 'headerfooter.php';
include 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$errors = [];
$success = "";

// 🗑️ Delete Student
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM students WHERE id = $id");
    $success = "Student deleted successfully.";
}

// ✏️ Update Student
if (isset($_POST['update_student'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $roll_no = trim($_POST['roll_no']);

    if ($name && $email && $roll_no) {
        $stmt = $conn->prepare("UPDATE students SET name=?, email=?, roll_no=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $roll_no, $id);
        $stmt->execute();
        $stmt->close();
        $success = "Student updated successfully.";
    } else {
        $errors[] = "All fields are required.";
    }
}

// ➕ Add New Student (optional feature)
if (isset($_POST['add_student'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $roll_no = trim($_POST['roll_no']);
    $password = password_hash("password123", PASSWORD_DEFAULT); // default password

    if ($name && $email && $roll_no) {
        $stmt = $conn->prepare("INSERT INTO students (name, email, password, roll_no) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $roll_no);
        $stmt->execute();
        $stmt->close();
        $success = "New student added successfully.";
    } else {
        $errors[] = "All fields are required.";
    }
}

// 📊 Fetch All Students
$students = $conn->query("SELECT * FROM students ORDER BY id ASC");

displayHeader("Manage Students");
?>
<link rel="stylesheet" href="manage_students.css">

<div class="container">
  <div class="card fade-in">
    <h2>Manage Students</h2>

    <?php if ($success): ?>
      <div class="popup success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="popup error"><?php echo implode('<br>', $errors); ?></div>
    <?php endif; ?>

    <!-- <h3>Add New Student</h3>
    <form method="POST" class="form-row" style="margin-bottom: 20px;">
      <input class="input" type="text" name="name" placeholder="Full Name" required>
      <input class="input" type="email" name="email" placeholder="Email" required>
      <input class="input" type="text" name="roll_no" placeholder="Roll Number" required>
      <button class="button" type="submit" name="add_student">Add Student</button>
    </form> -->

    <h3>All Students</h3>
    <table class="results-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Roll No</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $students->fetch_assoc()): ?>
          <tr>
            <form method="POST">
              <td><?php echo $row['id']; ?></td>
              <td><input class="input" type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>"></td>
              <td><input class="input" type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>"></td>
              <td><input class="input" type="text" name="roll_no" value="<?php echo htmlspecialchars($row['roll_no']); ?>"></td>
              <td>
                <div class="action-buttons">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                    <button class="button update" type="submit" name="update_student">
                    ✏️ Update
                    </button>

                    <a class="button delete" href="manage_students.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this student?')">
                    🗑️ Delete
                    </a>

                    <a class="button view" href="view_student_results.php?id=<?php echo $row['id']; ?>">
                    📊 View Results
                    </a>
                </div>
              </td>
            </form>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php displayFooter(); ?>

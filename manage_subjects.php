<?php
include 'headerfooter.php';
include 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$success = "";
$errors = [];

// ➕ Add subject
if (isset($_POST['add_subject'])) {
    $name = trim($_POST['subject_name']);
    if ($name) {
        $stmt = $conn->prepare("INSERT INTO subjects (subject_name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $stmt->close();
        $success = "Subject added successfully!";
    } else {
        $errors[] = "Subject name is required.";
    }
}

// ✏️ Update subject
if (isset($_POST['update_subject'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['subject_name']);
    if ($name) {
        $stmt = $conn->prepare("UPDATE subjects SET subject_name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();
        $stmt->close();
        $success = "Subject updated successfully!";
    } else {
        $errors[] = "Subject name cannot be empty.";
    }
}

// ❌ Delete subject
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM subjects WHERE id = $id");
    $success = "Subject deleted successfully!";
}

// 📚 Get all subjects
$subjects = $conn->query("SELECT * FROM subjects ORDER BY id ASC");

displayHeader("Manage Subjects");
?>
<link rel="stylesheet" href="manage_students.css">

<div class="container">
  <div class="card fade-in">
    <h2>📚 Manage Subjects</h2>

    <?php if ($success): ?><div class="popup success"><?php echo $success; ?></div><?php endif; ?>
    <?php if (!empty($errors)): ?><div class="popup error"><?php echo implode('<br>', $errors); ?></div><?php endif; ?>

    <h3>Add New Subject</h3>
    <form method="POST" class="form-row">
      <input class="input" type="text" name="subject_name" placeholder="Subject Name" required>
      <button class="button add" type="submit" name="add_subject">Add Subject</button>
    </form>

    <h3>All Subjects</h3>
    <table class="results-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Subject Name</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $subjects->fetch_assoc()): ?>
        <tr>
          <form method="POST">
            <td><?php echo $row['id']; ?></td>
            <td><input class="input" type="text" name="subject_name" value="<?php echo htmlspecialchars($row['subject_name']); ?>"></td>
            <td>
              <div class="action-buttons">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <button class="button update" type="submit" name="update_subject">✏️ Update</button>
                <a class="button delete" href="manage_subjects.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this subject?')">🗑️ Delete</a>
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

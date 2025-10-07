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

// ➕ Add exam
if (isset($_POST['add_exam'])) {
    $name = trim($_POST['exam_name']);
    $date = $_POST['exam_date'];
    if ($name && $date) {
        $stmt = $conn->prepare("INSERT INTO exams (exam_name, exam_date) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $date);
        $stmt->execute();
        $stmt->close();
        $success = "Exam added successfully!";
    } else {
        $errors[] = "Exam name and date are required.";
    }
}

// ✏️ Update exam
if (isset($_POST['update_exam'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['exam_name']);
    $date = $_POST['exam_date'];
    if ($name && $date) {
        $stmt = $conn->prepare("UPDATE exams SET exam_name = ?, exam_date = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $date, $id);
        $stmt->execute();
        $stmt->close();
        $success = "Exam updated successfully!";
    } else {
        $errors[] = "Exam name and date cannot be empty.";
    }
}

// ❌ Delete exam
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM exams WHERE id = $id");
    $success = "Exam deleted successfully!";
}

// 🧪 Get all exams
$exams = $conn->query("SELECT * FROM exams ORDER BY exam_date DESC");

displayHeader("Manage Exams");
?>
<link rel="stylesheet" href="manage_students.css">

<div class="container">
  <div class="card fade-in">
    <h2>🧪 Manage Exams</h2>

    <?php if ($success): ?><div class="popup success"><?php echo $success; ?></div><?php endif; ?>
    <?php if (!empty($errors)): ?><div class="popup error"><?php echo implode('<br>', $errors); ?></div><?php endif; ?>

    <h3>Add New Exam</h3>
    <form method="POST" class="form-row">
      <input class="input" type="text" name="exam_name" placeholder="Exam Name" required>
      <input class="input" type="date" name="exam_date" required>
      <button class="button add" type="submit" name="add_exam">Add Exam</button>
    </form>

    <h3>All Exams</h3>
    <table class="results-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Exam Name</th>
          <th>Exam Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $exams->fetch_assoc()): ?>
        <tr>
          <form method="POST">
            <td><?php echo $row['id']; ?></td>
            <td><input class="input" type="text" name="exam_name" value="<?php echo htmlspecialchars($row['exam_name']); ?>"></td>
            <td><input class="input" type="date" name="exam_date" value="<?php echo $row['exam_date']; ?>"></td>
            <td>
              <div class="action-buttons">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <button class="button update" type="submit" name="update_exam">✏️ Update</button>
                <a class="button delete" href="manage_exams.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this exam?')">🗑️ Delete</a>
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

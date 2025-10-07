<?php
include 'headerfooter.php';
include 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$success = false;
$errors = [];

// Fetch exams and subjects for dropdowns
$exams = $conn->query("SELECT id, exam_name FROM exams ORDER BY id DESC");
$subjects = $conn->query("SELECT id, subject_name FROM subjects ORDER BY id ASC");

// Step 1: Handle saving results
if (isset($_POST['save_results'])) {
    $exam_id = $_POST['exam_id'] ?? '';
    $subject_id = $_POST['subject_id'] ?? '';
    $marks = $_POST['marks'] ?? [];

    if (empty($exam_id) || empty($subject_id)) {
        $errors[] = "Please select an exam and subject.";
    } else {
        foreach ($marks as $student_id => $mark) {
            if ($mark !== "") {
                $grade = ($mark >= 90) ? "A" : (($mark >= 75) ? "B" : (($mark >= 50) ? "C" : "F"));

                // Check if result exists
                $check = $conn->prepare("SELECT id FROM results WHERE student_id = ? AND exam_id = ? AND subject_id = ?");
                $check->bind_param("iii", $student_id, $exam_id, $subject_id);
                $check->execute();
                $check->store_result();

                if ($check->num_rows > 0) {
                    $update = $conn->prepare("UPDATE results SET marks = ?, grade = ? WHERE student_id = ? AND exam_id = ? AND subject_id = ?");
                    $update->bind_param("isiii", $mark, $grade, $student_id, $exam_id, $subject_id);
                    $update->execute();
                    $update->close();
                } else {
                    $insert = $conn->prepare("INSERT INTO results (student_id, exam_id, subject_id, marks, grade) VALUES (?, ?, ?, ?, ?)");
                    $insert->bind_param("iiiis", $student_id, $exam_id, $subject_id, $mark, $grade);
                    $insert->execute();
                    $insert->close();
                }
                $check->close();
            }
        }
        $success = true;
    }
}

// Step 2: Handle loading students and existing results
$students = null;
$existing_results = [];

if (isset($_POST['load_students'])) {
    $exam_id = $_POST['exam_id'] ?? '';
    $subject_id = $_POST['subject_id'] ?? '';

    if ($exam_id && $subject_id) {
        $students = $conn->query("SELECT id, name, roll_no FROM students ORDER BY id ASC");

        // Fetch existing marks
        $resultData = $conn->prepare("SELECT student_id, marks FROM results WHERE exam_id = ? AND subject_id = ?");
        $resultData->bind_param("ii", $exam_id, $subject_id);
        $resultData->execute();
        $resultData->bind_result($sid, $marks);
        while ($resultData->fetch()) {
            $existing_results[$sid] = $marks;
        }
        $resultData->close();
    } else {
        $errors[] = "Please select both exam and subject to load students.";
    }
}

displayHeader("Manage Results");
?>
<link rel="stylesheet" href="upload_results.css">

<div class="container">
  <div class="card fade-in">
    <h2>Add / Manage Results</h2>

    <?php if ($success): ?>
      <div class="popup success">Results saved successfully!</div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="popup error"><?php echo implode('<br>', $errors); ?></div>
    <?php endif; ?>

    <!-- Step 1: Exam & Subject Selection -->
    <form method="POST" action="manage_results.php">
      <div class="form-row">
        <label>Select Exam:</label>
        <select class="input" name="exam_id" required>
          <option value="">-- Choose Exam --</option>
          <?php
          mysqli_data_seek($exams, 0);
          while ($exam = $exams->fetch_assoc()):
          ?>
            <option value="<?php echo $exam['id']; ?>" <?php if (!empty($_POST['exam_id']) && $_POST['exam_id'] == $exam['id']) echo 'selected'; ?>>
              <?php echo htmlspecialchars($exam['exam_name']); ?>
            </option>
          <?php endwhile; ?>
        </select>

        <label>Select Subject:</label>
        <select class="input" name="subject_id" required>
          <option value="">-- Choose Subject --</option>
          <?php
          mysqli_data_seek($subjects, 0);
          while ($sub = $subjects->fetch_assoc()):
          ?>
            <option value="<?php echo $sub['id']; ?>" <?php if (!empty($_POST['subject_id']) && $_POST['subject_id'] == $sub['id']) echo 'selected'; ?>>
              <?php echo htmlspecialchars($sub['subject_name']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div style="margin-top:16px;">
        <button class="button" type="submit" name="load_students">Load Students</button>
      </div>
    </form>

    <!-- Step 2: Marks Input Table -->
    <?php if ($students && $students->num_rows > 0): ?>
      <form method="POST" action="manage_results.php" style="margin-top:30px;">
        <input type="hidden" name="exam_id" value="<?php echo $_POST['exam_id']; ?>">
        <input type="hidden" name="subject_id" value="<?php echo $_POST['subject_id']; ?>">

        <table class="results-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Student Name</th>
              <th>Roll No</th>
              <th>Marks</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $students->fetch_assoc()):
              $currentMarks = $existing_results[$row['id']] ?? "";
            ?>
              <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['roll_no']); ?></td>
                <td>
                  <input type="number" name="marks[<?php echo $row['id']; ?>]" min="0" max="100" value="<?php echo $currentMarks; ?>" placeholder="Enter marks">
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>

        <div style="margin-top:16px;">
          <button class="button" type="submit" name="save_results">Save Results</button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</div>

<?php displayFooter(); ?>

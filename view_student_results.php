<?php
include 'headerfooter.php';
include 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$student_id = intval($_GET['id']);
$student = $conn->query("SELECT name, roll_no FROM students WHERE id = $student_id")->fetch_assoc();

$results = $conn->prepare("
    SELECT exams.exam_name, subjects.subject_name, results.marks, results.grade
    FROM results
    JOIN exams ON results.exam_id = exams.id
    JOIN subjects ON results.subject_id = subjects.id
    WHERE results.student_id = ?
    ORDER BY exams.exam_date DESC
");
$results->bind_param("i", $student_id);
$results->execute();
$data = $results->get_result();

displayHeader("Student Results");
?>
<link rel="stylesheet" href="view_result.css">

<div class="container">
  <div class="card fade-in">
    <h2>Results for <?php echo htmlspecialchars($student['name']); ?> (<?php echo htmlspecialchars($student['roll_no']); ?>)</h2>

    <table class="results-table">
      <thead>
        <tr>
          <th>Exam</th>
          <th>Subject</th>
          <th>Marks</th>
          <th>Grade</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($data->num_rows > 0): ?>
          <?php while ($row = $data->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['exam_name']); ?></td>
              <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
              <td><?php echo $row['marks']; ?></td>
              <td><?php echo $row['grade']; ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="4">No results found for this student.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div style="margin-top:16px;">
      <a class="button" href="manage_students.php">Back to Students</a>
    </div>
  </div>
</div>

<?php displayFooter(); ?>

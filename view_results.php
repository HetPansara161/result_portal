<?php
include 'headerfooter.php';
include 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// ✅ Check if student is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}

// ✅ Make sure student_id is set
if (!isset($_SESSION['user_id'])) {
    die("<h2 style='text-align:center; color:red;'>Student session missing. Please log in again.</h2>");
}

$student_id = intval($_SESSION['user_id']);

// ✅ Fetch student details
$studentQuery = $conn->prepare("SELECT name, email, roll_no FROM students WHERE id = ?");
$studentQuery->bind_param("i", $student_id);
$studentQuery->execute();
$studentResult = $studentQuery->get_result();
$student = $studentResult->fetch_assoc();

if (!$student) {
    die("<h2 style='text-align:center; color:red;'>Student not found in the database.</h2>");
}

// ✅ Fetch student results
$resultsQuery = $conn->prepare("
    SELECT exams.exam_name, subjects.subject_name, results.marks, results.grade
    FROM results
    JOIN exams ON results.exam_id = exams.id
    JOIN subjects ON results.subject_id = subjects.id
    WHERE results.student_id = ?
    ORDER BY exams.exam_date DESC, subjects.subject_name ASC
");
$resultsQuery->bind_param("i", $student_id);
$resultsQuery->execute();
$data = $resultsQuery->get_result();

// ✅ Group results by exam and calculate summary
$grouped_results = [];
$total_marks = 0;
$total_subjects = 0;
while ($row = $data->fetch_assoc()) {
    $grouped_results[$row['exam_name']][] = $row;
    $total_marks += $row['marks'];
    $total_subjects++;
}

$average = $total_subjects > 0 ? round($total_marks / $total_subjects, 2) : 0;
$overall_grade = ($average >= 90) ? "A" : (($average >= 75) ? "B" : (($average >= 50) ? "C" : "F"));

displayHeader("My Results");
?>
<link rel="stylesheet" href="view_result.css">

<div class="container">
  <div class="card fade-in">
    <h2 class="page-title">📊 My Result Portal</h2>

    <!-- 🪪 Student Info Card -->
    <div class="student-card">
      <h3><?php echo htmlspecialchars($student['name']); ?></h3>
      <p><strong>Roll No:</strong> <?php echo htmlspecialchars($student['roll_no']); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
    </div>

    <?php if ($total_subjects > 0): ?>
      <!-- 📚 Results grouped by exam -->
      <?php foreach ($grouped_results as $exam_name => $exam_results): ?>
        <div class="exam-card fade-in">
          <h3><?php echo htmlspecialchars($exam_name); ?></h3>
          <table class="results-table">
            <thead>
              <tr>
                <th>Subject</th>
                <th>Marks</th>
                <th>Grade</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($exam_results as $result): ?>
                <tr>
                  <td><?php echo htmlspecialchars($result['subject_name']); ?></td>
                  <td><?php echo $result['marks']; ?></td>
                  <td class="grade <?php echo strtolower($result['grade']); ?>"><?php echo $result['grade']; ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endforeach; ?>

      <!-- 📈 Summary Card -->
      <div class="summary-card fade-in">
        <h3>📈 Overall Performance</h3>
        <p><strong>Total Subjects:</strong> <?php echo $total_subjects; ?></p>
        <p><strong>Average Marks:</strong> <?php echo $average; ?>%</p>
        <p><strong>Overall Grade:</strong> 
          <span class="grade <?php echo strtolower($overall_grade); ?>">
            <?php echo $overall_grade; ?>
          </span>
        </p>
      </div>
    <?php else: ?>
      <p class="no-results">📭 No results found yet. Please check back later.</p>
    <?php endif; ?>
  </div>
</div>

<?php displayFooter(); ?>

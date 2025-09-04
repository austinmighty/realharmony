<?php
session_start();
include(__DIR__ . '/../../includes/db_connection.php');

// rest of your code...

$student_id = $_GET['id'] ?? $_SESSION['student_id'] ?? null;
if (!$student_id) {
    echo "Student not found.";
    exit;
}

// Determine user role
$user_role = $_SESSION['user_role'] ?? 'student';
$is_admin = $user_role === 'admin';
$is_class_teacher = $user_role === 'class_teacher';

$term = $_GET['term'] ?? 'Third Term';
$session = $_GET['session'] ?? date('Y');

// Fetch student info
$studentQuery = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$studentQuery->bind_param("s", $student_id);
$studentQuery->execute();
$student = $studentQuery->get_result()->fetch_assoc();

// Fetch results
$resultStmt = $conn->prepare("SELECT subject, ca1, ca2, exam, total, grade, remark FROM results WHERE student_id = ? AND term = ? AND session = ?");
$resultStmt->bind_param("sss", $student_id, $term, $session);
$resultStmt->execute();
$results = $resultStmt->get_result();

// Fetch summary info if exists
$summaryStmt = $conn->prepare("SELECT * FROM student_summary WHERE student_id = ? AND term = ? AND session = ?");
$summaryStmt->bind_param("sss", $student_id, $term, $session);
$summaryStmt->execute();
$summaryData = $summaryStmt->get_result()->fetch_assoc();

// Handle summary POST (class teacher/admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($is_admin || $is_class_teacher)) {
    $attendance = $_POST['attendance'] ?? '';
    $class_position = $_POST['class_position'] ?? '';
    $teacher_remark = $_POST['teacher_remark'] ?? '';
    $traits = json_encode($_POST['traits'] ?? []);

    if ($summaryData) {
        $update = $conn->prepare("UPDATE student_summary SET attendance=?, class_position=?, teacher_remark=?, traits=? WHERE id=?");
        $update->bind_param("ssssi", $attendance, $class_position, $teacher_remark, $traits, $summaryData['id']);
        $update->execute();
    } else {
        $insert = $conn->prepare("INSERT INTO student_summary (student_id, term, session, attendance, class_position, teacher_remark, traits) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insert->bind_param("sssssss", $student_id, $term, $session, $attendance, $class_position, $teacher_remark, $traits);
        $insert->execute();
    }
    echo "<script>alert('Summary updated successfully'); location.href=window.location.href;</script>";
    exit;
}

$traitList = ['Neatness', 'Punctuality', 'Teamwork', 'Respect', 'Initiative'];
$traitValues = $summaryData ? json_decode($summaryData['traits'], true) : [];

function getRemark($score) {
    if ($score >= 75) return "Excellent";
    if ($score >= 60) return "Very Good";
    if ($score >= 50) return "Good";
    if ($score >= 40) return "Fair";
    return "Poor";
}

$total = 0;
$count = 0;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Student Result Sheet</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
    .card { background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .title { font-size: 22px; font-weight: bold; text-align: center; margin-bottom: 10px; }
    .info, .traits, .result-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    .info td, .traits td, .result-table th, .result-table td { padding: 8px; border: 1px solid #ccc; text-align: center; }
    .result-table th { background: #004080; color: #fff; }
    .btn { padding: 8px 14px; background: #004080; color: #fff; border: none; border-radius: 5px; margin-top: 10px; }
    @media print {.btn { display: none; }}
  </style>
</head>
<body>
<div class="card" id="result-sheet">
  <div class="title">Real Harmony International School - Result Sheet</div>

  <table class="info">
    <tr>
      <td><strong>Name:</strong> <?= htmlspecialchars($student['user_id']) ?></td>
      <td><strong>Class:</strong> <?= htmlspecialchars($student['class']) ?></td>
      <td><strong>Reg No:</strong> <?= 'RHIS/' . date('y') . '/' . $student['id'] ?></td>
    </tr>
    <tr>
      <td><strong>Term:</strong> <?= htmlspecialchars($term) ?></td>
      <td><strong>Session:</strong> <?= htmlspecialchars($session) ?></td>
      <td><strong>Gender:</strong> <?= htmlspecialchars($student['gender']) ?></td>
    </tr>
  </table>

  <h4>Subjects & Scores</h4>
  <table class="result-table">
    <thead>
      <tr><th>Subject</th><th>CA1</th><th>CA2</th><th>Exam</th><th>Total</th><th>Grade</th><th>Remark</th></tr>
    </thead>
    <tbody>
      <?php while ($row = $results->fetch_assoc()):
        $total += $row['total']; $count++;
      ?>
      <tr>
        <td><?= $row['subject'] ?></td>
        <td><?= $row['ca1'] ?></td>
        <td><?= $row['ca2'] ?></td>
        <td><?= $row['exam'] ?></td>
        <td><?= $row['total'] ?></td>
        <td><?= $row['grade'] ?></td>
        <td><?= $row['remark'] ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <h4>Performance Summary</h4>
  <form method="POST">
  <table class="info">
    <tr>
      <td><strong>Total:</strong> <?= $total ?></td>
      <td><strong>Average:</strong> <?= $count ? round($total / $count, 2) : 0 ?></td>
      <td><strong>Class Position:</strong> 
        <?php if ($is_admin || $is_class_teacher): ?>
          <input type="text" name="class_position" value="<?= $summaryData['class_position'] ?? '' ?>">
        <?php else: ?><?= $summaryData['class_position'] ?? '-' ?><?php endif; ?>
      </td>
    </tr>
    <tr>
      <td><strong>Attendance:</strong> 
        <?php if ($is_admin || $is_class_teacher): ?>
          <input type="text" name="attendance" value="<?= $summaryData['attendance'] ?? '' ?>">
        <?php else: ?><?= $summaryData['attendance'] ?? '-' ?><?php endif; ?>
      </td>
      <td colspan="2"><strong>Teacher's Remark:</strong> 
        <?php if ($is_admin || $is_class_teacher): ?>
          <input type="text" name="teacher_remark" style="width:100%" value="<?= $summaryData['teacher_remark'] ?? '' ?>">
        <?php else: ?><?= $summaryData['teacher_remark'] ?? '-' ?><?php endif; ?>
      </td>
    </tr>
  </table>

  <h4>Psychomotor Traits</h4>
  <table class="traits">
    <tr><th>Trait</th><th>Rating (1-5)</th></tr>
    <?php foreach ($traitList as $trait): ?>
      <tr>
        <td><?= $trait ?></td>
        <td>
        <?php if ($is_admin || $is_class_teacher): ?>
          <input type="number" name="traits[<?= $trait ?>]" min="1" max="5" value="<?= $traitValues[$trait] ?? '' ?>">
        <?php else: ?><?= $traitValues[$trait] ?? '-' ?><?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

  <?php if ($is_admin || $is_class_teacher): ?>
    <button class="btn" type="submit">💾 Save Summary</button>
  <?php endif; ?>
  </form>

  <h4>Legend</h4>
  <ul>
    <li><strong>Grades:</strong> A = Excellent (70+), B = Very Good (60-69), C = Good (50-59), D = Pass (40-49), F = Fail (0-39)</li>
    <li><strong>Psychomotor:</strong> 5 = Excellent, 4 = Very Good, 3 = Good, 2 = Fair, 1 = Poor</li>
  </ul>

  <button class="btn" onclick="downloadPDF()">📄 Download PDF</button>
</div>

<script>
function downloadPDF() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();
  doc.html(document.querySelector("#result-sheet"), {
    callback: function (pdf) {
      pdf.save("student-result.pdf");
    },
    x: 10,
    y: 10
  });
}
</script>
</body>
</html>

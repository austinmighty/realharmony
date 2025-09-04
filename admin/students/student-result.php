<?php
session_start();
include(__DIR__ . '/../../includes/db_connection.php');

// rest of your code...

$student_id = $_GET['id'] ?? $_SESSION['student_id'] ?? null;
if (!$student_id) {
    echo "Student not found.";
    exit;
}

$term = $_GET['term'] ?? 'Third Term';
$session = $_GET['session'] ?? date('Y');

// Fetch student info
$studentQuery = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$studentQuery->bind_param("s", $student_id);
$studentQuery->execute();
$student = $studentQuery->get_result()->fetch_assoc();
if (!$student) {
    echo "Invalid student.";
    exit;
}

$reg_year = date('y');
$class_prefix = strtoupper(str_replace(' ', '', $student['class']));
$reg_number = sprintf("%s/%s/%04d", $reg_year, $class_prefix, $student['id']);

// Fetch results
$stmt = $conn->prepare("SELECT subject, score FROM results WHERE student_id = ? AND term = ? AND session = ?");
$stmt->bind_param("sss", $student_id, $term, $session);
$stmt->execute();
$results = $stmt->get_result();

// Fetch class averages
$avgStmt = $conn->prepare("SELECT subject, AVG(score) AS class_avg FROM results WHERE class = ? AND term = ? AND session = ? GROUP BY subject");
$avgStmt->bind_param("sss", $student['class'], $term, $session);
$avgStmt->execute();
$avgResults = $avgStmt->get_result();
$averages = [];
while ($row = $avgResults->fetch_assoc()) {
    $averages[$row['subject']] = round($row['class_avg'], 2);
}

function getRemark($score) {
    if ($score >= 75) return "Excellent";
    if ($score >= 60) return "Very Good";
    if ($score >= 50) return "Good";
    if ($score >= 40) return "Fair";
    return "Poor";
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Student Result | Real Harmony International School</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; color: #333; }
    .header { text-align: center; }
    .header img { width: 80px; }
    .title { font-size: 20px; font-weight: bold; margin-top: 10px; }
    .info, .result-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .info td { padding: 5px; }
    .result-table th, .result-table td {
        border: 1px solid #ccc; padding: 8px; text-align: center;
    }
    .result-table th { background: #004080; color: white; }
    .footer { margin-top: 30px; text-align: center; font-size: 0.95em; }
    .print-btn {
      margin: 15px 0;
      padding: 8px 14px;
      background: #004080;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    @media print {
      .print-btn { display: none; }
      body { color: #000; background: white; }
    }
  </style>
</head>
<body>
  <div class="header">
    <img src="../admin/images/logo.png" alt="School Logo">
    <div class="title">REAL HARMONY INTERNATIONAL SCHOOL</div>
    <p><strong>Academic Result Brochure</strong></p>
  </div>

  <table class="info">
    <tr>
      <td><strong>Name:</strong> <?= htmlspecialchars($student['user_id']) ?></td>
      <td><strong>Class:</strong> <?= htmlspecialchars($student['class']) ?></td>
      <td><strong>Reg No:</strong> <?= $reg_number ?></td>
    </tr>
    <tr>
      <td><strong>Gender:</strong> <?= htmlspecialchars($student['gender']) ?></td>
      <td><strong>Term:</strong> <?= htmlspecialchars($term) ?></td>
      <td><strong>Session:</strong> <?= htmlspecialchars($session) ?></td>
    </tr>
  </table>

  <h3>Subjects & Scores</h3>
  <table class="result-table">
    <thead>
      <tr>
        <th>Subject</th>
        <th>Score</th>
        <th>Class Avg</th>
        <th>Remark</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $total = 0; $count = 0;
      while ($row = $results->fetch_assoc()):
        $subject = $row['subject'];
        $score = $row['score'];
        $avg = $averages[$subject] ?? '-';
        $remark = getRemark($score);
        $total += $score;
        $count++;
      ?>
      <tr>
        <td><?= htmlspecialchars($subject) ?></td>
        <td><?= $score ?></td>
        <td><?= is_numeric($avg) ? $avg : '-' ?></td>
        <td><?= $remark ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
    <tfoot>
      <tr>
        <th>Total</th>
        <th><?= $total ?></th>
        <th colspan="2">Average: <?= $count ? round($total / $count, 2) : '-' ?></th>
      </tr>
    </tfoot>
  </table>

  <div class="footer">
    <p><strong>Overall Remark:</strong> <?= getRemark(round($total / max(1, $count))) ?></p>
    <button class="print-btn" onclick="window.print()">🖨 Print / Save as PDF</button>
  </div>
</body>
</html>

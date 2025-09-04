<?php
session_start();
include(__DIR__ . '/../../includes/db_connection.php');

// rest of your code...

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin-login.php");
    exit();
}

$student_id = $_GET['id'] ?? null;
if (!$student_id) {
    echo "❌ Invalid student ID.";
    exit();
}

// Fetch student details
$stmt = $conn->prepare("SELECT first_name, last_name, class FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$stmt->bind_result($first_name, $last_name, $class);
$stmt->fetch();
$stmt->close();

// Fetch results
$stmt = $conn->prepare("SELECT subject, ca1, ca2, exam, total, percentage, grade, remark, term, session FROM results WHERE student_id = ? ORDER BY term, subject");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$results = [];
while ($row = $result->fetch_assoc()) {
    $results[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Result Breakdown - <?= htmlspecialchars($first_name . ' ' . $last_name) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f7fb;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 960px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h2, h4 {
      text-align: center;
      color: #004080;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      font-size: 14px;
    }
    th, td {
      padding: 10px;
      border: 1px solid #ccc;
      text-align: center;
    }
    th {
      background-color: #004080;
      color: white;
    }
    tr:nth-child(even) {
      background: #f9f9f9;
    }
    @media(max-width: 768px) {
      table, thead, tbody, th, td, tr {
        display: block;
      }
      tr {
        margin-bottom: 1rem;
        border: 1px solid #ccc;
        border-radius: 8px;
        padding: 10px;
      }
      th {
        display: none;
      }
      td {
        display: flex;
        justify-content: space-between;
        padding: 8px;
        border: none;
        border-bottom: 1px solid #eee;
      }
      td::before {
        content: attr(data-label);
        font-weight: bold;
      }
    }
    .back-link {
      display: inline-block;
      margin-top: 15px;
      color: #004080;
      text-decoration: none;
    }
    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
<div class="container">
  <h2>📘 Student Result Breakdown</h2>
  <h4><?= htmlspecialchars($first_name . ' ' . $last_name) ?> — Class: <?= htmlspecialchars($class) ?></h4>

  <?php if (empty($results)): ?>
    <p style="text-align:center; color: red;">No results found for this student.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Term</th>
          <th>Session</th>
          <th>Subject</th>
          <th>CA1</th>
          <th>CA2</th>
          <th>Exam</th>
          <th>Total</th>
          <th>Grade</th>
          <th>Remark</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($results as $r): ?>
          <tr>
            <td data-label="Term"><?= htmlspecialchars($r['term']) ?></td>
            <td data-label="Session"><?= htmlspecialchars($r['session']) ?></td>
            <td data-label="Subject"><?= htmlspecialchars($r['subject']) ?></td>
            <td data-label="CA1"><?= $r['ca1'] ?></td>
            <td data-label="CA2"><?= $r['ca2'] ?></td>
            <td data-label="Exam"><?= $r['exam'] ?></td>
            <td data-label="Total"><?= $r['total'] ?></td>
            <td data-label="Grade"><?= $r['grade'] ?></td>
            <td data-label="Remark"><?= $r['remark'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
<button><a href="students_database.php" class="back-link">← Back to Student Database</a>
</button>
  
</div>
</body>
</html>
<?php $conn->close(); ?>

<?php
session_start();
require_once(__DIR__ . '/../../includes/db_connection.php');
include(__DIR__ . '/../includes/admin-dashboard-header.php');

// Filters
$classFilter = $_GET['class'] ?? '';
$subjectFilter = $_GET['subject'] ?? '';

// Dropdowns
$classes = $conn->query("SELECT DISTINCT class FROM results ORDER BY class")->fetch_all(MYSQLI_ASSOC);
$subjects = $conn->query("SELECT DISTINCT subject FROM results ORDER BY subject")->fetch_all(MYSQLI_ASSOC);

// Query Build
$query = "
SELECT 
r.student_id, r.class, r.subject, r.term, r.session, r.ca1, r.ca2, r.exam, r.total, r.percentage, r.grade, r.remark,
s.id AS sid, s.full_name, s.student_id AS reg_no
FROM results r
JOIN students s ON r.student_id = s.id
";
$conditions = [];
$params = [];
$types = '';

if (!empty($classFilter)) {
  $conditions[] = "r.class = ?";
  $params[] = $classFilter;
  $types .= 's';
}
if (!empty($subjectFilter)) {
  $conditions[] = "r.subject = ?";
  $params[] = $subjectFilter;
  $types .= 's';
}
if ($conditions) {
  $query .= " WHERE " . implode(" AND ", $conditions);
}
$query .= " ORDER BY r.class, r.subject, s.full_name";

$stmt = $conn->prepare($query);
if ($params) {
  $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Grouping: Class → Subject → Student Name + Reg Number
$grouped = [];
$studentIDs = []; // 🆕 store real student ID for view link

while ($row = $result->fetch_assoc()) {
    $class = $row['class'];
    $subject = $row['subject'];

    // Format reg number as RHIS/YY/ID padded to 3 digits
    $yearCode = date('y');
    $formattedReg = "RHIS/$yearCode/" . str_pad($row['sid'], 3, '0', STR_PAD_LEFT);

    $studentKey = $row['full_name'] . " ($formattedReg)";
    $grouped[$class][$subject][$studentKey][] = $row;
    $studentIDs[$studentKey] = $row['sid']; // 🆕 Store sid
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Student Results - Admin View</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f9f9f9; margin: 1rem; color: #333; }
    h2, h3, h4 { color: #004080; }
    .filter-form { margin-bottom: 1rem; display: flex; flex-wrap: wrap; gap: 10px; }
    .filter-form select, .filter-form button {
      padding: 6px 10px; font-size: 14px; border-radius: 4px;
    }
    .filter-form button {
      background: #004080; color: #fff; border: none; cursor: pointer;
    }
    .class-group { margin-bottom: 2rem; }
    .subject-group { margin-top: 1rem; }
    .student-card {
      background: #fff; padding: 1rem; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.08); margin-bottom: 1rem;
    }
    table {
      width: 100%; border-collapse: collapse; font-size: 0.95rem; margin-top: 0.5rem;
    }
    th, td {
      border: 1px solid #ddd; padding: 8px; text-align: center;
    }
    th { background: #e3f0ff; color: #004080; }
    @media screen and (max-width: 768px) {
      table, thead, tbody, th, td, tr { display: block; }
      thead { display: none; }
      tr { margin-bottom: 1rem; }
      td {
        padding-left: 50%; position: relative; border: none; border-bottom: 1px solid #ddd;
      }
      td::before {
        content: attr(data-label); position: absolute; left: 10px; width: 45%; font-weight: bold;
      }
    }
    .view-link {
      float: right;
      font-size: 0.85rem;
      text-decoration: none;
      color: #0066cc;
      background: #eef6ff;
      padding: 4px 8px;
      border-radius: 4px;
    }
  </style>
</head>
<body>

<h2>📊 Student Results (Admin View)</h2>

<!-- Filter Form -->
<form method="GET" class="filter-form">
  <select name="class">
    <option value="">All Classes</option>
    <?php foreach ($classes as $c): ?>
      <option value="<?= $c['class'] ?>" <?= $c['class'] == $classFilter ? 'selected' : '' ?>><?= $c['class'] ?></option>
    <?php endforeach; ?>
  </select>

  <select name="subject">
    <option value="">All Subjects</option>
    <?php foreach ($subjects as $s): ?>
      <option value="<?= $s['subject'] ?>" <?= $s['subject'] == $subjectFilter ? 'selected' : '' ?>><?= $s['subject'] ?></option>
    <?php endforeach; ?>
  </select>

  <button type="submit">🔍 Filter</button>
</form>

<?php if (empty($grouped)): ?>
  <p>No results found.</p>
<?php else: ?>
  <?php foreach ($grouped as $className => $subjects): ?>
    <div class="class-group">
      <h3>📘 Class: <?= htmlspecialchars($className) ?></h3>

      <?php foreach ($subjects as $subjectName => $students): ?>
        <div class="subject-group">
          <h4>📚 Subject: <?= htmlspecialchars($subjectName) ?></h4>

          <?php foreach ($students as $studentName => $records): ?>
            <div class="student-card">
              <strong>👨‍🎓 <?= htmlspecialchars($studentName) ?></strong>

              <!-- ✅ View Full Result Link -->
              <?php if (isset($studentIDs[$studentName])): ?>
                <a class="view-link" href="view-student-result.php?id=<?= $studentIDs[$studentName] ?>" target="_blank">
                  📄 View Full Result
                </a>
              <?php endif; ?>

              <table>
                <thead>
                  <tr>
                    <th>S/N</th>
                    <th>Student</th>
                    <th>Term</th>
                    <th>Session</th>
                    <th>CA1</th>
                    <th>CA2</th>
                    <th>Exam</th>
                    <th>Total</th>
                    <th>Grade</th>
                    <th>Remark</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $sn = 1; foreach ($records as $res): ?>
                    <tr>
                      <td data-label="S/N"><?= $sn++ ?></td>
                      <td data-label="Student"><?= htmlspecialchars($studentName) ?></td>
                      <td data-label="Term"><?= htmlspecialchars($res['term']) ?></td>
                      <td data-label="Session"><?= htmlspecialchars($res['session']) ?></td>
                      <td data-label="CA1"><?= $res['ca1'] ?></td>
                      <td data-label="CA2"><?= $res['ca2'] ?></td>
                      <td data-label="Exam"><?= $res['exam'] ?></td>
                      <td data-label="Total"><?= $res['total'] ?></td>
                      <td data-label="Grade"><?= $res['grade'] ?></td>
                      <td data-label="Remark"><?= $res['remark'] ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endforeach; ?>

        </div>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

</body>
</html>

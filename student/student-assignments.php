<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['student_id']) || !isset($_SESSION['student_class'])) {
    header("Location: student-login.php");
    exit();
}

$class = $_SESSION['student_class'];
$selectedSubject = $_GET['subject'] ?? '';
$subjectCondition = '';
$params = [$class];
$sqlTypes = 's';

if (!empty($selectedSubject)) {
    $subjectCondition = ' AND a.subject = ?';
    $params[] = $selectedSubject;
    $sqlTypes .= 's';
}

// Get assignments for the class and optionally filter by subject
$stmt = $conn->prepare("SELECT a.title, a.subject, a.description, a.file_path, a.deadline, a.created_at, t.teacherName
    FROM assignments a
    JOIN teachers t ON a.teacher_id = t.id
    WHERE a.class = ? $subjectCondition
    ORDER BY a.created_at DESC");
$stmt->bind_param($sqlTypes, ...$params);
$stmt->execute();
$assignments = $stmt->get_result();

// Get subjects for dropdown
$sub = $conn->prepare("SELECT DISTINCT subject FROM assignments WHERE class = ?");
$sub->bind_param("s", $class);
$sub->execute();
$subjects = $sub->get_result();
?>

<?php include 'student-header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Assignments</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: #f2f5f8;
    }

    main {
      max-width: 860px;
      margin: 20px auto;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    h2 {
      color: #004080;
      text-align: center;
      margin-bottom: 25px;
    }

    select {
      padding: 10px;
      font-size: 16px;
      border-radius: 4px;
      border: 1px solid #ccc;
      margin-bottom: 20px;
      width: 100%;
      max-width: 300px;
    }

    .assignment {
      background: #f9fafb;
      padding: 15px;
      margin-bottom: 15px;
      border-radius: 6px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .assignment h3 {
      color: #003366;
      margin: 0 0 6px;
    }

    .assignment p {
      margin: 3px 0;
      color: #555;
      font-size: 14px;
    }

    .download-btn {
      display: inline-block;
      margin-top: 10px;
      background: #004080;
      color: white;
      padding: 8px 14px;
      text-decoration: none;
      font-size: 14px;
      border-radius: 4px;
    }

    .download-btn:hover {
      background: #003060;
    }

    .no-assignments {
      text-align: center;
      color: #777;
      font-style: italic;
    }

    @media (max-width: 600px) {
      main {
        padding: 15px;
      }

      .assignment {
        padding: 12px;
      }

      select {
        width: 100%;
      }
    }
  </style>
</head>
<body>

<main>
  <h2>📘 Assignments - <?= htmlspecialchars($class) ?></h2>

  <!-- Subject Filter -->
  <form method="GET" style="text-align: center;">
    <select name="subject" onchange="this.form.submit()">
      <option value="">🔍 Filter by Subject</option>
      <?php while ($row = $subjects->fetch_assoc()): ?>
        <option value="<?= htmlspecialchars($row['subject']) ?>" <?= $selectedSubject === $row['subject'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($row['subject']) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </form>

  <!-- Assignment List -->
  <?php if ($assignments->num_rows > 0): ?>
    <?php while ($a = $assignments->fetch_assoc()): ?>
      <div class="assignment">
        <h3><?= htmlspecialchars($a['title']) ?> <small>(<?= htmlspecialchars($a['subject']) ?>)</small></h3>
        <p><strong>Teacher:</strong> <?= htmlspecialchars($a['teacherName']) ?></p>
        <p><strong>Deadline:</strong> <?= htmlspecialchars($a['deadline'] ?? '-') ?></p>
        <p><?= nl2br(htmlspecialchars($a['description'])) ?></p>
        <?php if (!empty($a['file_path'])): ?>
          <a href="../uploads/assignments/<?= htmlspecialchars($a['file_path']) ?>" download class="download-btn">⬇️ Download</a>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="no-assignments">No assignments found for this subject.</p>
  <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
</body>
</html>

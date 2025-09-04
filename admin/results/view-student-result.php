<?php 
session_start();
require_once __DIR__ . '/../../includes/db_connection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p style='color:red;'>Invalid student ID.</p>";
    exit;
}

$student_id = intval($_GET['id']);

// Fetch student info
$stmt = $conn->prepare("SELECT id, full_name, class, student_id, dob, gender, photo FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    echo "<p style='color:red;'>Student not found.</p>";
    exit;
}

// Fetch results
$stmt = $conn->prepare("SELECT subject, term, session, ca1, ca2, exam, total, percentage, grade, remark FROM results WHERE student_id = ? ORDER BY session, term, subject");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Totals
$totalMarks = 0;
$subjectCount = 0;
$session = $term = '';
foreach ($results as $res) {
    $totalMarks += $res['total'];
    $subjectCount++;
    $session = $res['session'];
    $term = $res['term'];
}

$average = $subjectCount ? round($totalMarks / $subjectCount, 2) : 0;
$formattedReg = "RHIS/" . date('y') . "/" . str_pad($student['id'], 3, '0', STR_PAD_LEFT);

// Principal name (easily editable here)
$principalName = "Mrs. Uluoma Eze";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Report Card - <?= htmlspecialchars($student['full_name']) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 20px;
      background: #f4f6f8;
      color: #333;
    }
    #report-card {
      max-width: 900px;
      margin: auto;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #004080;
      padding-bottom: 10px;
      flex-wrap: wrap;
    }
    .logo img {
      height: 70px;
    }
    .center {
      text-align: center;
      flex-grow: 1;
    }
    .center h1 {
      margin: 0;
      font-size: 22px;
      color: #004080;
    }
    .center p {
      margin: 2px 0;
      font-size: 14px;
      font-style: italic;
    }
    .photo img {
      height: 70px;
      width: 70px;
      object-fit: cover;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    .student-name {
      text-align: center;
      font-size: 20px;
      font-weight: 600;
      color: #004080;
      margin-top: 20px;
    }
    .session-info {
      text-align: center;
      font-size: 16px;
      color: #222;
      margin-bottom: 15px;
    }
    .info {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      background: #f0f5fc;
      border-radius: 8px;
      padding: 12px;
      margin-bottom: 20px;
      font-size: 15px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
      font-size: 14px;
    }
    th, td {
      padding: 10px;
      border: 1px solid #e0e0e0;
      text-align: center;
    }
    th {
      background-color: #004080;
      color: #fff;
    }
    .summary {
      background: #fff;
      padding: 15px;
      border-radius: 8px;
      font-size: 15px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .signature {
      margin-top: 40px;
      text-align: center;
    }
    .signature img {
      height: 60px;
    }
    .signature-line {
      border-top: 1px solid #000;
      width: 200px;
      margin: 10px auto;
    }
    .print-btn {
      text-align: center;
      margin: 30px 0;
    }
    .print-btn button {
      background: #004080;
      color: white;
      border: none;
      padding: 10px 20px;
      font-size: 15px;
      border-radius: 5px;
      cursor: pointer;
    }
    @media (max-width: 600px) {
      .header { flex-direction: column; text-align: center; }
      .logo, .photo { margin: 10px 0; }
    }
  </style>
</head>
<body>

<div id="report-card">
  <div class="header">
    <div class="logo">
      <img src="../../images/school-logo.png" alt="School Logo">
    </div>
    <div class="center">
      <h1>REAL HARMONY INTERNATIONAL SCHOOL</h1>
      <p>Motto: Knowledge for Excellence</p>
      <p>📄 Student Report Card</p>
    </div>
    <div class="photo">
      <img src="../../uploads/students/<?= htmlspecialchars($student['photo'] ?? 'default.png') ?>" alt="Student Photo">
    </div>
  </div>

  <div class="student-name"><?= htmlspecialchars($student['full_name']) ?></div>
  <div class="session-info">Academic Session: <?= htmlspecialchars($session) ?> | Term: <?= htmlspecialchars($term) ?></div>

  <div class="info">
    <div><strong>Reg Number:</strong> <?= $formattedReg ?></div>
    <div><strong>Class:</strong> <?= htmlspecialchars($student['class']) ?></div>
    <div><strong>DOB:</strong> <?= htmlspecialchars($student['dob']) ?></div>
    <div><strong>Gender:</strong> <?= htmlspecialchars($student['gender']) ?></div>
  </div>

  <?php if (empty($results)): ?>
    <p style="color: red;">No results found for this student.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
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
            <td><?= htmlspecialchars($r['subject']) ?></td>
            <td><?= $r['ca1'] ?></td>
            <td><?= $r['ca2'] ?></td>
            <td><?= $r['exam'] ?></td>
            <td><?= $r['total'] ?></td>
            <td><?= $r['grade'] ?></td>
            <td><?= $r['remark'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="summary">
      <p><strong>Total Marks Obtained:</strong> <?= $totalMarks ?></p>
      <p><strong>Average Percentage:</strong> <?= $average ?>%</p>
      <p><strong>Final Remark:</strong>
        <?php
        if ($average >= 75) echo "Excellent";
        elseif ($average >= 60) echo "Very Good";
        elseif ($average >= 50) echo "Good";
        elseif ($average >= 40) echo "Fair";
        else echo "Needs Improvement";
        ?>
      </p>
    </div>

    <div class="signature">
      <img src="../../images/principal-signature.png" alt="Principal Signature"><br>
      <div class="signature-line"></div>
      <p><?= $principalName ?><br><em>Principal</em></p>
    </div>
  <?php endif; ?>
</div>

<div class="print-btn">
  <button onclick="downloadPDF()">⬇️ Download as PDF</button>
</div>

<script>
  async function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('p', 'pt', 'a4');
    await html2canvas(document.querySelector("#report-card")).then(canvas => {
      const imgData = canvas.toDataURL("image/png");
      const imgProps = doc.getImageProperties(imgData);
      const pdfWidth = doc.internal.pageSize.getWidth();
      const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
      doc.addImage(imgData, "PNG", 0, 0, pdfWidth, pdfHeight);
      doc.save("<?= $student['full_name'] ?>_report_card.pdf");
    });
  }
</script>

</body>
</html>

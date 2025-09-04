<?php
session_start();
require_once(__DIR__ . '/../../includes/db_connection.php');
require_once(__DIR__ . '/../utils/functions.php');
require_once(__DIR__ . '/../../vendor/dompdf/vendor/autoload.php');

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    $_SESSION['error'] = "Invalid CSRF token.";
    header("Location: teacher-registration.php");
    exit();
  }

  $name = formatName($_POST['teacherName']);
  $email = filter_var(trim($_POST['teacherEmail']), FILTER_VALIDATE_EMAIL);
  $gender = $_POST['gender'];
  $qualification = trim($_POST['teacherQualification']);
  $phone = trim($_POST['teacherPhone']);
  $address = trim($_POST['teacherAddress']);
  $classes = isset($_POST['teacherClass']) ? implode(", ", $_POST['teacherClass']) : '';
  $subjects = isset($_POST['teacherSubjects']) ? implode(", ", $_POST['teacherSubjects']) : '';
  $role = $_POST['userRole'];
  $plainPassword = trim($_POST['teacherPassword']);
  $hashedPassword = password_hash($plainPassword, PASSWORD_BCRYPT);
  $created_at = date('Y-m-d H:i:s');
  $employee_id = 'EMP' . date('ymd') . strtoupper(substr(uniqid(), -4));

  $photoName = null;
  if (isset($_FILES['teacherPhoto']) && $_FILES['teacherPhoto']['error'] === 0) {
    $ext = strtolower(pathinfo($_FILES['teacherPhoto']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
      $photoName = "teacher_" . time() . "_" . uniqid() . ".jpg";
      $uploadDir = realpath(__DIR__ . '/../../uploads/teachers');
      if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
      $targetPath = $uploadDir . "/" . $photoName;
      $tempPath = $_FILES['teacherPhoto']['tmp_name'];
      if (!resizeAndCompress($tempPath, $targetPath)) {
        $_SESSION['error'] = "Failed to compress photo.";
        header("Location: teacher-registration.php");
        exit();
      }
    } else {
      $_SESSION['error'] = "Invalid image format.";
      header("Location: teacher-registration.php");
      exit();
    }
  }

  // ✅ Check if email already exists
  $check = $conn->prepare("SELECT id FROM teachers WHERE teacherEmail = ?");
  $check->bind_param("s", $email);
  $check->execute();
  $check->store_result();

  if ($check->num_rows > 0) {
    $_SESSION['error'] = "❌ A teacher with this email already exists.";
    $check->close();
    header("Location: teacher-registration.php");
    exit();
  }
  $check->close();

  // ✅ Prepare Insert Statement
  $stmt = $conn->prepare("INSERT INTO teachers (teacherName, teacherEmail, gender, qualification, teacherClass, subjects, userRole, password, photo, phone, address, created_at, employee_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

  if (!$stmt) {
    $_SESSION['error'] = "Failed to prepare statement: " . $conn->error;
    header("Location: teacher-registration.php");
    exit();
  }

  $stmt->bind_param("sssssssssssss", $name, $email, $gender, $qualification, $classes, $subjects, $role, $hashedPassword, $photoName, $phone, $address, $created_at, $employee_id);

  if ($stmt->execute()) {
    $teacherData = [
      'teacherName' => $name,
      'teacherEmail' => $email,
      'gender' => $gender,
      'qualification' => $qualification,
      'teacherClass' => $classes,
      'subjects' => $subjects,
      'userRole' => $role,
      'photo' => __DIR__ . '/../../uploads/teachers/' . $photoName,
      'phone' => $phone,
      'address' => $address,
      'created_at' => $created_at,
      'login_password' => $plainPassword,
      'employee_id' => $employee_id
    ];

    $pdfPath = __DIR__ . '/../../pdfs/' . $employee_id . '_registration.pdf';
    generateTeacherPDF($teacherData, $pdfPath);

    $_SESSION['success'] = "Teacher Registered Successfully!";
    $_SESSION['teacher_preview'] = $teacherData;
    $_SESSION['teacher_pdf'] = $employee_id . '_registration.pdf';

    header("Location: teacher-registration.php");
    exit();
  } else {
    $_SESSION['error'] = "Database Error: " . $stmt->error;
    header("Location: teacher-registration.php");
    exit();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register New Teacher</title>
  <link rel="stylesheet" href="../admin-style.css">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f0f4f7; }
    .container { max-width: 800px; margin: 40px auto; background: #fff; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #004080; }
    label { display: block; margin-top: 15px; font-weight: bold; }
    input, select { width: 100%; padding: 10px; margin-top: 5px; box-sizing: border-box; }
    .btn { margin-top: 25px; padding: 12px 18px; background-color: #004080; color: white; border: none; cursor: pointer; width: 100%; font-size: 16px; }
    .btn:hover { background-color: #002d59; }
    .error, .success { margin-top: 15px; padding: 10px; color: white; font-weight: bold; }
    .error { background: #d9534f; }
    .success { background: #5cb85c; }
    .preview { background: #f9f9f9; margin-top: 30px; padding: 20px; border: 1px solid #ccc; }
    .preview img { max-width: 150px; border-radius: 5px; }
  </style>
</head>
<body>

<?php include '../includes/admin-dashboard-header.php'; ?>

<div class="container">
  <h2>Register New Teacher</h2>

  <?php if (isset($_SESSION['error'])): ?>
    <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
  <?php endif; ?>

  <?php if (isset($_SESSION['success'])): ?>
    <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
  <?php endif; ?>

  <?php if (isset($_SESSION['teacher_preview'])):
  $t = $_SESSION['teacher_preview']; ?>
  <div class="preview">
    <h3>🎓 Registration Preview</h3>
    <p><strong>Name:</strong> <?= htmlspecialchars($t['teacherName']) ?></p>
    <p><strong>Employee ID:</strong> <?= $t['employee_id'] ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($t['teacherEmail']) ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($t['phone']) ?></p>
    <p><strong>Address:</strong> <?= htmlspecialchars($t['address']) ?></p>
    <p><strong>Gender:</strong> <?= $t['gender'] ?></p>
    <p><strong>Qualification:</strong> <?= $t['qualification'] ?></p>
    <p><strong>Subjects:</strong> <?= $t['subjects'] ?></p>
    <p><strong>Classes:</strong> <?= $t['teacherClass'] ?></p>
    <p><strong>Role:</strong> <?= $t['userRole'] ?></p>
    <p><strong>Date Registered:</strong> <?= $t['created_at'] ?></p>
    <p><strong>Password:</strong> <?= $t['login_password'] ?></p>
    <?php if (!empty($t['photo'])): ?>
      <p><img src="../../uploads/teachers/<?= basename($t['photo']) ?>" alt="Passport"></p>
    <?php endif; ?>

    <?php if (isset($_SESSION['teacher_pdf'])): ?>
      <p><a href="../../pdfs/<?= $_SESSION['teacher_pdf'] ?>" class="btn" target="_blank">📄 Download Confirmation PDF</a></p>
      <?php unset($_SESSION['teacher_pdf']); ?>
    <?php endif; ?>
  </div>
  <?php unset($_SESSION['teacher_preview']); ?>
<?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

    <label>Full Name:</label>
    <input type="text" name="teacherName" required>

    <label>Email:</label>
    <input type="email" name="teacherEmail" required>

    <label>Phone Number:</label>
    <input type="text" name="teacherPhone" required>

    <label>Address:</label>
    <input type="text" name="teacherAddress" required>

    <label>Gender:</label>
    <select name="gender" required>
      <option value="">-- Select Gender --</option>
      <option value="Male">Male</option>
      <option value="Female">Female</option>
    </select>

    <label>Qualification:</label>
    <input type="text" name="teacherQualification" required>

    <label>Subjects (Ctrl+click to select multiple):</label>
    <select name="teacherSubjects[]" multiple required>
      <option value="Mathematics">Mathematics</option>
      <option value="English">English</option>
      <option value="Biology">Biology</option>
      <option value="Physics">Physics</option>
      <option value="Chemistry">Chemistry</option>
      <option value="Computer Science">Computer Science</option>
    </select>

    <label>Classes (Ctrl+click to select multiple):</label>
    <select name="teacherClass[]" multiple required>
      <option value="JSS1">JSS1</option>
      <option value="JSS2">JSS2</option>
      <option value="SS1">SS1</option>
      <option value="SS2">SS2</option>
      <option value="SS3">SS3</option>
    </select>

    <label>Role:</label>
    <select name="userRole" required>
      <option value="Teacher">Teacher</option>
      <option value="HOD">Head of Department</option>
      <option value="Admin">Admin</option>
    </select>

    <label>Password:</label>
    <input type="text" name="teacherPassword" required>

    <label>Passport Photo:</label>
    <input type="file" name="teacherPhoto" accept="image/*" required>

    <button class="btn" type="submit">Register Teacher</button>
  </form>
</div>

<?php include '../includes/admin-dashboard-footer.php'; ?>
</body>
</html>
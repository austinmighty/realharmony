<?php
session_start();
require_once __DIR__ . '/../../includes/db_connection.php';
require_once __DIR__ . '/../utils/functions.php';

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$success = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "Invalid CSRF token.";
    } else {
        // Sanitize and assign input
        $full_name     = trim($_POST['full_name']);
        $name_parts    = explode(' ', $full_name, 2);
        $first_name    = $name_parts[0];
        $last_name     = $name_parts[1] ?? '';
        $class         = trim($_POST['class']);
        $dob           = $_POST['dob'];
        $gender        = $_POST['gender'];
        $parent_email  = trim($_POST['parent_email']);
        $phone         = trim($_POST['phone']);
        $address       = trim($_POST['address']);
        $created_at    = date('Y-m-d H:i:s');

        // Generate credentials
        $username        = strtolower(str_replace(' ', '', $first_name)) . rand(100, 999);
        $plain_password  = generateRandomPassword(8);
        $hashed_password = password_hash($plain_password, PASSWORD_BCRYPT);

        // Check for duplicate parent email
        $check = $conn->prepare("SELECT id FROM students WHERE parent_email = ?");
        $check->bind_param("s", $parent_email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "A student with this parent email already exists.";
        } else {
            $insertUser = $conn->prepare("INSERT INTO users (username, password, role, created_at) VALUES (?, ?, 'student', ?)");
            $insertUser->bind_param("sss", $username, $hashed_password, $created_at);

            if ($insertUser->execute()) {
                $user_id = $insertUser->insert_id;

                // Handle photo upload
                $photoName = null;
                if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
                    $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                        $photoName = "student_" . time() . "_" . uniqid() . ".jpg";
                        $tempPath = $_FILES['photo']['tmp_name'];
                        $targetPath = __DIR__ . "/../../uploads/students/" . $photoName;
                
                        $quality = 60; // integer only
                        $maxWidth = 800;
                
                        if (!resizeAndCompress($tempPath, $targetPath, $maxWidth, $quality)) {
                            $error = "Failed to process photo.";
                        }
                    } else {
                        $error = "Invalid image format. Only JPG and PNG allowed.";
                    }
                }
                
                if (!$error) {
                  $stmt = $conn->prepare("INSERT INTO students (user_id, first_name, last_name, full_name, class, dob, gender, parent_email, photo, phone, address, created_at, username, login_password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                  $stmt->bind_param("isssssssssssss", $user_id, $first_name, $last_name, $full_name, $class, $dob, $gender, $parent_email, $photoName, $phone, $address, $created_at, $username, $plain_password);
                  
                    if ($stmt->execute()) {
                        $student_id = $stmt->insert_id;
                        $reg_number = generateCustomRegNumber($student_id);

                        $success = [
                            'full_name'      => $full_name,
                            'class'          => $class,
                            'dob'            => $dob,
                            'gender'         => $gender,
                            'parent_email'   => $parent_email,
                            'phone'          => $phone,
                            'address'        => $address,
                            'photo'          => $photoName,
                            'reg_number'     => $reg_number,
                            'created_at'     => $created_at,
                            'username'       => $username,
                            'login_password' => $plain_password
                        ];
                    } else {
                        $error = "Failed to save student record: " . $stmt->error;
                    }
                }
            } else {
                $error = "Failed to create user account.";
            }
        }
        $check->close();
    }
}

function generateCustomRegNumber($id)
{
    $year = date('y');
    $serial = str_pad($id, 3, '0', STR_PAD_LEFT);
    return "RHIS/$year/$serial";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register Student</title>
  <link rel="stylesheet" href="../admin-style.css">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f0f0f0; margin: 0; }
    .container { max-width: 720px; margin: 40px auto; background: white; padding: 30px; border-radius: 6px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
    h2 { text-align: center; color: #004080; }
    label { font-weight: bold; margin-top: 15px; display: block; }
    input, select { width: 100%; padding: 10px; margin-top: 5px; box-sizing: border-box; }
    .btn { margin-top: 25px; padding: 12px; background: #004080; color: white; border: none; cursor: pointer; width: 100%; }
    .btn:hover { background: #003366; }
    .message { padding: 15px; margin-top: 15px; border-radius: 4px; }
    .error { background: #f44336; color: white; }
    .success { background: #4CAF50; color: white; }
    .preview img { max-width: 100px; border-radius: 5px; }
    .download-link { margin-top: 20px; text-align: center; }
  </style>
</head>
<body>
<?php include '../includes/admin-dashboard-header.php'; ?>

<div class="container">
  <h2>Register New Student</h2>

  <?php if ($error): ?>
    <div class="message error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="message success">✅ Registration Successful!</div>
    <div class="preview">
      <?php if ($success['photo']): ?>
        <img src="../../uploads/students/<?= htmlspecialchars($success['photo']) ?>" alt="Student Photo">
      <?php endif; ?>
      <p><strong>Full Name:</strong> <?= htmlspecialchars($success['full_name']) ?></p>
      <p><strong>Reg Number:</strong> <?= htmlspecialchars($success['reg_number']) ?></p>
      <p><strong>Username:</strong> <?= htmlspecialchars($success['username']) ?></p>
      <p><strong>Password:</strong> <?= htmlspecialchars($success['login_password']) ?></p>
      <p><strong>Class:</strong> <?= htmlspecialchars($success['class']) ?></p>
      <p><strong>DOB:</strong> <?= htmlspecialchars($success['dob']) ?></p>
      <p><strong>Gender:</strong> <?= htmlspecialchars($success['gender']) ?></p>
      <p><strong>Phone:</strong> <?= htmlspecialchars($success['phone']) ?></p>
      <p><strong>Address:</strong> <?= htmlspecialchars($success['address']) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($success['parent_email']) ?></p>

      <div class="download-link">
        <?php
        $url = "student-registration-confirm.php?name=" . urlencode($success['full_name']) .
               "&class=" . urlencode($success['class']) .
               "&reg=" . urlencode($success['reg_number']) .
               "&username=" . urlencode($success['username']) .
               "&password=" . urlencode($success['login_password']) .
               "&photo=" . urlencode($success['photo']);
        ?>
        <a href="<?= $url ?>" target="_blank" class="btn">📄 Download Confirmation PDF</a>
      </div>
    </div>
  <?php else: ?>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
      <label>Full Name</label>
      <input type="text" name="full_name" required>

      <label>Class</label>
      <select name="class" required>
        <option value="">-- Select --</option>
        <?php foreach (["KG1","KG2","NUR1","NUR2","PRY1","PRY2","PRY3","PRY4","PRY5","JSS1","JSS2","JSS3","SS1","SS2","SS3"] as $cls): ?>
          <option value="<?= $cls ?>"><?= $cls ?></option>
        <?php endforeach; ?>
      </select>

      <label>Date of Birth</label>
      <input type="date" name="dob" required>

      <label>Gender</label>
      <select name="gender" required>
        <option value="">-- Select --</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>

      <label>Parent Email</label>
      <input type="email" name="parent_email" required>

      <label>Phone Number</label>
      <input type="text" name="phone" required>

      <label>Address</label>
      <input type="text" name="address" required>

      <label>Passport Photo</label>
      <input type="file" name="photo" accept="image/*" required>

      <button class="btn" type="submit">Register Student</button>
    </form>
  <?php endif; ?>
</div>

<?php include '../includes/admin-dashboard-footer.php'; ?>
</body>
</html>

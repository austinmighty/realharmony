<?php
session_start();
require_once '../includes/db_connection.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

$adminId = $_SESSION['admin_id'];
$success = $error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$current || !$new || !$confirm) {
        $error = "All fields are required.";
    } elseif ($new !== $confirm) {
        $error = "New passwords do not match.";
    } else {
        $stmt = $conn->prepare("SELECT password FROM admins WHERE id = ?");
        $stmt->bind_param("i", $adminId);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if (!$admin || !password_verify($current, $admin['password'])) {
            $error = "Current password is incorrect.";
        } else {
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
            $update->bind_param("si", $newHash, $adminId);
            $update->execute();

            $success = "Password updated successfully.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Change Password - Admin</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f8f8f8; padding: 40px; }
    .container { max-width: 500px; margin: auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #B8033D; margin-bottom: 20px; }
    label { display: block; margin-top: 10px; }
    input { width: 100%; padding: 10px; margin-top: 5px; border-radius: 5px; border: 1px solid #ccc; }
    button { background: #B8033D; color: #fff; padding: 10px 20px; border: none; margin-top: 20px; width: 100%; border-radius: 5px; cursor: pointer; }
    .msg { margin-top: 15px; text-align: center; font-weight: bold; }
    .error { color: #b30000; background: #ffe6e6; padding: 10px; border-radius: 6px; }
    .success { color: #0c730c; background: #e6ffe6; padding: 10px; border-radius: 6px; }
  </style>
</head>
<body>
  <div class="container">
    <h2>🔒 Change Admin Password</h2>
    
    <?php if ($error): ?>
      <div class="msg error"><?= $error ?></div>
    <?php elseif ($success): ?>
      <div class="msg success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
      <label>Current Password</label>
      <input type="password" name="current_password" required>

      <label>New Password</label>
      <input type="password" name="new_password" required>

      <label>Confirm New Password</label>
      <input type="password" name="confirm_password" required>

      <button type="submit">Update Password</button>
    </form>
  </div>
</body>
</html>

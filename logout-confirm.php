<?php
session_start();
$isLoggedIn = isset($_SESSION['admin_id']) || isset($_SESSION['teacher_id']) || isset($_SESSION['student_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Confirm Logout</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f9f9f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
    }
    h2 { color: #b91c1c; }
    .btn {
      padding: 10px 20px;
      margin: 10px;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
    }
    .yes { background: #b91c1c; color: white; }
    .no { background: #d1d5db; color: #111827; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Are you sure you want to logout?</h2>
    <?php if ($isLoggedIn): ?>
      <a href="logout.php" class="btn yes">Yes, Logout</a>
    <?php else: ?>
      <p>You are not logged in.</p>
      <a href="login.php" class="btn no">Go to Login</a>
    <?php endif; ?>
    <a href="javascript:history.back()" class="btn no">Cancel</a>
  </div>
</body>
</html>

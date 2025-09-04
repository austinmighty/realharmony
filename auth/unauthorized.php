<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Unauthorized Access</title>
  <style>
    body {
      background: #ffe6e6;
      color: #990000;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100vh;
      text-align: center;
    }
    h1 {
      font-size: 2rem;
    }
    a {
      color: #B8033D;
      text-decoration: underline;
      margin-top: 20px;
      display: inline-block;
    }
  </style>
</head>
<body>
  <h1>🚫 Unauthorized Access</h1>
  <p>You are not allowed to view this page.</p>
  <a href="/realharmony/auth/logout.php">Return to Login</a>
</body>
</html>

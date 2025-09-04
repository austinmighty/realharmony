<?php
session_start();
require_once __DIR__ . '/includes/db_connection.php';

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle Login
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['login_error'] = "Invalid CSRF token.";
        header("Location: login.php");
        exit();
    }

    $role = $_POST['role'] ?? '';
    $identity = trim($_POST['identity'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$role || !$identity || !$password) {
        $_SESSION['login_error'] = "All fields are required.";
        header("Location: login.php");
        exit();
    }

    switch ($role) {
        case 'admin':
            $stmt = $conn->prepare("SELECT id, email, full_name, password FROM admins WHERE email = ?");
            $stmt->bind_param("s", $identity);
            break;

        case 'teacher':
            $stmt = $conn->prepare("SELECT id, teacherName, teacherEmail, password FROM teachers WHERE teacherEmail = ?");
            $stmt->bind_param("s", $identity);
            break;

        case 'student':
            $stmt = $conn->prepare("
                SELECT u.id, u.username, u.password, s.class, s.student_id 
                FROM users u 
                JOIN students s ON s.user_id = u.id 
                WHERE u.username = ? AND u.role = 'student'
            ");
            $stmt->bind_param("s", $identity);
            break;

        default:
            $_SESSION['login_error'] = "Invalid role selected.";
            header("Location: login.php");
            exit();
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            switch ($role) {
                case 'admin':
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_name'] = $user['full_name'];
                    header("Location: admin/admin-dashboard.php");
                    break;

                case 'teacher':
                    $_SESSION['teacher_id'] = $user['id'];
                    $_SESSION['teacher_name'] = $user['teacherName'];
                    header("Location: teacher/teacher-dashboard.php");
                    break;

                case 'student':
                    $_SESSION['student_id'] = $user['id'];
                    $_SESSION['student_username'] = $user['username'];
                    $_SESSION['student_class'] = $user['class'];
                    $_SESSION['student_name'] = $user['student_id'];
                    header("Location: student/student-dashboard.php");
                    break;
            }
            exit();
        } else {
            $_SESSION['login_error'] = "Incorrect password.";
        }
    } else {
        $_SESSION['login_error'] = ucfirst($role) . " not found.";
    }

    $stmt->close();
    $conn->close();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login | Real Harmony Int'l School</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="style/main.css" />

  <style>
    :root {
      --primary: #B8033D;
      --accent: #D29B01;
      --bg: #fff;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, var(--primary), var(--accent));
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .login-container {
      background: var(--bg);
      padding: 30px;
      border-radius: 12px;
      max-width: 420px;
      width: 100%;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
    }

    h2 {
      text-align: center;
      color: var(--primary);
      margin-bottom: 20px;
      font-size: 1.8rem;
    }

    form {
      display: flex;
      flex-direction: column;
    }

    label {
      margin-bottom: 6px;
      font-weight: 500;
      color: #333;
    }

    input, select {
      padding: 10px;
      margin-bottom: 14px;
      border: 1px solid #ccc;
      border-radius: 6px;
      background: #f9f9f9;
    }

    .remember {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .remember input { margin-right: 6px; }

    button {
      background-color: var(--primary);
      color: white;
      padding: 10px;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover { background-color: #900028; }

    .error-message {
      background: #ffe6e6;
      color: #b30000;
      padding: 10px;
      border-radius: 6px;
      font-size: 14px;
      margin-bottom: 10px;
      text-align: center;
    }

    @media (max-width: 480px) {
      .login-container { padding: 20px; }
    }
  </style>
  
</head>
<body class="relative overflow-x-hidden">
  <div class="page-wrapper">
  <?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-container">
  <!-- Background images -->
  <img src="images/hero-login.jpg" class="hero-slide active" alt="Login Portal">
  <img src="images/hero-login2.jpg" class="hero-slide" alt="Login Portal">
  <img src="images/hero-login3.jpg" class="hero-slide" alt="Login Portal">

  <!-- Hero Content -->
  <div class="hero-content" data-aos="fade-up">
    <h1>Login Portal</h1>
    <p>Access your personalized dashboard</p>
  </div>
</section>

<!-- Add this CSS -->
<style>
.hero-container {
  position: relative;
  width: 100%;
  height: 100vh; /* full screen */
  overflow: hidden;
  background: #001f3f; /* fallback */
}

.hero-slide {
  position: absolute;
  width: 100%;
  height: 100%;
  object-fit: cover;
  top: 0;
  left: 0;
  opacity: 0;
  transition: opacity 1s ease-in-out;
}

.hero-slide.active {
  opacity: 1;
}

.hero-content {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  color: #fff;
  text-align: center;
  z-index: 2;
}
</style>

<!-- Add this JS -->
<script>
document.addEventListener("DOMContentLoaded", function() {
  let slides = document.querySelectorAll(".hero-slide");
  let currentSlide = 0;

  function showNextSlide() {
    slides[currentSlide].classList.remove("active");
    currentSlide = (currentSlide + 1) % slides.length;
    slides[currentSlide].classList.add("active");
  }

  setInterval(showNextSlide, 5000); // change every 5 seconds
});
</script>

<main>
  <div class="login-container">
    <h2>🔐 Login to Real Harmony</h2>

    <?php if (isset($_SESSION['login_error'])): ?>
      <div class="error-message"><?= $_SESSION['login_error']; unset($_SESSION['login_error']); ?></div>
    <?php endif; ?>

    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

      <label for="role">Login As:</label>
      <select name="role" required>
        <option value="">-- Select Role --</option>
        <option value="admin">Admin</option>
        <option value="teacher">Teacher</option>
        <option value="student">Student</option>
      </select>

      <label>Email or Username:</label>
      <input type="text" name="identity" placeholder="Enter your email or username" required>

      <label>Password:</label>
      <input type="password" name="password" placeholder="Enter your password" required>

      <div class="remember">
        <input type="checkbox" name="remember" id="remember">
        <label for="remember">Remember Me</label>
      </div>

      <button type="submit">Login</button>
    </form>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
  </div>
</body>
</html>

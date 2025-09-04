<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$logoPath = file_exists('../images/logo.png') ? '../images/logo.png' : '../../images/logo.png';
function isActive($page) {
    global $currentPage;
    return $currentPage === $page ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student | Real Harmony International School</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    :root {
      --primary: #B8033D;
      --secondary: #2E041D;
      --accent: #D29B01;
      --light: #FFFACD;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8fffb;
    }

    .main-header {
      background: var(--light);
      padding: 10px 15px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .brand-area {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
    }

    .school-logo {
      height: 70px;
      max-width: 100px;
    }

    .school-title {
      flex: 1;
      text-align: center;
    }

    .school-name {
      font-size: 1.6rem;
      font-weight: 800;
      color: var(--primary);
    }

    .school-subtitle {
      font-size: 1rem;
      font-weight: 600;
      color: var(--secondary);
    }

    .school-slogan {
      font-size: 0.85rem;
      font-style: italic;
      color: var(--accent);
    }

    nav.main-nav {
      margin-top: 10px;
    }

    .nav-links {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      justify-content: center;
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .nav-links li a {
      text-decoration: none;
      color: var(--primary);
      font-weight: 600;
      padding: 6px 12px;
      border-radius: 5px;
      background: rgba(184, 3, 61, 0.08);
      transition: all 0.3s ease;
      display: inline-block;
    }

    .nav-links li a.active,
    .nav-links li a:hover {
      background: var(--accent);
      color: white;
    }

    @media (max-width: 768px) {
      .brand-area {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .school-title {
        margin-top: 10px;
      }

      .nav-links {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>
<body>

<header class="main-header">
  <div class="brand-area">
    <a href="../index.php"><img src="<?= $logoPath ?>" alt="School Logo" class="school-logo" /></a>
    <div class="school-title">
      <div class="school-name">REAL HARMONY</div>
      <div class="school-subtitle">INTERNATIONAL SCHOOL</div>
      <div class="school-slogan">Gateway to Success</div>
    </div>
  </div>

  <nav class="main-nav">
    <ul class="nav-links">
      <li><a href="student-dashboard.php" class="<?= isActive('student-dashboard.php') ?>">🏠 Dashboard</a></li>
      <li><a href="view-results.php" class="<?= isActive('view-results.php') ?>">📊 View Results</a></li>
      <li><a href="student-assignments.php" class="<?= isActive('student-assignments.php') ?>">📘 Assignments</a></li>
      <li><a href="/realharmony/logout-confirm.php">🚪 Logout</a></li>
    </ul>
  </nav>
</header>

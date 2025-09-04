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
  <title>Teacher | Real Harmony International School</title>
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
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f9f9f9;
    }

    header.main-header {
      background: var(--light);
      padding: 10px 20px;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
    }

    .brand-area {
      display: flex;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
      text-align: center;
    }

    .school-logo {
      height: 80px;
      width: auto;
      max-width: 100%;
    }

    .school-title {
      line-height: 1.3;
    }

    .school-name {
      font-size: 1.8rem;
      font-weight: 800;
      color: var(--primary);
    }

    .school-subtitle {
      font-size: 1.2rem;
      font-weight: 600;
      color: var(--secondary);
    }

    .school-slogan {
      font-size: 0.95rem;
      font-style: italic;
      color: var(--accent);
    }

    nav.main-nav {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      background: #ffffff;
      border-radius: 6px;
      margin-top: 10px;
      padding: 8px;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
      padding: 0;
      margin: 0;
    }

    .nav-links li a {
      text-decoration: none;
      color: var(--primary);
      font-weight: 600;
      padding: 6px 12px;
      border-radius: 6px;
      background: rgba(184, 3, 61, 0.05);
      transition: background 0.3s;
    }

    .nav-links li a:hover,
    .nav-links li a.active {
      background: var(--primary);
      color: #fff;
    }

    .menu-toggle {
      display: none;
    }

    @media (max-width: 768px) {
      .brand-area {
        flex-direction: column;
      }

      .school-logo {
        height: 60px;
      }

      .nav-links {
        flex-direction: column;
        gap: 10px;
        align-items: center;
      }
    }

    main.content-wrapper {
      padding: 20px;
      max-width: 900px;
      margin: auto;
    }

    .welcome-title {
      text-align: center;
      font-size: 1.5rem;
      color: var(--secondary);
      margin-bottom: 20px;
    }

    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 15px;
      margin-bottom: 30px;
    }

    .card-link {
      display: block;
      background: white;
      padding: 15px;
      text-align: center;
      border-radius: 8px;
      text-decoration: none;
      color: var(--primary);
      font-weight: bold;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
      transition: background 0.2s ease;
    }

    .card-link:hover {
      background: #fceeee;
    }

    .logout {
      color: #b30000 !important;
    }

    .card-section {
      background: white;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 20px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .section-title {
      font-size: 1.2rem;
      margin-bottom: 10px;
      color: var(--primary);
    }

    .announcement-list {
      list-style: none;
      padding: 0;
    }

    .announcement-list li {
      padding: 10px;
      border-bottom: 1px solid #eee;
      font-size: 0.95rem;
    }

    .meta {
      font-size: 0.8rem;
      color: gray;
    }

    .empty-state {
      color: #666;
      font-size: 0.9rem;
    }

    .download-link {
      display: inline-block;
      padding: 8px 12px;
      background: var(--primary);
      color: #fff;
      border-radius: 4px;
      text-decoration: none;
      font-weight: 600;
      margin-top: 10px;
    }

    .download-link:hover {
      background: #90022e;
    }
  </style>
</head>
<body>

<header class="main-header">
  <div class="brand-area">
    <a href="../index.php">
      <img src="<?= $logoPath ?>" alt="School Logo" class="school-logo" />
    </a>
    <div class="school-title">
      <div class="school-name">REAL HARMONY</div>
      <div class="school-subtitle">INTERNATIONAL SCHOOL</div>
      <div class="school-slogan">Gateway to Success</div>
    </div>
  </div>

  <nav class="main-nav">
    <ul class="nav-links">
      <li><a href="teacher-dashboard.php" class="<?= isActive('teacher-dashboard.php') ?>">🏠 Dashboard</a></li>
      <li><a href="view-students.php" class="<?= isActive('view-students.php') ?>">🎓 Students</a></li>
      <li><a href="post-result.php" class="<?= isActive('post-result.php') ?>">📝 Post Results</a></li>
      <li><a href="upload-assignment.php" class="<?= isActive('upload-assignment.php') ?>">📘 Assignments</a></li>
      <li><a href="/realharmony/logout-confirm.php">🚪 Logout</a></li>
    </ul>
  </nav>
</header>

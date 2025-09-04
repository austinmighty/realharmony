<?php
// Calculate base path based on current file depth
$currentPath = str_replace('\\', '/', $_SERVER['PHP_SELF']);
$depth = substr_count($currentPath, '/') - substr_count('/realharmony/', '/'); // consistent base folder
$basePath = str_repeat('../', max(0, $depth - 1)); // -1 to exclude /realharmony itself

// Absolute fallback paths
$logoPath = "/realharmony/images/school-logo.png";
$homePage = "/realharmony/admin/admin-dashboard.php";
?>

<header class="admin-header">
  <style>
    .admin-header {
      background: linear-gradient(90deg, #B8033D 0%, #520c85 100%);
      color: white;
      padding: 12px 20px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .admin-header .brand {
      display: flex;
      align-items: center;
      color: white;
      text-decoration: none;
    }

    .admin-header .brand img {
      height: 45px;
      margin-right: 12px;
      border-radius: 4px;
    }

    .admin-header .brand span {
      font-size: 1.25rem;
      font-weight: 700;
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
    }

    .nav-container {
      margin-top: 10px;
    }

    .admin-nav ul {
      list-style: none;
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      padding: 0;
      margin: 0;
    }

    .admin-nav ul li a {
      color: white;
      text-decoration: none;
      padding: 8px 14px;
      background: rgba(255, 255, 255, 0.08);
      border-radius: 6px;
      font-size: 0.95rem;
      transition: background 0.3s ease, transform 0.2s;
    }

    .admin-nav ul li a:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: scale(1.05);
    }

    .menu-toggle {
      font-size: 1.8rem;
      cursor: pointer;
      display: none;
      color: white;
    }

    @media (max-width: 768px) {
      .admin-nav ul {
        flex-direction: column;
        display: none;
        gap: 10px;
        margin-top: 10px;
      }

      .admin-nav.active ul {
        display: flex;
      }

      .menu-toggle {
        display: block;
      }
    }
  </style>

  <!-- Logo and Toggle -->
  <div class="flex justify-between items-center">
    <a class="brand" href="<?= $homePage ?>">
      <img src="<?= $logoPath ?>" alt="School Logo">
      <span>REAL HARMONY INT'L SCHOOL</span>
    </a>
    <div class="menu-toggle" onclick="toggleMenu()">☰</div>
  </div>

  <!-- Navigation Links -->
  <div class="nav-container">
    <nav class="admin-nav" id="adminNav">
      <ul>
        <li><a href="/realharmony/admin/admin-dashboard.php">🏠 Dashboard</a></li>
        <li><a href="/realharmony/admin/students/student-registration.php">➕ Register Student</a></li>
        <li><a href="/realharmony/admin/teachers/teacher-registration.php">➕ Register Teacher</a></li>
        <li><a href="/realharmony/admin/students/students_database.php">👨‍🎓 Student Database</a></li>
        <li><a href="/realharmony/admin/teachers/teachers_panel.php">👩‍🏫 Teacher Directory</a></li>
        <li><a href="/realharmony/admin/results/admin-view-results.php">📄 View Results</a></li>
        <li><a href="/realharmony/logout-confirm.php">🚪 Logout</a></li>
      </ul>
    </nav>
  </div>

  <script>
    function toggleMenu() {
      document.getElementById('adminNav').classList.toggle('active');
    }
  </script>
</header>

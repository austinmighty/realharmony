<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (!isset($_SESSION['initiated'])) {
  session_regenerate_id(true);
  $_SESSION['initiated'] = true;
}
$currentPage = basename($_SERVER['PHP_SELF']);
$homePage = 'index.php';

// Logo path resolution
$logoPath = file_exists('images/school-logo.png') 
  ? 'images/school-logo.png' 
  : (file_exists('../images/school-logo.png') 
      ? '../images/school-logo.png' 
      : 'assets/default-logo.png');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>REAL HARMONY INTERNATIONAL SCHOOL</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="style/main.css" />
  <style>
    :root {
      --primary: #B8033D;
      --secondary: #2E041D;
      --accent: #D29B01;
      --light: #FFFACD;
      --bg: #F8FFFB;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--bg);
    }

    .main-header {
      background: var(--light);
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
      padding: 16px 15px;
      position: sticky;
      top: 0;
      z-index: 9999;
      transition: all 0.4s ease;
    }

    .main-header.shrink {
      padding: 10px 15px 5px;
    }

    .brand-area {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 15px;
    }

    .school-logo {
      max-height: 80px;
      width: auto;
      object-fit: contain;
      transition: transform 0.3s ease;
    }
    .school-logo:hover { transform: scale(1.05); }

    .school-title {
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    .school-name {
      font-size: 2rem;
      font-weight: 900;
      color: var(--primary);
      text-shadow: 0 1px 1px #000;
    }
    .school-subtitle {
      font-size: 1.2rem;
      font-weight: bold;
      color: var(--secondary);
    }
    .school-slogan {
      font-size: 0.9rem;
      font-style: italic;
      color: var(--accent);
    }

    nav.main-nav { margin-top: 10px; display: flex; justify-content: center; }

    .nav-links {
      display: flex;
      gap: 20px;
      list-style: none;
      padding: 0;
      margin: 0;
      flex-wrap: wrap;
    }
    .nav-links li { position: relative; }

    .nav-links a {
      display: block;
      text-decoration: none;
      color: var(--primary);
      font-weight: 600;
      padding: 10px 16px;
      border-radius: 6px;
      background: rgba(184, 3, 61, 0.08);
      transition: 0.3s ease;
    }
    .nav-links a:hover,
    .nav-links a.active {
      background: var(--accent);
      color: #fff;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    /* Dropdown */
    .dropdown-menu {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background: var(--light);
      min-width: 180px;
      padding: 10px 0;
      border-radius: 8px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.15);
      opacity: 0;
      visibility: hidden;
      transform: translateY(10px);
      transition: all 0.3s ease;
      z-index: 100;
    }
    .dropdown:hover .dropdown-menu {
      display: block;
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }
    .dropdown-menu a {
      padding: 10px 20px;
      color: var(--primary);
      font-weight: 500;
    }
    .dropdown-menu a:hover {
      background: var(--accent);
      color: #fff;
    }

    /* Mobile */
    .menu-toggle {
      display: none;
      font-size: 1.8rem;
      background: none;
      border: none;
      color: var(--primary);
      cursor: pointer;
      z-index: 10000;
    }

    @media (max-width: 768px) {
      .brand-area { flex-direction: column; text-align: center; }

      .main-nav { flex-direction: column; align-items: flex-start; width: 100%; }

      .menu-toggle { display: block; margin-left: auto; margin-top: 10px; }

      .nav-links {
        flex-direction: column;
        width: 100%;
        background: var(--light);
        margin-top: 10px;
        padding: 10px;
        border-radius: 8px;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease;
      }
      .nav-links.open { max-height: 500px; }

      .nav-links li { width: 100%; }
      .nav-links li a { width: 100%; }

      .dropdown-menu {
        position: static;
        box-shadow: none;
        padding: 0;
        opacity: 1;
        visibility: visible;
        transform: none;
      }
      .dropdown-menu a { padding-left: 30px; }
    }
  </style>
</head>
<body>
  <header class="main-header" id="header">
    <div class="brand-area">
      <a href="<?= $homePage ?>"><img src="<?= $logoPath ?>" alt="School Logo" class="school-logo" /></a>
      <div class="school-title">
        <div class="school-name">REAL HARMONY</div>
        <div class="school-subtitle">INTERNATIONAL SCHOOL</div>
        <div class="school-slogan">GATEWAY TO SUCCESS.</div>
      </div>
      <button class="menu-toggle" id="menu-button" aria-label="Toggle Menu">
        <i class="fas fa-bars" id="menu-icon"></i>
      </button>
    </div>

    <nav class="main-nav">
      <ul class="nav-links" id="nav-links">
        <li><a href="index.php" class="<?= $currentPage == 'index.php' ? 'active' : '' ?>">Home</a></li>
        <li class="dropdown">
          <a href="#">About</a>
          <ul class="dropdown-menu">
            <li><a href="about-contact.php#about">About Us</a></li>
            <li><a href="about-contact.php#contact">Contact</a></li>
          </ul>
        </li>
        <li class="dropdown">
          <a href="#">Academics</a>
          <ul class="dropdown-menu">
            <li><a href="academics-admissions.php#academics">Academic Programs</a></li>
            <li><a href="academics-admissions.php#admissions">Admissions</a></li>
          </ul>
        </li>
        <li class="dropdown">
          <a href="media-hub.php" class="<?= $currentPage == 'media-hub.php' ? 'active' : '' ?>">Media Hub <i class="fas fa-caret-down"></i></a>
          <ul class="dropdown-menu">
            <li><a href="media-hub.php#news">News & Events</a></li>
            <li><a href="media-hub.php#gallery">Gallery</a></li>
          </ul>
        </li>
        <li><a href="/realharmony/login.php" class="<?= $currentPage == 'login.php' ? 'active' : '' ?>">Portal</a></li>
      </ul>
    </nav>
  </header>

  <script>
    // Shrink header on scroll (desktop only)
    window.addEventListener("scroll", () => {
      const header = document.getElementById("header");
      if (window.innerWidth >= 768) {
        header.classList.toggle("shrink", window.scrollY > 50);
      }
    });

    // Mobile menu toggle
    const menuButton = document.getElementById("menu-button");
    const navLinks = document.getElementById("nav-links");
    const menuIcon = document.getElementById("menu-icon");

    menuButton.addEventListener("click", () => {
      navLinks.classList.toggle("open");

      if (navLinks.classList.contains("open")) {
        menuIcon.classList.remove("fa-bars");
        menuIcon.classList.add("fa-times");
      } else {
        menuIcon.classList.remove("fa-times");
        menuIcon.classList.add("fa-bars");
      }
    });
  </script>
</body>
</html>

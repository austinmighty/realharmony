<?php
// ✅ Use a consistent logo path across header and footer
// Use a dedicated file for the school logo (separate from watermark)
$logoPath = file_exists('images/school-logo.png') 
  ? 'images/school-logo.png' 
  : (file_exists('../images/school-logo.png') 
      ? '../images/school-logo.png' 
      : 'assets/default-logo.png'); // fallback if missing
?>
<style>
  :root {
    --primary: #B8033D;
    --secondary: #2E041D;
    --accent: #D29B01;
    --light: #FFFACD;
    --dark-blue: #003366;
  }

  footer {
    background-color: var(--dark-blue);
    color: #ffffff;
    padding-top: 2rem;
    padding-bottom: 1rem;
    font-size: 0.9rem;
  }

  footer a {
    color: #ffffff;
    text-decoration: none;
  }

  footer a:hover {
    color: var(--accent);
    text-decoration: underline;
  }

  footer h5 {
    font-size: 1rem;
    margin-bottom: 1rem;
    color: var(--accent);
  }

  .footer-section {
    max-width: 1200px;
    margin: auto;
    display: flex;
    flex-wrap: wrap;
    gap: 2rem;
    justify-content: space-between;
    padding: 0 1rem;
  }

  .footer-section div {
    flex: 1;
    min-width: 200px;
  }

  footer ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .social-icons {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
  }

  .social-icons a {
    font-size: 1.3rem;
    color: var(--accent);
    transition: transform 0.2s ease;
  }

  .social-icons a:hover {
    transform: scale(1.2);
    color: #ffffff;
  }

  footer .copyright {
    text-align: center;
    margin-top: 2rem;
    font-size: 0.8rem;
    color: #cccccc;
  }

  @media (max-width: 768px) {
    .footer-section {
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
  }
</style>

<footer>
  <div class="footer-section">
    <!-- Logo and Motto -->
    <div>
      <img src="<?= $logoPath ?>" alt="Real Harmony Logo" class="school-logo" style="height: 60px; margin-bottom: 10px;">
      <h4 style="font-weight: bold; color: var(--accent);">Real Harmony Int'l School</h4>
      <p>Gateway to Success</p>
      <p style="margin-top: 0.5rem;">© <?= date('Y') ?> Real Harmony. All rights reserved.</p>
    </div>

    <!-- Quick Links -->
    <div>
      <h5>Quick Links</h5>
      <ul>
        <li><a href="/realharmony/index.php">🏠 Home</a></li>
        <li><a href="/realharmony/about-contact.php#about">ℹ️ About Us</a></li>
        <li><a href="/realharmony/academics-admissions.php#admissions">🎓 Admissions</a></li>
        <li><a href="/realharmony/media-hub.php#news">📰 News</a></li>
        <li><a href="/realharmony/login.php">🔐 Portal</a></li>
      </ul>
    </div>

    <!-- Contact and Social -->
    <div>
      <h5>Contact Us</h5>
      <p>📍 No. 4, School Lane, Harmony City, Nigeria</p>
      <p>📞 +234 801 234 5678</p>
      <p>✉️ info@realharmony.sch.ng</p>

      <div class="social-icons">
        <a href="#" title="Facebook"><i class="fab fa-facebook"></i></a>
        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
      </div>
    </div>
  </div>

  <div class="copyright">
    Designed with ❤️ by Real Harmony ICT Team
  </div>
</footer>

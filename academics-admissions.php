<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Academics & Admissions | Real Harmony Int'l School</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="style.css" />
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f9fafa;
      color: #333;
      margin: 0;
    }
    main {
      max-width: 1100px;
      margin: auto;
      padding: 2rem 1rem;
    }
    section {
      background: #fff;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
      margin-bottom: 2rem;
    }
    h2, h3 {
      color: #B8033D;
      text-align: center;
      text-transform: uppercase;
    }
    h2 {
      font-size: 2rem;
      border-bottom: 3px solid #D29B01;
      padding-bottom: 0.4rem;
      margin-bottom: 1rem;
    }
    h3 {
      font-size: 1.4rem;
      margin-top: 1.5rem;
    }
    img {
      width: 100%;
      border-radius: 10px;
      margin-bottom: 1rem;
      object-fit: cover;
    }
    ul, ol {
      margin-left: 1.5rem;
      line-height: 1.7;
    }
    .process-step {
      background: #fdf6f9;
      border-left: 5px solid #B8033D;
      padding: 1rem;
      border-radius: 6px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      margin-bottom: 1rem;
    }
    .icon-title {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 1rem;
    }
    .icon-title i {
      color: #D29B01;
    }
    .clubs-list li {
      position: relative;
      padding-left: 1.5rem;
      font-style: italic;
      color: #1a237e;
    }
    .clubs-list li::before {
      content: "📌";
      position: absolute;
      left: 0;
    }
    a { color: #B8033D; text-decoration: underline; }
    a:hover { color: #D29B01; }

    @media (max-width: 768px) {
      main { padding: 1rem; }
      h2 { font-size: 1.5rem; }
      h3 { font-size: 1.2rem; }
    }
  </style>
  <link rel="stylesheet" href="style/main.css" />
</head>
<body class="relative overflow-x-hidden">
  <div class="page-wrapper">
  <?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-container">
  <!-- Background images -->
  <img src="images/hero-academics.jpg" class="hero-slide active" alt="Login Portal">
  <img src="images/hero-academics2.jpg" class="hero-slide" alt="Login Portal">
  <img src="images/hero-academics3.jpg" class="hero-slide" alt="Login Portal">

  <!-- Hero Content -->
  <div class="hero-content" data-aos="fade-up">
    <h1>Academics & Admissions</h1>
    <p>Explore our programs and join the Real Harmony International School community</p>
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
  top: 35%; /* pushed UP from 50% to 35% */
  left: auto;
  right: auto;
  transform: translate(-50%, -50%);
  color: #fff;
  text-align: center;
  z-index: 2;
  max-width: 800px;
}

.hero-content h1 {
  font-size: 3.2rem; /* bigger heading */
  font-weight: bold;
  margin-bottom: 20px;
}

.hero-content p {
  font-size: 1.5rem; /* bigger paragraph */
  line-height: 1.6;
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
  <!-- Academics Section -->
  <section id="academics" data-aos="fade-up">
    <h2>Our Academic Programs</h2>

    <div data-aos="fade-right">
      <img src="images/courses/philosophy.jpg" alt="Learning Philosophy" loading="lazy">
      <h3>Learning Philosophy</h3>
      <p>
        At Real Harmony, we foster meaningful, personalized, and critical learning experiences to shape future leaders with skills for real-life success.
      </p>
    </div>

    <div data-aos="fade-up">
      <img src="images/courses/primary.jpg" alt="Primary Curriculum" loading="lazy">
      <h3>Primary Curriculum</h3>
      <ol>
        <li>Numeracy</li>
        <li>Literacy</li>
        <li>Science</li>
        <li>Verbal and Quantitative Reasoning</li>
        <li>Civic Education</li>
        <li>Creative Arts</li>
        <li>Religious Studies</li>
        <li>Computer Science</li>
      </ol>
    </div>

    <div data-aos="fade-up">
      <img src="images/courses/junior.jpg" alt="Junior Secondary" loading="lazy">
      <h3>Junior Secondary Curriculum (JSS)</h3>
      <ol>
        <li>Mathematics</li>
        <li>English Language</li>
        <li>Business Studies</li>
        <li>Social Studies</li>
        <li>Basic Technology</li>
        <li>Agricultural Science</li>
        <li>Physical Education</li>
        <li>Christian Religious Studies</li>
        <li>ICT</li>
        <li>Civic Education</li>
        <li>French</li>
        <li>Music</li>
        <li>Home Economics</li>
        <li>Security Education</li>
        <li>History</li>
        <li>Igbo</li>
      </ol>

      <h4 style="color:#B8033D; margin-top:1.5rem;">Extra-Curricular & Clubs</h4>
      <ol class="clubs-list">
        <li>Music Band / Orchestra</li>
        <li>Dance</li>
        <li>Taekwondo</li>
        <li>Coding, Robotics & AI</li>
        <li>Trade Skills & Entrepreneurship</li>
      </ol>
    </div>

    <div data-aos="fade-up">
      <img src="images/courses/science.jpg" alt="Science Track" loading="lazy">
      <h3>Senior Secondary Curriculum (Science & Technology Track)</h3>
      <h4>Compulsory Subjects</h4>
      <ol>
        <li>Mathematics</li>
        <li>English Language</li>
        <li>Civic Education</li>
        <li>Chemistry</li>
        <li>Biology</li>
        <li>Physics</li>
        <li>Further Mathematics</li>
        <li>Computer Science</li>
        <li>Economics</li>
      </ol>
      <h4>Electives</h4>
      <ol>
        <li>Technical Drawing</li>
        <li>Food and Nutrition</li>
        <li>Agricultural Science</li>
        <li>Geography</li>
        <li>Data Processing</li>
      </ol>
    </div>

    <div data-aos="fade-up">
      <img src="images/courses/arts.jpg" alt="Arts Track" loading="lazy">
      <h3>Arts & Humanities Track</h3>
      <h4>Compulsory Subjects</h4>
      <ol>
        <li>Mathematics</li>
        <li>English Language</li>
        <li>Civic Education</li>
        <li>Government</li>
        <li>Literature in English</li>
        <li>Christian Religious Knowledge</li>
        <li>Fine/Creative Art</li>
        <li>French / Yoruba / Igbo</li>
        <li>History</li>
      </ol>
      <h4>Electives</h4>
      <ol>
        <li>ICT</li>
        <li>Food and Nutrition</li>
        <li>Book Keeping</li>
        <li>Data Processing</li>
      </ol>
    </div>

    <div data-aos="fade-up">
      <img src="images/courses/business.jpg" alt="Business Track" loading="lazy">
      <h3>Business & Commercial Track</h3>
      <h4>Compulsory Subjects</h4>
      <ol>
        <li>Mathematics</li>
        <li>English Language</li>
        <li>Civic Education</li>
        <li>Financial Accounting</li>
        <li>Commerce</li>
        <li>Further Mathematics</li>
        <li>Computer Science</li>
        <li>Economics</li>
        <li>Government</li>
      </ol>
      <h4>Electives</h4>
      <ol>
        <li>Data Processing</li>
        <li>Food and Nutrition</li>
        <li>Book Keeping</li>
        <li>Agricultural Science</li>
      </ol>
    </div>
  </section>

  <!-- Admissions Section -->
  <section id="admissions" data-aos="fade-up">
    <h2>Admissions Overview</h2>
    <p>
      We welcome learners from Preschool through Senior Secondary School. Admissions are merit-based and inclusive, with personalized assessment and flexible payment options.
    </p>

    <h3 class="icon-title"><i class="fas fa-stream"></i> Admission Process</h3>
    <div class="process-step"><strong>Step 1:</strong> Pick up or download an application form.</div>
    <div class="process-step"><strong>Step 2:</strong> Submit the completed form with required documents.</div>
    <div class="process-step"><strong>Step 3:</strong> Schedule an entrance assessment or interview.</div>
    <div class="process-step"><strong>Step 4:</strong> Await admission decision and offer letter.</div>
    <div class="process-step"><strong>Step 5:</strong> Accept offer and complete registration/payment.</div>

    <h3 class="icon-title"><i class="fas fa-file-alt"></i> Admission Requirements</h3>
    <ul class="requirements-list">
      <li>Completed application form</li>
      <li>Birth certificate copy</li>
      <li>Two recent passport photos</li>
      <li>Last school report card (Primary/Secondary)</li>
      <li>Transfer certificate (if applicable)</li>
      <li>Medical fitness report</li>
    </ul>

    <h3 class="icon-title"><i class="fas fa-money-bill-wave"></i> School Fees</h3>
    <p>
      Our fees vary by level. Visit our office or contact us directly for an up-to-date fee schedule. Scholarships and flexible payment plans are available.
    </p>

    <h3 class="icon-title"><i class="fas fa-check-circle"></i> How to Apply</h3>
    <p>
      Visit our campus or contact <a href="mailto:info@realharmony.edu.ng">info@realharmony.edu.ng</a> or call <strong>+234 801 234 5678</strong>.
    </p>
  </section>
</main>

<!-- AOS Script -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 800, offset: 100, once: true });
</script>
<?php include 'includes/footer.php'; ?>
  </div>
</body>
</html>

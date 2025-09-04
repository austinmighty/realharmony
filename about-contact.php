<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About & Contact | Real Harmony Int'l School</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="style.css" />
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f9fafa;
      margin: 0;
      color: #333;
    }

    main {
      max-width: 1100px;
      margin: auto;
      padding: 2rem 1rem;
    }

    section {
      margin-bottom: 3rem;
      background: #fff;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    h2, h3 {
      color: #B8033D;
      text-align: center;
    }

    .mission-vision-container {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      justify-content: center;
    }

    .mission-card, .vision-card {
      flex: 1 1 45%;
      background: #fef5f7;
      padding: 1.5rem;
      border-left: 4px solid #B8033D;
      border-radius: 10px;
    }

    ul {
      padding-left: 1.5rem;
    }

    .carousel-container {
      display: flex;
      overflow-x: auto;
      gap: 1rem;
      scroll-snap-type: x mandatory;
    }

    .carousel-slide {
      flex: 0 0 auto;
      width: 260px;
      scroll-snap-align: start;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.08);
      overflow: hidden;
    }

    .carousel-slide img {
      width: 100%;
      height: 160px;
      object-fit: cover;
    }

    .founder-message {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 1.5rem;
    }

    .founder-message img {
      width: 150px;
      border-radius: 10px;
      object-fit: cover;
    }

    .contact-section {
      background: #f8f9fc;
    }

    .contact-container {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      justify-content: center;
    }

    .contact-form, .contact-info {
      flex: 1 1 340px;
      background: #fff;
      padding: 1.5rem;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }

    input, textarea {
      width: 100%;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    button {
      width: 100%;
      padding: 0.75rem;
      background: #B8033D;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
    }

    .social-icons img {
      width: 28px;
      margin: 0 0.5rem;
    }

    @media (max-width: 768px) {
      .mission-card, .vision-card {
        flex: 1 1 100%;
      }
      .founder-message {
        flex-direction: column;
        text-align: center;
      }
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
  <img src="images/hero-about.jpg" class="hero-slide active" alt="Login Portal">
  <img src="images/hero-about2.jpg" class="hero-slide" alt="Login Portal">
  <img src="images/hero-about3.jpg" class="hero-slide" alt="Login Portal">

  <!-- Hero Content -->
  <div class="hero-content" data-aos="fade-up">
  <h1>About Us</h1>
    <p>Discover the story, mission, and vision of Real Harmony International School</p>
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
  <!-- About Intro -->
<section id="about" class="py-16 bg-gray-50" data-aos="fade-up">
  <div class="max-w-4xl mx-auto px-6 text-center">
    <h2 class="text-3xl font-bold text-red-700 mb-6">About Real Harmony International School</h2>
    <p class="text-lg text-gray-700 leading-relaxed mb-6">
      Real Harmony International School was founded in <strong>1985</strong> by <strong>Mrs. Uloma Okonkwo</strong>, 
      a visionary educator whose passion for children and commitment to excellence laid the foundation for what would 
      become one of the most respected schools in the region. What began as a small learning center with a handful of 
      eager pupils has grown into a vibrant educational community that nurtures hundreds of students each year.
    </p>
    <p class="text-lg text-gray-700 leading-relaxed mb-6">
      Guided by the belief that <em>“every child carries the seed of greatness within”</em>, Mrs. Okonkwo 
      built Real Harmony not just as a place of learning, but as a home where academic rigor is balanced with 
      moral integrity, creativity, and global awareness. Over the years, the school has remained faithful to 
      this vision, producing disciplined, confident, and responsible young leaders who excel in academics, arts, 
      sports, and community service.
    </p>
    <p class="text-lg text-gray-700 leading-relaxed mb-6">
      Today, Real Harmony International School stands as a beacon of quality education, equipped with 
      <strong>modern classrooms, science and technology labs, digital learning resources, and world-class teaching staff</strong>. 
      Our multicultural environment and values-based curriculum empower students not only to succeed in national 
      and international examinations but also to thrive as global citizens.
    </p>
    <p class="text-lg text-gray-700 leading-relaxed">
      With a legacy spanning nearly four decades, the school continues to embody the vision of its founder: 
      <strong>to raise disciplined, intelligent, and compassionate leaders who will shape the future with excellence, 
      courage, and integrity.</strong>
    </p>
  </div>
</section>

  <!-- Mission & Vision -->
<section data-aos="fade-up" class="py-10">
  <div class="mission-vision-container grid md:grid-cols-2 gap-8 max-w-6xl mx-auto px-4">
    
    <div class="mission-card bg-white shadow-lg rounded-2xl p-6 hover:shadow-xl transition" data-aos="fade-right">
      <h3 class="text-2xl font-bold text-[#B8033D] mb-3 flex items-center">
        <i class="fas fa-bullseye mr-2"></i> Our Mission
      </h3>
      <p class="text-gray-700 leading-relaxed">
        At Real Harmony International School, our mission is to provide a holistic education that nurtures the mind, builds character, 
        and inspires a lifelong love for learning. We are committed to cultivating an environment where academic excellence, moral integrity, 
        creativity, and innovation thrive. Our goal is to empower students to confidently face challenges, embrace diversity, and contribute 
        meaningfully to society.
      </p>
    </div>
    
    <div class="vision-card bg-white shadow-lg rounded-2xl p-6 hover:shadow-xl transition" data-aos="fade-left">
      <h3 class="text-2xl font-bold text-[#B8033D] mb-3 flex items-center">
        <i class="fas fa-eye mr-2"></i> Our Vision
      </h3>
      <p class="text-gray-700 leading-relaxed">
        Our vision is to be a beacon of excellence in education, raising a generation of global leaders who are not only intellectually 
        sound but also socially responsible, culturally aware, and spiritually grounded. We envision Real Harmony International School as 
        a center of inspiration where students graduate with the knowledge, resilience, and compassion needed to transform their world.
      </p>
    </div>

  </div>
</section>

<!-- Core Values -->
<section data-aos="zoom-in" class="py-10 bg-[#F8FFFB]">
  <div class="max-w-4xl mx-auto px-4">
    <h3 class="text-2xl font-bold text-center text-[#B8033D] mb-6 flex items-center justify-center">
      <i class="fas fa-star mr-2"></i> Our Core Values
    </h3>
    <ul class="grid md:grid-cols-2 gap-4 text-gray-700 leading-relaxed">
      <li>🧠 <strong>Academic Excellence</strong> – Striving for the highest standards in learning, teaching, and personal growth.</li>
      <li>💡 <strong>Innovation & Critical Thinking</strong> – Encouraging creativity, problem-solving, and adaptability in a changing world.</li>
      <li>🤝 <strong>Respect & Teamwork</strong> – Building strong relationships through trust, collaboration, and mutual respect.</li>
      <li>📘 <strong>Discipline & Integrity</strong> – Upholding honesty, responsibility, and strong moral values in every action.</li>
      <li>🌍 <strong>Global Citizenship</strong> – Fostering cultural awareness, tolerance, and leadership that transcends boundaries.</li>
      <li>❤️ <strong>Compassion & Empathy</strong> – Nurturing kindness, service, and a genuine concern for others.</li>
    </ul>
  </div>
</section>

  <!-- History -->
<section data-aos="fade-up">
  <h3><i class="fas fa-landmark"></i> Our History & Accreditation</h3>
  <p>
    Real Harmony International School was founded with a vision to provide world-class education rooted in discipline, innovation, and moral excellence. 
    What started as a modest initiative with a handful of students has grown into a thriving institution, producing well-rounded learners who excel both 
    academically and personally.
  </p>
  <p>
    Over the years, we have expanded our curriculum, embraced technology-driven learning, and created an environment where curiosity and creativity flourish. 
    Guided by our mission, we have become a center of excellence where students are nurtured to become leaders, problem-solvers, and global citizens. 
  </p>
  <p>
    The school is duly recognized and accredited by the Ministry of Education, with affiliations to global education standards and examination bodies. 
    Our commitment to high-quality teaching and learning continues to earn us a reputation as one of the most trusted educational institutions in the region.
  </p>
</section>

  <!-- Achievements -->
  <section data-aos="fade-up">
    <h3><i class="fas fa-trophy"></i> Achievements</h3>
    <div class="carousel-container">
      <div class="carousel-slide" data-aos="flip-left">
        <img src="images/achievements/award1.jpg" alt="Award">
        <p style="padding: 1rem;">National Academic Excellence Award – 2022</p>
      </div>
      <div class="carousel-slide" data-aos="flip-left">
        <img src="images/achievements/sports.jpg" alt="Sports">
        <p style="padding: 1rem;">Champions – Inter-School Sports 2023</p>
      </div>
      <div class="carousel-slide" data-aos="flip-left">
        <img src="images/achievements/science-fair.jpg" alt="Science Fair">
        <p style="padding: 1rem;">Top Prize – National Science Fair</p>
      </div>
    </div>
  </section>

  <!-- Founder Message -->
<section class="founder-message" data-aos="fade-up">
  <img src="assets/founder.jpg" alt="Founder - Mrs. Uloma Okonkwo">
  <div>
    <h3><i class="fas fa-user-tie"></i> From Our Founder</h3>
    <p>
      “When I established Real Harmony International School, my vision was to create a nurturing environment
      where children are encouraged to discover their unique strengths, pursue knowledge with confidence,
      and grow into responsible global citizens. Over the years, we have remained committed to excellence,
      innovation, and values that shape not only bright students but also compassionate leaders for tomorrow.”
      <br><br>
      <strong>- Mrs. Uloma Okonkwo</strong><br>
      Founder & Director
    </p>
  </div>
</section>

  <!-- Contact Section -->
<section id="contact" class="contact-section py-16 bg-gray-50" data-aos="fade-up">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">
      <i class="fas fa-envelope-open-text text-red-600 mr-2"></i> Contact Us
    </h2>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
      
      <!-- Contact Form -->
      <div class="lg:col-span-2 bg-white shadow-lg rounded-2xl p-8">
        <h3 class="text-xl font-semibold mb-6 text-gray-700">
          Send Us a Message
        </h3>
        <form action="send-contact.php" method="POST" class="space-y-4">
          <input type="text" name="name" placeholder="Your Full Name" required
                 class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-red-500">
          <input type="email" name="email" placeholder="Your Email Address" required
                 class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-red-500">
          <input type="text" name="subject" placeholder="Subject" required
                 class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-red-500">
          <textarea name="message" rows="6" placeholder="Your Message" required
                    class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-red-500"></textarea>
          <button type="submit" 
                  class="w-full bg-red-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-red-700 transition">
            Send Message
          </button>
        </form>
      </div>

      <!-- Contact Info -->
      <div class="bg-white shadow-lg rounded-2xl p-8">
        <h3 class="text-xl font-semibold mb-4 text-gray-700">
          School Information
        </h3>
        <p class="mb-2"><i class="fas fa-map-marker-alt text-red-600 mr-2"></i> 
          123 Example Road, Ikeja, Lagos, Nigeria
        </p>
        <p class="mb-2"><i class="fas fa-envelope text-red-600 mr-2"></i> 
          info@schoolportal.com
        </p>
        <p class="mb-4"><i class="fas fa-phone text-red-600 mr-2"></i> 
          +234 801 234 5678
        </p>

        <h4 class="font-semibold mb-3">Follow Us</h4>
        <div class="flex space-x-4">
          <a href="#" class="hover:scale-110 transition">
            <img src="icons/facebook.svg" alt="Facebook" class="w-6 h-6">
          </a>
          <a href="#" class="hover:scale-110 transition">
            <img src="icons/twitter.svg" alt="Twitter" class="w-6 h-6">
          </a>
          <a href="#" class="hover:scale-110 transition">
            <img src="icons/instagram.svg" alt="Instagram" class="w-6 h-6">
          </a>
        </div>
      </div>
    </div>

    <!-- Google Map -->
    <div class="mt-12">
      <h3 class="text-xl font-semibold mb-4 text-gray-700 text-center">
        Find Us on the Map
      </h3>
      <div class="w-full h-96 rounded-2xl overflow-hidden shadow-lg">
        <iframe 
          src="https://maps.app.goo.gl/n31RRFr57vXhNWSA7" 
          width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
      </div>
    </div>
  </div>
</section>

</main>
<!-- Scroll Animations -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 800, offset: 120, once: true });
</script>
<?php include 'includes/footer.php'; ?>
  </div>
</body>
</html>

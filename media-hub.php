<?php
session_start();
$dataFile = __DIR__ . '/data/static-content.json';
$json = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];
$json['news'] = $json['news'] ?? [];
$json['gallery'] = $json['gallery'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Media Hub | Real Harmony Int'l School</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="style/main.css" />
  <style>
    :root {
      --red: #B8033D;
      --yellow: #FFC72C;
      --blue: #004c91;
      --bg: #f9f9fb;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: var(--bg);
      color: #222;
    }

    header.page-banner {
      background: var(--red);
      color: white;
      padding: 2.5rem 1rem;
      text-align: center;
    }

    .tabs {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 1rem;
      margin: 2rem auto 1rem;
    }

    .tabs button {
      background: #eee;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }

    .tabs button.active {
      background: var(--red);
      color: #fff;
    }

    .section {
      display: none;
      max-width: 1300px;
      margin: auto;
      padding: 1rem;
    }

    .section.active {
      display: block;
    }

    .grid {
      display: grid;
      gap: 1.5rem;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    }

    .card {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.07);
      transition: transform 0.3s ease;
      position: relative;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img,
    .card video {
      width: 100%;
      height: 220px;
      object-fit: cover;
      display: block;
      cursor: pointer;
    }

    .content {
      padding: 1rem;
    }

    .content h2 {
      font-size: 1.1rem;
      margin: 0 0 0.5rem;
    }

    .meta {
      font-size: 0.9rem;
      color: #777;
      margin-bottom: 0.5rem;
    }

    /* Gallery Filters */
    #gallery-search {
      display: block;
      margin: 0 auto 1.5rem;
      padding: 0.8rem 1rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      width: 320px;
    }

    .tabs-cat {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
      justify-content: center;
      margin-bottom: 1rem;
    }

    .tabs-cat button {
      padding: 6px 14px;
      border: 1px solid var(--blue);
      border-radius: 5px;
      background: white;
      color: var(--blue);
      font-weight: 600;
      cursor: pointer;
      transition: 0.2s;
    }

    .tabs-cat button.active {
      background: var(--blue);
      color: white;
    }

    /* Gallery Lightbox */
    .lightbox {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.85);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 10000;
      cursor: pointer;
    }
    .lightbox-content {
      position: relative;
      display: inline-block;
    }
    .lightbox-content img {
      max-width: 75vw;
      max-height: 75vh;
      border-radius: 10px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.5);
    }
    #lightbox-logo {
      position: absolute;
      top: 12px;
      left: 12px;
      width: 60px;
      opacity: 0.9;
      pointer-events: none;
    }

    @media(max-width: 600px){
      .grid { grid-template-columns: 1fr; }
      #gallery-search { width: 90%; }
      .card img, .card video { height: 200px; }
    }

    /* News Lightbox Styling */
    #universal-modal-content img.news-img {
      max-width: 450px;
      max-height: 280px;
      width: auto;
      height: auto;
      margin: 0 auto 20px auto;
      border-radius: 10px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.3);
      display: block;
    }

    #universal-modal-content h1,
    #universal-modal-content h2 {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      color: #111;
    }

    #universal-modal-content .news-date {
      font-size: 0.9rem;
      color: #666;
      margin-bottom: 1.2rem;
      display: block;
    }

    #universal-modal-content h3,
    #universal-modal-content p {
      font-size: 1.05rem;
      line-height: 1.6;
      color: #333;
      text-align: justify;
    }
  </style>
</head>
<body>
  <div class="page-wrapper">
    <?php include 'includes/header.php'; ?>
<!-- Hero Section -->
<section class="hero-container">
  <!-- Background images -->
  <img src="images/hero-media.jpg" class="hero-slide active" alt="Login Portal">
  <img src="images/hero-media2.jpg" class="hero-slide" alt="Login Portal">
  <img src="images/hero-media3.jpg" class="hero-slide" alt="Login Portal">

  <!-- Hero Content -->
  <div class="hero-content" data-aos="fade-up">
    <h1>Media Hub</h1>
    <p>Catch up with our latest activities and visual moments</p>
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
  top: 35%; /* pushed UP from 50% */
  left: 50%;
  transform: translate(-50%, -50%);
  color: #fff;
  text-align: center;
  z-index: 2;
  max-width: 800px;
  padding: 0 20px; /* keep spacing balanced */
}

.hero-content h1 {
  font-size: 3.2rem; /* larger heading */
  font-weight: 800;
  margin-bottom: 20px;
}

.hero-content p {
  font-size: 1.5rem; /* larger paragraph */
  line-height: 1.6;
  font-weight: 400;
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

    <div class="tabs">
      <button onclick="switchTab('gallery')" id="btn-gallery">🖼️ Gallery</button>
      <button onclick="switchTab('news')" id="btn-news" class="active">📰 News & Events</button>
    </div>

<!-- GALLERY SECTION -->
<section id="gallery" class="section">
  <input type="text" id="gallery-search" placeholder="Search gallery by name..." oninput="filterGallery()">

  <!-- Category Tabs -->
  <div class="tabs-cat">
    <button onclick="filterByCategory('all')" id="btn-all" class="active">All</button>
    <?php foreach (array_keys($json['gallery']) as $cat): ?>
      <button onclick="filterByCategory('<?= strtolower($cat) ?>')" id="btn-<?= strtolower($cat) ?>">
        <?= htmlspecialchars($cat) ?>
      </button>
    <?php endforeach; ?>
  </div>

  <!-- Gallery Grid -->
  <div class="grid gallery-grid" id="gallery-grid">
    <?php foreach ($json['gallery'] as $cat => $items): ?>
      <?php foreach ($items as $img):
        $path = "uploads/gallery/$img";
        if (!file_exists($path)) continue;
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
      ?>
      <div class="card"
           data-name="<?= strtolower(pathinfo($img, PATHINFO_FILENAME)) ?>"
           data-cat="<?= strtolower($cat) ?>">
        <?php if (in_array($ext, ['mp4','webm','ogg'])): ?>
          <video src="<?= $path ?>" onclick="openGalleryLightbox('<?= $path ?>')" muted></video>
        <?php else: ?>
          <img src="<?= $path ?>" onclick="openGalleryLightbox('<?= $path ?>')" />
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </div>
</section>

<script>
// Switch Tabs (Gallery / News)
function switchTab(tab) {
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.getElementById(tab).classList.add('active');
  document.querySelectorAll('.tabs button').forEach(b => b.classList.remove('active'));
  document.getElementById('btn-' + tab).classList.add('active');
}

// Filter by Category
function filterByCategory(cat) {
  const cards = document.querySelectorAll('#gallery-grid .card');
  cards.forEach(card => {
    card.style.display = (cat === 'all' || card.dataset.cat === cat) ? 'block' : 'none';
  });

  // Update active button
  document.querySelectorAll('.tabs-cat button').forEach(b => b.classList.remove('active'));
  document.getElementById('btn-' + cat).classList.add('active');
}

// Search inside Gallery
function filterGallery() {
  const q = document.getElementById('gallery-search').value.toLowerCase();
  const activeCat = document.querySelector('.tabs-cat button.active').id.replace('btn-', '');
  
  document.querySelectorAll('#gallery-grid .card').forEach(card => {
    const matchText = card.dataset.name.includes(q);
    const matchCat = (activeCat === 'all' || card.dataset.cat === activeCat);
    card.style.display = (matchText && matchCat) ? 'block' : 'none';
  });
}
</script>

<!-- GALLERY LIGHTBOX -->
<div class="lightbox" id="gallery-lightbox">
  <div class="lightbox-content" id="gallery-lightbox-content">
    <img id="lightbox-logo" src="assets/logo.png" alt="Logo">
  </div>
</div>

<style>
  /* Gallery Lightbox */
  .lightbox {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.85);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 10000;
    cursor: pointer;
  }
  .lightbox-content {
    position: relative;
    display: inline-block;
  }
  .lightbox-content img {
    max-width: 75vw;
    max-height: 75vh;
    border-radius: 10px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.5);
  }
  #lightbox-logo {
    position: absolute;
    top: 12px;
    left: 12px;
    width: 60px;
    opacity: 0.9;
    pointer-events: none;
  }
</style>

<script>
function openGalleryLightbox(src) {
  const ext = src.split('.').pop().toLowerCase();
  if (['mp4','webm','ogg'].includes(ext)) return; // skip videos

  const content = document.getElementById('gallery-lightbox-content');
  const logo = document.getElementById('lightbox-logo');
  content.innerHTML = `<img src="${src}" alt="Preview">`;
  content.appendChild(logo); 
  document.getElementById('gallery-lightbox').style.display = 'flex';
}
document.getElementById('gallery-lightbox').addEventListener('click', function() {
  this.style.display = 'none';
  document.getElementById('gallery-lightbox-content').innerHTML = '<img id="lightbox-logo" src="assets/logo.png" alt="Logo">';
});
</script>

   
  <script>
    function switchTab(tab) {
      document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
      document.getElementById(tab).classList.add('active');
      document.querySelectorAll('.tabs button').forEach(b => b.classList.remove('active'));
      document.getElementById('btn-' + tab).classList.add('active');
    }

    function filterByCategory(cat) {
  const cards = document.querySelectorAll('#gallery-grid .card');
  
  cards.forEach(card => {
    if (cat === 'all' || card.dataset.cat === cat) {
      card.style.display = 'block';
    } else {
      card.style.display = 'none';
    }
  });

  // Update active button
  document.querySelectorAll('.tabs-cat button').forEach(b => b.classList.remove('active'));
  document.getElementById('btn-' + cat).classList.add('active');
}

function filterGallery() {
  const q = document.getElementById('gallery-search').value.toLowerCase();
  const activeCat = document.querySelector('.tabs-cat button.active').id.replace('btn-', '');
  
  document.querySelectorAll('#gallery-grid .card').forEach(card => {
    const matchText = card.dataset.name.includes(q) || card.dataset.cat.includes(q);
    const matchCat = activeCat === 'all' || card.dataset.cat === activeCat;
    card.style.display = (matchText && matchCat) ? 'block' : 'none';
  });
}

  // Update active button
  document.querySelectorAll('.tabs-cat button').forEach(b => b.classList.remove('active'));
  document.getElementById('btn' + tabId).classList.add('active');
}

    function openLightbox(src) {
      const ext = src.split('.').pop().toLowerCase();
      const isVid = ['mp4','webm','ogg'].includes(ext);
      document.getElementById('lightbox-content').innerHTML = isVid
        ? `<video src="${src}" controls autoplay></video>`
        : `<img src="${src}" alt="Preview">`;
      document.getElementById('lightbox').style.display = 'flex';
    }

    function closeLightbox() {
      document.getElementById('lightbox').style.display = 'none';
      document.getElementById('lightbox-content').innerHTML = '';
    }

    function filterGallery() {
      const q = document.getElementById('gallery-search').value.toLowerCase();
      document.querySelectorAll('.gallery-tab.active .card').forEach(card => {
        const name = card.dataset.name;
        const cat = card.dataset.cat;
        card.style.display = name.includes(q) || cat.includes(q) ? 'block' : 'none';
      });
    }
  </script>

<!-- NEWS SECTION -->
<section id="news" class="section active">
  <div class="grid" id="news-container">
    <?php foreach (array_slice($json['news'], 0, 9) as $n):
      $img = file_exists("uploads/news/{$n['file']}") ? "uploads/news/{$n['file']}" : "assets/default-news.jpg"; ?>
      <div class="card"
        onclick="openUniversalModal('news', {
          img: '<?= $img ?>',
          title: '<?= htmlspecialchars(addslashes($n['title'])) ?>',
          date: '<?= date('d M Y', strtotime($n['date'])) ?>',
          desc: '<?= htmlspecialchars(addslashes($n['description'])) ?>'
        })"
      >
        <img src="<?= $img ?>" alt="News">
        <div class="content">
          <h2><?= htmlspecialchars($n['title']) ?></h2>
          <div class="meta">📅 <?= date('d M Y', strtotime($n['date'])) ?></div>
          <p><?= nl2br(htmlspecialchars(substr($n['description'], 0, 200))) ?>...</p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- UNIVERSAL MODAL -->
<div id="universal-modal" class="fixed inset-0 bg-black bg-opacity-70 hidden flex items-center justify-center z-50">
  <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full mx-4 relative p-6 overflow-y-auto max-h-[85vh] transform transition-all scale-95" id="universal-modal-box">
    <!-- Close button -->
    <button onclick="closeUniversalModal()" 
            class="absolute top-3 right-3 text-gray-600 hover:text-red-500 text-3xl font-bold">
      &times;
    </button>
    <!-- Dynamic Content -->
    <div id="universal-modal-content" class="text-center"></div>
  </div>
</div>

<script>
function switchTab(tab) {
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.getElementById(tab).classList.add('active');
  document.querySelectorAll('.tabs button').forEach(b => b.classList.remove('active'));
  document.getElementById('btn-' + tab).classList.add('active');
}

function switchGallery(tabId) {
  document.querySelectorAll('.gallery-tab').forEach(g => g.classList.remove('active'));
  document.getElementById(tabId).classList.add('active');
  document.querySelectorAll('.tabs-cat button').forEach(b => b.classList.remove('active'));
  document.getElementById('btn' + tabId).classList.add('active');
}

function filterGallery() {
  const q = document.getElementById('gallery-search').value.toLowerCase();
  document.querySelectorAll('.gallery-tab.active .card').forEach(card => {
    const name = card.dataset.name;
    const cat = card.dataset.cat;
    card.style.display = name.includes(q) || cat.includes(q) ? 'block' : 'none';
  });
}

function openUniversalModal(type, data) {
  const box = document.getElementById("universal-modal-box");
  const content = document.getElementById("universal-modal-content");

  if (type === "gallery") {
    const ext = data.src.split('.').pop().toLowerCase();
    if (["mp4","webm","ogg"].includes(ext)) {
      content.innerHTML = `<video src="${data.src}" controls autoplay class="max-h-[75vh] mx-auto rounded"></video>`;
    } else {
      content.innerHTML = `<img src="${data.src}" alt="Gallery Image" class="max-h-[75vh] mx-auto rounded shadow">`;
    }
  }

  if (type === "news") {
    content.innerHTML = `
      <img src="${data.img}" alt="News Image" class="news-img">
      <h1>${data.title}</h1>
      <span class="news-date">📅 ${data.date}</span>
      <h3>${data.desc}</h3>
    `;
  }

  document.getElementById("universal-modal").classList.remove("hidden");
  box.classList.remove("scale-95");
  box.classList.add("scale-100");
}

function closeUniversalModal() {
  const box = document.getElementById("universal-modal-box");
  box.classList.remove("scale-100");
  box.classList.add("scale-95");
  setTimeout(() => {
    document.getElementById("universal-modal").classList.add("hidden");
    document.getElementById("universal-modal-content").innerHTML = "";
  }, 150);
}

document.getElementById("universal-modal").addEventListener("click", (e) => {
  if (e.target.id === "universal-modal") closeUniversalModal();
});
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>

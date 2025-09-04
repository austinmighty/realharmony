<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Real Harmony International School</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#B8033D" />
  <meta name="description" content="Real Harmony International School: Where Excellence Begins.">
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="style/main.css" />

</head>
<body class="relative overflow-x-hidden">
  <div class="page-wrapper">
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section Wrapper -->
<div class="hero-container">
  <!-- Dynamic Background Media Section inside hero -->
  <div id="heroMedia" class="absolute inset-0 z-0 overflow-hidden">
    <?php
      $mediaDir = 'uploads/hero-media/';
      $heroJsonFile = 'data/static-content.json';
      $heroItems = [];

      if (file_exists($heroJsonFile)) {
        $data = json_decode(file_get_contents($heroJsonFile), true);
        $heroItems = $data['hero_media'] ?? [];
      }

      if (empty($heroItems)) {
        echo "
        <div class='media-slide active overflow-hidden relative w-full h-full'>
        <img src='assets/hero-image.jpg' class='w-full h-full fallback-zoom' alt='Fallback Hero'>
        <div class='absolute inset-0 bg-black bg-opacity-30'></div>
        <div class='absolute bottom-10 left-6 text-2xl font-bold drop-shadow-lg golden-caption z-10'>
          Real Harmony International School — Gateway to Success
        </div>
      </div>
      
        ";
      }
       else {
        foreach ($heroItems as $i => $item) {
          $file = $item['file'];
          $caption = htmlspecialchars($item['caption'] ?? '');
          $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
          $active = $i === 0 ? 'active' : '';
          if ($ext === 'mp4') {
            echo "<video src='{$mediaDir}{$file}' class='media-slide $active' muted playsinline></video>";
          } else {
            echo "<img src='{$mediaDir}{$file}' class='media-slide $active' alt='Hero Media'>";
          }
          echo "<div class='absolute bottom-10 left-6 text-white text-xl font-semibold drop-shadow-md z-10'>{$caption}</div>";
        }
      }
    ?>
  </div>

  <!-- Hero Section Content -->
  <section class="hero-content text-white px-4 md:px-12">
  <h1 class="text-4xl md:text-6xl font-extrabold mb-4 drop-shadow-lg">
    🌍 Real Harmony <br class="hidden sm:inline"> International School
  </h1>
  <p class="text-lg md:text-2xl text-white/90 mb-6">
    Raising world-class leaders through <span class="font-semibold">academic brilliance</span>,<br class="hidden sm:inline"> global values & digital innovation.
  </p>
  <a href="academics-admissions.php#admissions" class="btn-primary inline-block">
    🎓 Enroll Today
  </a>
</section>

</div>

<!-- Rest of your content remains untouched -->
<!-- Announcements -->
<?php
$json = json_decode(file_get_contents('data/static-content.json'), true);
$announcements = $json['announcements'] ?? [];
?>
<section class="bg-yellow-300 py-3 overflow-hidden">
  <div class="animate-marquee px-6 text-gray-800 font-medium text-sm sm:text-base">
  <?php foreach ($announcements as $a): ?>
  <?php if (is_array($a) && isset($a['message'], $a['created_at'])): ?>
    <span class='mx-6'>📢 <?= date('M d', strtotime($a['created_at'])) ?> — <?= htmlspecialchars($a['message']) ?></span>
  <?php endif; ?>
<?php endforeach; ?>

  </div>
</section>

  <!-- Why Choose Us -->
<section class="py-20 bg-white bg-opacity-95 text-center" id="why">
  <h2 class="text-4xl font-bold text-red-700 mb-12">💡 Why Choose Real Harmony?</h2>
  <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-8 px-6 max-w-7xl mx-auto">
    <?php
      $why = [
        [
          'Academic Excellence',
          'At Real Harmony, education is not just about passing exams — it’s about raising leaders who think critically, solve problems creatively, and excel globally. 
           Our rigorous curriculum blends international standards with local relevance, ensuring that every student not only shines in WAEC, NECO, JAMB, IGCSE, and beyond, 
           but also builds a foundation for lifelong learning and leadership.'
        ],
        [
          'Moral & Spiritual Growth',
          'We believe true education goes beyond the classroom. Character is at the heart of Real Harmony. 
           We instill values of honesty, godliness, service, and responsibility — guiding our students to live with integrity 
           and make meaningful impact in their communities. Education here transforms both the mind and the heart.'
        ],
        [
          'Modern Facilities',
          'Learning thrives in the right environment. Our classrooms are modern, spacious, and interactive. 
           Our science and computer labs are equipped with the latest tools. Our digital e-library opens doors to knowledge beyond borders. 
           From sports arenas to creative art spaces, every facility is designed to inspire curiosity, innovation, and excellence.'
        ],
        [
          'Personalized Learning',
          'We know every child is unique. At Real Harmony, teachers don’t just teach — they mentor, guide, and walk with each student on their journey. 
           With small class sizes, individual attention, and personalized academic support, no child is left behind. 
           Every talent is discovered, nurtured, and given the room to blossom.'
        ],
        [
          'Global Outlook, Local Roots',
          'Our vision is to raise global citizens with strong local values. We prepare our students for the future with international exposure, 
           digital literacy, and cross-cultural awareness — while ensuring they remain deeply rooted in the virtues of African culture and family values.'
        ],
        [
          'Community & Family Spirit',
          'Real Harmony is more than a school — it is a family. Parents, teachers, and students form a close-knit community where 
           every child feels loved, valued, and supported. We celebrate together, we grow together, and we succeed together — in harmony.'
        ],
      ];

      foreach($why as [$t,$d]){
        echo "
          <div class='bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition duration-300'>
            <h3 class='text-2xl font-semibold text-blue-700 mb-4'>$t</h3>
            <p class='text-gray-700 leading-relaxed text-justify'>$d</p>
          </div>";
      }
    ?>
  </div>
</section>

  <!-- News Section -->
  <?php $news = $json['news'] ?? []; ?>
<section class="py-12 bg-red-50 text-center" id="news">
  <h2 class="text-2xl font-bold text-red-700 mb-6">🗞️ Latest News & Events</h2>
  <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6 px-6 max-w-7xl mx-auto">
    <?php foreach ($news as $item): 
      $title = htmlspecialchars($item['title']);
      $desc = htmlspecialchars(substr($item['description'], 0, 80)) . '...';
      $img = file_exists("uploads/news/{$item['file']}") ? "uploads/news/{$item['file']}" : "assets/default-news.jpg";
    ?>
    <div class='bg-white rounded shadow hover:shadow-md transition p-4 text-left'>
      <img src='<?= $img ?>' class='rounded mb-3 w-full h-40 object-cover hover:scale-105 transform transition duration-300'>
      <h4 class='text-lg font-bold text-red-800 mb-1'><?= $title ?></h4>
      <p class='text-sm text-gray-700 mb-2'><?= $desc ?></p>
      <span class='text-xs text-gray-500 italic'><?= date('M j, Y', strtotime($item['date'])) ?></span>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="mt-6">
    <a href="media-hub.php#news" class="bg-red-600 text-white px-6 py-2 rounded hover:bg-red-700">View All News</a>
  </div>
</section>

  <!-- Gallery Section -->
<?php $gallery = $json['gallery'] ?? []; ?>
<section class="py-12 bg-blue-50 text-center" id="gallery">
  <h2 class="text-2xl font-bold text-blue-800 mb-6">🖼️ School Gallery</h2>

  <!-- Tab buttons -->
  <div class="flex justify-center flex-wrap gap-2 mb-6">
    <?php $categories = array_keys($gallery); ?>
    <?php foreach($categories as $i => $cat): ?>
      <button onclick="switchGalleryTab('tab<?= $i ?>')" id="btnTab<?= $i ?>"
        class="px-4 py-2 text-sm font-semibold rounded border border-blue-400 text-blue-700 bg-white hover:bg-blue-100 transition">
        <?= $cat ?>
      </button>
    <?php endforeach; ?>
  </div>

  <!-- Tab Contents -->
  <div class="max-w-7xl mx-auto px-4">
    <?php foreach($gallery as $cat => $images): ?>
      <?php 
        // latest 20 images only
        $images = array_slice(array_reverse($images), 0, 20); 
      ?>
      <div id="tab<?= array_search($cat, $categories) ?>" class="gallery-tab <?= $cat !== $categories[0] ? 'hidden' : '' ?>">
        <div class="relative overflow-hidden">
          <div class="flex gap-4 animate-scroll">
            <?php foreach ($images as $img): 
              $path = "uploads/gallery/$img";
              if (!file_exists($path)) continue;
            ?>
              <div class="min-w-[180px] h-40 overflow-hidden rounded-lg shadow hover:shadow-xl transition">
                <img src="<?= $path ?>" alt="<?= $cat ?>" 
                  class="w-full h-full object-cover transform hover:scale-105 hover:brightness-90 transition duration-300">
              </div>
            <?php endforeach; ?>
            <!-- duplicate for seamless loop -->
            <?php foreach ($images as $img): 
              $path = "uploads/gallery/$img";
              if (!file_exists($path)) continue;
            ?>
              <div class="min-w-[180px] h-40 overflow-hidden rounded-lg shadow">
                <img src="<?= $path ?>" alt="<?= $cat ?>" class="w-full h-full object-cover">
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="mt-6">
    <a href="media-hub.php#gallery" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">View Full Gallery</a>
  </div>
</section>

<style>
@keyframes scrollX {
  0% { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}
.animate-scroll {
  display: flex;
  animation: scrollX 15s linear infinite; /* was 40s, now faster */
  width: max-content;
}
</style>

<script>
function switchGalleryTab(tabId) {
  document.querySelectorAll('.gallery-tab').forEach(el => el.classList.add('hidden'));
  document.getElementById(tabId).classList.remove('hidden');
}
</script>

<!-- Testimonials -->
<?php
$dataFile = __DIR__ . '/data/static-content.json'; // C:\laragon\www\realharmony\data\static-content.json
$json = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];
$testimonials = $json['testimonials'] ?? [];
?>

<section class="py-12 bg-white bg-opacity-95 text-center" id="testimonials">
  <h2 class="text-2xl font-bold text-green-700 mb-6">💬 Testimonials</h2>

  <div class="grid md:grid-cols-2 gap-6 px-6 max-w-5xl mx-auto">
    <?php if (!empty($testimonials)): ?>
      <?php foreach ($testimonials as $t): 
        $name = isset($t['name']) ? $t['name'] : ($t['author'] ?? 'Anonymous');
        $message = $t['message'] ?? '';
      ?>
        <div class="bg-white p-6 shadow rounded">
          <p>"<?= htmlspecialchars($message) ?>"</p>
          <h4 class="mt-4 font-semibold text-blue-700">— <?= htmlspecialchars($name) ?></h4>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-gray-500">No testimonials available yet.</p>
    <?php endif; ?>
  </div>
</section>

  <?php
$dataFile = __DIR__.'/data/static-content.json';
$json = file_exists($dataFile) ? json_decode(file_get_contents($dataFile),true) : [];
$spotlightGroups = $json['spotlights'] ?? [];

function renderCard($name,$desc,$img){
    // Fix path: prepend uploads/spotlight if not already absolute
    $imgPath = (strpos($img, 'http') === 0 || strpos($img, '/uploads/') === 0) 
        ? $img 
        : 'uploads/spotlight/' . ltrim($img, '/');

    return "<div onclick=\"openModal('$imgPath','".htmlspecialchars($name)."','".htmlspecialchars($desc)."')\" 
                class='cursor-pointer bg-white border border-yellow-300 p-4 rounded-lg shadow-lg hover:shadow-2xl transform hover:scale-105 transition duration-300'>
        <img src='$imgPath' alt='".htmlspecialchars($name)."' 
             class='w-24 h-24 mx-auto rounded-full object-cover shadow mb-3 border-4 border-yellow-200'>
        <h4 class='text-lg font-semibold text-yellow-800'>".htmlspecialchars($name)."</h4>
        <p class='text-sm text-gray-600'>".htmlspecialchars($desc)."</p>
    </div>";
}
?>

<section id="spotlights" class="py-16 bg-gradient-to-br from-yellow-50 via-yellow-100 to-white text-center">
  <h2 class="text-3xl font-bold text-yellow-900 mb-8">🌟 Spotlights</h2>
  <div class="max-w-7xl mx-auto px-4">
    <div id="groups" class="relative space-y-12">
      <?php $gi=0; foreach($spotlightGroups as $category=>$entries): ?>
        <div class="group-container <?php echo $gi>0?'hidden':'' ?>">
          <h3 class="text-xl font-bold text-yellow-700 mb-4 text-left">
            <?php echo htmlspecialchars($category) ?>
          </h3>
          <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
            <?php foreach($entries as $e){
                echo renderCard($e['name'],$e['description'],$e['image']);
            } ?>
          </div>
        </div>
      <?php $gi++; endforeach; ?>
    </div>
    <?php if(count($spotlightGroups)>1): ?>
      <button id="groupNext" class="mt-8 bg-yellow-600 text-white px-6 py-2 rounded hover:bg-yellow-700 transition">
        Next Spotlight
      </button>
    <?php endif; ?>
  </div>
</section>

<!-- Modal -->
<div id="spotlightModal" 
     class="fixed inset-0 bg-black bg-opacity-80 hidden items-center justify-center z-50">
  <div class="bg-gradient-to-br from-yellow-100 via-white to-yellow-50 rounded-xl p-6 
              w-11/12 max-w-3xl shadow-2xl relative text-center"> <!-- bigger modal box -->
    <button onclick="closeModal()" class="absolute top-2 right-4 text-red-700 text-3xl">&times;</button>
    
    <!-- Logo stays the same -->
    <img src="assets/logo.png" class="w-16 mx-auto mb-3"/>
    
    <!-- Spotlight image made bigger -->
    <img id="modalImg" 
         class="w-64 h-64 md:w-80 md:h-80 rounded-full mx-auto shadow-md 
                border-4 border-yellow-300 mb-4 object-cover"/>
    
    <h3 id="modalName" class="text-2xl font-bold text-yellow-800"></h3>
    <p id="modalDesc" class="text-gray-700 mt-2 text-base"></p>
  </div>
</div>

<script>
let currentGroup=0;
const groups=document.querySelectorAll('#groups .group-container');
const nextBtn=document.getElementById('groupNext');

if(nextBtn){
  nextBtn.addEventListener('click',()=>{
    groups[currentGroup].classList.add('hidden');
    currentGroup=(currentGroup+1)%groups.length;
    groups[currentGroup].classList.remove('hidden');
  });
}

function openModal(img,name,desc){
  document.getElementById('modalImg').src=img;
  document.getElementById('modalName').textContent=name;
  document.getElementById('modalDesc').textContent=desc;
  document.getElementById('spotlightModal').classList.remove('hidden');
  document.getElementById('spotlightModal').classList.add('flex');
}
function closeModal(){
  document.getElementById('spotlightModal').classList.remove('flex');
  document.getElementById('spotlightModal').classList.add('hidden');
}
</script>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const media = document.querySelectorAll(".media-slide");
    let current = 0;

    const playNext = () => {
      media[current].classList.remove("active");
      if (media[current].tagName === 'VIDEO') media[current].pause();
      current = (current + 1) % media.length;
      media[current].classList.add("active");
      if (media[current].tagName === 'VIDEO') {
        media[current].currentTime = 0;
        media[current].play();
        media[current].muted = true;
      }
    };

    if (media.length > 0) {
      if (media[current].tagName === 'VIDEO') {
        media[current].play();
        media[current].muted = true;
      }
      setInterval(playNext, 7000); // Change every 7 seconds no matter the type
    }
  });
</script>
   <?php include 'includes/footer.php'; ?>
  </div>
</body>

</html>
<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db_connection.php';

$uploadsDir = __DIR__ . '/../uploads';
$dataFile = __DIR__ . '/../data/static-content.json';
$adminName = $_SESSION['admin_name'] ?? 'Admin';

// ✅ Ensure all needed directories exist
$folders = ['spotlight', 'news', 'gallery', 'hero-media', 'timetables'];
foreach ($folders as $folder) {
    @mkdir("$uploadsDir/$folder", 0777, true);
}
@mkdir(dirname($dataFile), 0777, true);

// ✅ Load static content JSON or initialize
$json = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];
if (!is_array($json)) $json = [];

// ✅ Merge with default structure to ensure completeness
$json += [
    'announcements' => [],
    'news' => [],
    'gallery' => [
        'Academics' => [],
        'Sports' => [],
        'Events' => [],
        'Facilities' => [],
        'Excursion' => []
    ],
    'spotlights' => [
        'Best Students' => [],
        'Prefects' => [],
        'Alumni' => []
    ],
    'testimonials' => [],
    'hero_media' => [],
    'timetables' => []
];

// ✅ Pull quick stats
$studentCount = $conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()['total'] ?? 0;
$teacherCount = $conn->query("SELECT COUNT(*) AS total FROM teachers")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <title>Admin Dashboard – Real Harmony</title>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet"/>
</head>
<body class="bg-gray-50 text-gray-800">

<?php include 'includes/admin-dashboard-header.php'; ?>

<header class="bg-red-700 text-white p-4 flex justify-between items-center shadow">
  <h1 class="text-xl font-semibold">🎓 Real Harmony Admin Dashboard</h1>
  <div>
    Welcome, <strong><?= htmlspecialchars($adminName) ?></strong>
  
  </div>
</header>

<main class="max-w-7xl mx-auto p-4 space-y-10">

  <?php if(isset($_GET['success'])): ?>
    <div class="p-3 bg-green-100 text-green-700 rounded">✅ Update successful.</div>
  <?php elseif(isset($_GET['deleted'])): ?>
    <div class="p-3 bg-yellow-100 text-yellow-700 rounded">🗑️ Content deleted.</div>
  <?php endif; ?>

  <!-- Stats -->
  <section class="grid md:grid-cols-3 gap-6">
    <?php foreach(['👨‍🎓 Students'=>$studentCount,'👩‍🏫 Teachers'=>$teacherCount,'📰 News Items'=>count($json['news'])] as $label=>$count): ?>
      <div class="bg-white shadow p-5 text-center rounded">
        <h2 class="text-lg font-semibold"><?= $label ?></h2>
        <p class="text-3xl text-red-700 font-bold"><?= $count ?></p>
      </div>
    <?php endforeach; ?>
  </section>

  <section class="grid md:grid-cols-3 gap-4">
    <a href="students/student-registration.php" class="bg-green-600 hover:bg-green-700 text-white p-4 rounded shadow text-center">➕ Register Student</a>
    <a href="teachers/teacher-registration.php" class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded shadow text-center">➕ Register Teacher</a>
    <a href="admin-result-dashboard.php" class="bg-yellow-600 hover:bg-yellow-700 text-white p-4 rounded shadow text-center">📋 Manage Results</a>
  </section>

  <!-- Announcements -->
  <section class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold text-purple-700 mb-4">📢 Announcements</h2>
    <form method="POST" action="update-content.php" class="space-y-4">
  <input type="hidden" name="type" value="announcement">
      <textarea name="announcement" rows="2" required class="w-full border px-2 py-1 rounded"></textarea>
      <button class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded">Save</button>
    </form>
    <ul class="mt-4 space-y-2">
      <?php foreach(array_reverse($json['announcements']) as $i=>$a): ?>
        <li class="flex items-center space-x-2">
          <form method="POST" action="update-content.php" class="flex-grow flex space-x-2">
            <input type="hidden" name="edit_type" value="announcement">
            <input type="hidden" name="index" value="<?= $i ?>">
            <input type="text" name="message" value="<?= htmlspecialchars($a['message']) ?>" class="border px-2 py-1 rounded flex-grow">
            <button class="text-blue-600">✏️</button>
          </form>
          <form method="POST" action="delete-content.php" onsubmit="return confirm('Delete this announcement?');">
            <input type="hidden" name="type" value="announcements">
            <input type="hidden" name="index" value="<?= $i ?>">
            <button class="text-red-600">🗑️</button>
          </form>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <!-- News -->
  <section class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">📰 News Management</h2>
    <?php foreach($json['news'] as $i=>$n): ?>
    <div class="flex flex-col md:flex-row gap-2 items-start mb-3">
      <form method="POST" action="update-content.php" class="flex-grow flex gap-2">
        <input type="hidden" name="edit_type" value="news">
        <input type="hidden" name="index" value="<?= $i ?>">
        <input type="text" name="title" value="<?= htmlspecialchars($n['title']) ?>" placeholder="Title" class="border px-2 py-1 rounded flex-grow">
        <input type="text" name="description" value="<?= htmlspecialchars($n['description']) ?>" placeholder="Description" class="border px-2 py-1 rounded flex-grow">
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">Update</button>
      </form>
      <form method="POST" action="delete-content.php" onsubmit="return confirm('Delete this news?');">
        <input type="hidden" name="type" value="news">
        <input type="hidden" name="index" value="<?= $i ?>">
        <button class="text-red-600">🗑️</button>
      </form>
    </div>
    <?php endforeach; ?>
    <!-- Add News -->
    <form method="POST" action="update-content.php" enctype="multipart/form-data" class="mt-4 flex flex-col sm:flex-row gap-2 items-start">
      <input type="hidden" name="type" value="add_news">
      <input type="text" name="title" placeholder="Title" class="border px-2 py-1 rounded flex-grow">
      <input type="text" name="description" placeholder="Description" class="border px-2 py-1 rounded flex-grow">
      <input type="file" name="image" accept="image/*" class="border px-2 py-1 rounded">
      <button class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded">Add News</button>
    </form>
  </section>

  <!-- Gallery -->
  <section class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">🖼️ Gallery Management</h2>
    <?php foreach($json['gallery'] as $cat=>$imgs): ?>
    <h3 class="font-semibold mb-2"><?= htmlspecialchars($cat) ?></h3>
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4 mb-4">
      <?php foreach($imgs as $i=>$img): ?>
      <div class="bg-gray-50 p-3 rounded shadow-sm flex flex-col">
        <img src="../uploads/gallery/<?= htmlspecialchars($img) ?>" class="w-full h-32 object-cover rounded mb-2"/>
        <form method="POST" action="update-content.php" enctype="multipart/form-data" class="flex items-center gap-2">
          <input type="hidden" name="edit_type" value="gallery">
          <input type="hidden" name="category" value="<?= htmlspecialchars($cat) ?>">
          <input type="hidden" name="index" value="<?= $i ?>">
          <input type="file" name="new_image" accept="image/*" class="text-sm">
          <button class="bg-blue-600 text-white px-2 py-1 rounded">Update</button>
          <form method="POST" action="delete-content.php" onsubmit="return confirm('Delete image?');">
            <input type="hidden" name="type" value="gallery">
            <input type="hidden" name="category" value="<?= htmlspecialchars($cat) ?>">
            <input type="hidden" name="index" value="<?= $i ?>">
            <button class="text-red-600">🗑️</button>
          </form>
        </form>
      </div>
      <?php endforeach; ?>
    </div>
    <!-- Add Image -->
    <form method="POST" action="update-content.php" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2 mb-8">
      <input type="hidden" name="type" value="add_gallery">
      <select name="category" class="border px-2 py-1 rounded">
        <?php foreach(array_keys($json['gallery']) as $cat): ?>
        <option><?= htmlspecialchars($cat) ?></option>
        <?php endforeach; ?>
      </select>
      <input type="file" name="image" accept="image/*" class="border px-2 py-1 rounded">
      <button class="bg-green-600 text-white px-3 py-1 rounded">Add Image</button>
    </form>
    <?php endforeach; ?>
  </section>

  <!-- Spotlights -->
  <section class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">🌟 Spotlight Management</h2>
    <?php foreach($json['spotlights'] as $cat=>$entries): ?>
    <h3 class="font-semibold mb-2"><?= htmlspecialchars($cat) ?></h3>
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4 mb-4">
      <?php foreach($entries as $i=>$e): ?>
      <div class="bg-yellow-50 p-3 rounded shadow-sm flex flex-col items-center">
        <img src="../uploads/spotlight/<?= htmlspecialchars($e['image']) ?>" class="w-20 h-20 rounded-full mb-2"/>
        <p class="font-semibold"><?= htmlspecialchars($e['name']) ?></p>
        <p class="text-sm text-gray-600 mb-2"><?= htmlspecialchars($e['description']) ?></p>
        <form method="POST" action="update-content.php" enctype="multipart/form-data" class="flex flex-col items-center gap-2">
          <input type="hidden" name="edit_type" value="spotlight">
          <input type="hidden" name="category" value="<?= htmlspecialchars($cat) ?>">
          <input type="hidden" name="index" value="<?= $i ?>">
          <input type="file" name="new_image" accept="image/*" class="text-sm">
          <input type="text" name="name" value="<?= htmlspecialchars($e['name']) ?>" placeholder="Name" class="border px-2 py-1 rounded w-full">
          <input type="text" name="description" value="<?= htmlspecialchars($e['description']) ?>" placeholder="Description" class="border px-2 py-1 rounded w-full">
          <button class="bg-blue-600 text-white px-3 py-1 rounded">Update</button>
          <form method="POST" action="delete-content.php" onsubmit="return confirm('Delete spotlight?');">
            <input type="hidden" name="type" value="spotlights">
            <input type="hidden" name="category" value="<?= htmlspecialchars($cat) ?>">
            <input type="hidden" name="index" value="<?= $i ?>">
            <button class="text-red-600">🗑️</button>
          </form>
        </form>
      </div>
      <?php endforeach; ?>
    </div>
    <!-- Add Spotlight -->
    <form method="POST" action="update-content.php" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-2">
      <input type="hidden" name="type" value="add_spotlight">
      <select name="category" class="border px-2 py-1 rounded">
        <?php foreach(array_keys($json['spotlights']) as $cat): ?>
        <option><?= htmlspecialchars($cat) ?></option>
        <?php endforeach;?>
      </select>
      <input type="file" name="image" accept="image/*" class="border px-2 py-1 rounded">
      <input type="text" name="name" placeholder="Name" class="border px-2 py-1 rounded">
      <input type="text" name="description" placeholder="Description" class="border px-2 py-1 rounded">
      <button class="col-span-full bg-green-600 text-white px-3 py-1 rounded mt-2">Add Spotlight</button>
    </form>
    <?php endforeach; ?>
  </section>

  <!-- Testimonials -->
  <section class="bg-white p-6 rounded shadow mb-10">
    <h2 class="text-xl font-bold mb-4">🗣️ Testimonials</h2>
    <?php foreach($json['testimonials'] as $i=>$t): ?>
    <form method="POST" action="update-content.php" class="bg-green-50 p-4 rounded shadow-sm mb-3">
      <input type="hidden" name="edit_type" value="testimonial">
      <input type="hidden" name="index" value="<?= $i ?>">
      <input type="text" name="name" value="<?= htmlspecialchars($t['name']) ?>" placeholder="Name" class="border px-2 py-1 rounded w-full mb-2">
      <textarea name="message" placeholder="Message" class="border px-2 py-1 rounded w-full mb-2"><?= htmlspecialchars($t['message']) ?></textarea>
      <div class="flex justify-between">
        <button class="bg-blue-600 text-white px-3 py-1 rounded">Update</button>
        <form method="POST" action="delete-content.php" onsubmit="return confirm('Delete testimonial?');">
          <input type="hidden" name="type" value="testimonials">
          <input type="hidden" name="index" value="<?= $i ?>">
          <button class="text-red-600">🗑️</button>
        </form>
      </div>
    </form>
    <?php endforeach; ?>
    <!-- Add Testimonial -->
    <form method="POST" action="update-content.php" class="flex flex-col gap-2">
      <input type="hidden" name="type" value="add_testimonial">
      <input type="text" name="name" placeholder="Name" class="border px-2 py-1 rounded w-full">
      <textarea name="message" placeholder="Message" class="border px-2 py-1 rounded w-full"></textarea>
      <button class="bg-green-600 text-white px-3 py-1 rounded">Add Testimonial</button>
    </form>
  </section>
  <?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_timetable'])) {
  $class = $_POST['class'];
  $file = $_FILES['timetable'];
  $uploadDir = __DIR__ . '/../uploads/timetables/';
  $jsonPath = __DIR__ . '/../data/timetables.json';

  if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

  $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
  $filename = strtolower($class) . '_timetable_' . time() . '.' . $ext;
  $filepath = $uploadDir . $filename;

  if (move_uploaded_file($file['tmp_name'], $filepath)) {
    $data = file_exists($jsonPath) ? json_decode(file_get_contents($jsonPath), true) : [];
    $data['timetables'][$class] = [
      'file' => $filename,
      'date' => date('Y-m-d')
    ];
    file_put_contents($jsonPath, json_encode($data, JSON_PRETTY_PRINT));
    $timetable_msg = "✅ Timetable uploaded for $class.";
  } else {
    $timetable_msg = "❌ Upload failed.";
  }
}
?>

<section class="card-section">
  <h2 class="section-title">📤 Upload Class Timetable</h2>

  <?php if (!empty($timetable_msg)): ?>
    <p class="meta"><?= htmlspecialchars($timetable_msg) ?></p>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="upload_timetable" value="1">
    <label>Class:</label>
    <select name="class" required>
      <option value="JSS1">JSS1</option>
      <option value="JSS2">JSS2</option>
      <option value="JSS1">JSS3</option>
      <option value="SS1">SS1</option>
      <option value="SS2">SS2</option>
      <option value="SS3">SS3</option>
      <!-- Add more as needed -->
    </select><br><br>

    <label>Select Timetable File (PDF/PNG/JPG):</label>
    <input type="file" name="timetable" accept=".pdf,.jpg,.jpeg,.png" required><br><br>

    <button type="submit">Upload Timetable</button>
  </form>
</section>
<!-- Hero Media Upload and Management -->
<section class="bg-white p-6 rounded shadow">
  <h2 class="text-xl font-bold text-red-700 mb-4">🎬 Hero Media Management (Max 5)</h2>

  <?php
$heroDir = __DIR__ . '/../uploads/hero-media/';
$heroJson = __DIR__ . '/../data/static-content.json';

if (!is_dir($heroDir)) mkdir($heroDir, 0777, true);
if (!file_exists($heroJson)) file_put_contents($heroJson, json_encode(['hero_media' => []], JSON_PRETTY_PRINT));

$allData = json_decode(file_get_contents($heroJson), true) ?? [];
$heroItems = $allData['hero_media'] ?? [];
?>

  <!-- Upload Form -->
  <?php if (count($heroItems) < 5): ?>
    <form method="POST" action="update-content.php" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-start gap-2 mb-4">
      <input type="hidden" name="type" value="add_hero_media">
      <input type="file" name="media" accept="image/*,video/mp4" required class="border px-2 py-1 rounded">
      <input type="text" name="caption" placeholder="Enter media caption (optional)" class="border px-2 py-1 rounded flex-grow">
      <button class="bg-green-600 text-white px-4 py-1 rounded">Upload Media</button>
    </form>
  <?php else: ?>
    <p class="text-sm text-red-600 mb-4">❗ Maximum of 5 hero media items reached. Please delete or edit existing items.</p>
  <?php endif; ?>

  <!-- Display & Manage Media -->
  <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
    <?php foreach ($heroItems as $i => $item):
      $path = '../uploads/hero-media/' . $item['file'];
      $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    ?>
      <div class="bg-gray-100 p-3 rounded shadow-sm">
        <?php if ($ext === 'mp4'): ?>
          <video src="<?= $path ?>" class="w-full h-40 object-cover rounded" muted autoplay loop></video>
        <?php else: ?>
          <img src="<?= $path ?>" class="w-full h-40 object-cover rounded"/>
        <?php endif; ?>

        <!-- Edit Form -->
        <form method="POST" action="update-content.php" enctype="multipart/form-data" class="mt-2 space-y-2">
          <input type="hidden" name="edit_type" value="hero_media">
          <input type="hidden" name="index" value="<?= $i ?>">
          <input type="text" name="caption" value="<?= htmlspecialchars($item['caption'] ?? '') ?>" class="w-full px-2 py-1 rounded border" placeholder="Edit caption">
          <input type="file" name="media" accept="image/*,video/mp4" class="w-full">
          <button class="bg-blue-600 text-white px-3 py-1 rounded">✏️ Update</button>
        </form>

        <!-- Delete Button -->
        <form method="POST" action="delete-content.php" onsubmit="return confirm('Delete this hero media?');" class="mt-1">
          <input type="hidden" name="type" value="hero_media">
          <input type="hidden" name="index" value="<?= $i ?>">
          <button class="text-red-600 text-sm">🗑️ Delete</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</section>
</main>

<?php include 'includes/admin-dashboard-footer.php'; ?>

</body>
</html>

<?php
session_start();

// Role protection
require_once '../includes/auth.php';
requireRole('teacher');

// DB connection (only needed for profile fetch)
require_once '../includes/db_connection.php';

// Fetch teacher profile
$teacherId = $_SESSION['teacher_id'] ?? null;
if (!$teacherId) {
    exit("❌ Session expired or invalid login.");
}

$stmt = $conn->prepare("SELECT teacherName, teacherEmail, gender, qualification, subjects, teacherClass, photo FROM teachers WHERE id = ?");
$stmt->bind_param("i", $teacherId);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();

if (!$profile) {
    exit("❌ No teacher record found.");
}

// Assign values safely
$teacherName     = $profile['teacherName'] ?? 'Teacher';
$teacherEmail    = $profile['teacherEmail'] ?? '';
$gender          = $profile['gender'] ?? '';
$qualification   = $profile['qualification'] ?? '';
$subjects        = $profile['subjects'] ?? '';
$teacherClass    = $profile['teacherClass'] ?? '';
$photo           = $profile['photo'] ?? '';

// Build photo path and validate
$photoPath = "../uploads/teachers/" . $photo;
$hasPhoto = !empty($photo) && file_exists($photoPath);

// Fetch announcements from JSON
$announcementFile = __DIR__ . '/../data/static-content.json';
$announcements = [];

if (file_exists($announcementFile)) {
    $json = json_decode(file_get_contents($announcementFile), true);
    $announcements = $json['announcements'] ?? [];
}

// Load timetable JSON
$timetablePath = __DIR__ . '/../data/timetables.json';
$timetableData = [];
$firstClass = explode(',', $teacherClass)[0] ?? '';

if (file_exists($timetablePath)) {
    $timetableJson = json_decode(file_get_contents($timetablePath), true);
    if (isset($timetableJson['timetables'][$firstClass])) {
        $timetableData = $timetableJson['timetables'][$firstClass];
    }
}
?>

<?php include 'teacher-header.php'; ?>

<style>
main { max-width: 1100px; margin: auto; padding: 1.5rem; }
.welcome-section { display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: center; margin-bottom: 2rem; }
.welcome-text { flex: 1; }
.welcome-title { font-size: 1.8rem; font-weight: bold; color: #1e40af; }
.profile-img {
  width: 80px; height: 80px; object-fit: cover; border-radius: 50%;
  border: 3px solid #3b82f6;
}
.card-grid {
  display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
  gap: 1rem; margin-bottom: 2rem;
}
.card-link {
  background: #eff6ff; color: #1e40af; padding: 1rem; border-radius: 8px;
  text-align: center; font-weight: 600; text-decoration: none; transition: 0.3s;
}
.card-link:hover { background: #dbeafe; }
.logout { background: #fee2e2; color: #b91c1c; }
.card-section { background: #f9fafb; padding: 1.2rem; border-radius: 8px; margin-bottom: 2rem; }
.section-title { font-size: 1.2rem; font-weight: bold; margin-bottom: 1rem; color: #1e293b; }
.announcement-list { list-style: disc; padding-left: 1.2rem; }
.announcement-list li { margin-bottom: 1rem; }
.meta { display: block; font-size: 0.85rem; color: #6b7280; }
.download-link {
  display: inline-block; margin-top: 0.8rem; background: #2563eb; color: white;
  padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none;
}
.download-link:hover { background: #1d4ed8; }
.empty-state { font-style: italic; color: #6b7280; }
@media (max-width: 600px) {
  .welcome-title { font-size: 1.5rem; }
}
</style>

<main>
  <!-- Welcome Section -->
  <section class="welcome-section">
    <div class="welcome-text">
      <h1 class="welcome-title">Welcome, <?= htmlspecialchars($teacherName) ?> 👋</h1>
      <p class="text-sm text-gray-600">Class: <strong><?= htmlspecialchars($teacherClass) ?></strong></p>
    </div>
    <img src="<?= $hasPhoto ? htmlspecialchars($photoPath) : '../images/default-avatar.png' ?>" alt="Profile" class="profile-img">
  </section>

  <!-- Profile Info -->
  <section id="profile" class="card-section">
    <h2 class="section-title">👤 My Profile</h2>
    <p><strong>Full Name:</strong> <?= htmlspecialchars($teacherName) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($teacherEmail) ?></p>
    <p><strong>Gender:</strong> <?= htmlspecialchars($gender) ?></p>
    <p><strong>Qualification:</strong> <?= htmlspecialchars($qualification) ?></p>
    <p><strong>Subjects:</strong> <?= nl2br(htmlspecialchars($subjects)) ?></p>
  </section>

  <!-- Quick Links -->
  <section class="card-grid">
    <a href="post-result.php" class="card-link">📝 Post Results</a>
    <a href="upload-assignment.php" class="card-link">📘 Upload Assignments</a>
    <a href="view-students.php" class="card-link">🎓 View Students</a>
    <a href="teacher-logout.php" class="card-link logout">🚪 Logout</a>
  </section>

  <!-- Announcements -->
  <section class="card-section">
    <h2 class="section-title">📢 Latest Announcements</h2>
    <?php if (!empty($announcements)): ?>
      <ul class="announcement-list">
        <?php foreach ($announcements as $a): ?>
          <?php if (isset($a['message'], $a['created_at'])): ?>
            <li>
              <?= nl2br(htmlspecialchars($a['message'])) ?>
              <span class="meta">Posted: <?= date('M d, Y', strtotime($a['created_at'])) ?></span>
            </li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="empty-state">No announcements available.</p>
    <?php endif; ?>
  </section>

  <!-- Timetable -->
  <section class="card-section">
    <h2 class="section-title">🗓️ Class Timetable</h2>
    <?php if (!empty($timetableData)): ?>
      <p class="meta">Timetable for <?= htmlspecialchars($firstClass) ?></p>
      <a href="../uploads/timetables/<?= htmlspecialchars($timetableData['file']) ?>" target="_blank" class="download-link">📥 Download Timetable</a>
      <p class="meta">Uploaded on: <?= date('M d, Y', strtotime($timetableData['date'])) ?></p>
    <?php else: ?>
      <p class="empty-state">No timetable available for your class.</p>
    <?php endif; ?>
  </section>
</main>

<?php include '../includes/footer.php'; ?>

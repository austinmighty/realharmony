<?php
session_start();

// Auth check
require_once '../includes/auth.php';
requireRole('student');

// DB only for profile
require_once '../includes/db_connection.php';

$studentId = $_SESSION['student_id'] ?? null;
$studentUsername = $_SESSION['student_username'] ?? '';
$studentClass = $_SESSION['student_class'] ?? '';
$studentName = $_SESSION['student_name'] ?? 'Student';

// Fetch student profile
$stmt = $conn->prepare("SELECT full_name, dob, gender, parent_email, phone, address, photo FROM students WHERE user_id = ?");
$stmt->bind_param("i", $studentId);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();

$fullName = $profile['full_name'] ?? $studentName;
$dob = $profile['dob'] ?? '';
$gender = $profile['gender'] ?? '';
$email = $profile['parent_email'] ?? '';
$phone = $profile['phone'] ?? '';
$address = $profile['address'] ?? '';
$photo = $profile['photo'] ?? '';
$photoPath = (!empty($photo) && file_exists("../uploads/students/$photo")) ? "../uploads/students/$photo" : "../images/default-avatar.png";

// Load announcements from JSON
$announcements = [];
$jsonPath = __DIR__ . '/../data/static-content.json';
if (file_exists($jsonPath)) {
    $json = json_decode(file_get_contents($jsonPath), true);
    $announcements = $json['announcements'] ?? [];
}

// Load timetable from JSON
$timetableData = [];
$timetablePath = __DIR__ . '/../data/timetables.json';
if (file_exists($timetablePath)) {
    $json = json_decode(file_get_contents($timetablePath), true);
    if (isset($json['timetables'][$studentClass])) {
        $timetableData = $json['timetables'][$studentClass];
    }
}
?>

<?php include 'student-header.php'; ?>

<style>
main { max-width: 1100px; margin: auto; padding: 1.5rem; }
.welcome-section { display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: center; margin-bottom: 2rem; }
.profile-img {
  width: 80px; height: 80px; object-fit: cover; border-radius: 50%;
  border: 3px solid #2563eb;
}
.card-grid {
  display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
  gap: 1rem; margin-bottom: 2rem;
}
.card-link {
  background: #ecfdf5; color: #065f46; padding: 1rem; border-radius: 8px;
  text-align: center; font-weight: 600; text-decoration: none; transition: 0.3s;
}
.card-link:hover { background: #d1fae5; }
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
</style>

<main>
  <!-- Welcome -->
  <section class="welcome-section">
    <div class="welcome-text">
      <h1 class="text-2xl font-bold text-blue-700">Welcome, <?= htmlspecialchars($fullName) ?> 👋</h1>
      <p class="text-sm text-gray-600">Class: <strong><?= htmlspecialchars($studentClass) ?></strong></p>
    </div>
    <img src="<?= htmlspecialchars($photoPath) ?>" alt="Profile" class="profile-img">
  </section>

  <!-- Profile Info -->
  <section class="card-section">
    <h2 class="section-title">👤 My Profile</h2>
    <p><strong>Full Name:</strong> <?= htmlspecialchars($fullName) ?></p>
    <p><strong>DOB:</strong> <?= htmlspecialchars($dob) ?></p>
    <p><strong>Gender:</strong> <?= htmlspecialchars($gender) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
    <p><strong>Address:</strong> <?= htmlspecialchars($address) ?></p>
    <p><strong>Username:</strong> <?= htmlspecialchars($studentUsername) ?></p>
  </section>

  <!-- Quick Links -->
  <section class="card-grid">
    <a href="student-assignments.php" class="card-link">📘 Assignments</a>
      </section>

  <!-- Announcements -->
  <section class="card-section">
    <h2 class="section-title">📢 Latest Announcements</h2>
    <?php if (!empty($announcements)): ?>
      <ul class="announcement-list">
        <?php foreach ($announcements as $a): ?>
          <?php if (isset($a['message'], $a['created_at'])): ?>
            <li>
              <?= nl2br(htmlspecialchars($a['message'])) ?><br>
              <span class="meta">Posted: <?= date('M d, Y', strtotime($a['created_at'])) ?></span>
            </li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="empty-state">No announcements at the moment.</p>
    <?php endif; ?>
  </section>

  <!-- Timetable -->
  <section class="card-section">
    <h2 class="section-title">🗓️ Class Timetable</h2>
    <?php if (!empty($timetableData)): ?>
      <p class="meta">Timetable for <strong><?= htmlspecialchars($studentClass) ?></strong></p>
      <a href="../uploads/timetables/<?= htmlspecialchars($timetableData['file']) ?>" target="_blank" class="download-link">📥 Download Timetable</a>
      <p class="meta">Uploaded on: <?= date('M d, Y', strtotime($timetableData['date'])) ?></p>
    <?php else: ?>
      <p class="empty-state">No timetable uploaded for your class yet.</p>
    <?php endif; ?>
  </section>
</main>

<?php include '../includes/footer.php'; ?>

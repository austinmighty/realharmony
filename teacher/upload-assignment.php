<?php
session_start();
if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher-login.php");
    exit();
}

require_once '../db.php';
include 'teacher-header.php';

$teacher_id = $_SESSION['teacher_id'];
$upload_msg = "";

// Subjects grouped by class logic
function getSubjectsByClass($class) {
    $jss = ["Mathematics", "English Language", "Business Studies", "Social Studies", "Basic Technology", "Agricultural Science",
        "Physical Education", "Christian Religious Studies (CRS)", "ICT", "Civic Education", "French",
        "Co-Curricular Activities (CCA)", "Music", "Security Education", "Home Economics", "History", "Igbo"];
    
    $science = ["Mathematics", "English Language", "Civic Education", "Chemistry", "Biology", "Physics", "Further Mathematics",
        "Computer Science / ICT", "Economics", "Technical Drawing", "Food and Nutrition", "Agricultural Science",
        "Geography", "Data Processing"];
    
    $arts = ["Mathematics", "English Language", "Civic Education", "Government", "Literature in English", "Christian Religious Knowledge",
        "Fine/Creative Art", "French", "Yoruba", "Igbo", "History", "ICT", "Food and Nutrition",
        "Agricultural Science", "Book Keeping", "Data Processing"];
    
    $commercial = ["Mathematics", "English Language", "Civic Education", "Financial Accounting", "Commerce",
        "Further Mathematics", "Computer Science / ICT", "Economics", "Government", "Data Processing",
        "Food and Nutrition", "Agricultural Science", "Book Keeping"];

    if (str_starts_with($class, 'JSS')) return $jss;
    if (in_array($class, ['SS1', 'SS2', 'SS3'])) {
        return array_unique(array_merge($science, $arts, $commercial));
    }
    return [];
}

$allClasses = ["JSS1", "JSS2", "JSS3", "SS1", "SS2", "SS3"];

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $class = $_POST['class'];
    $subject = $_POST['subject'];
    $deadline = $_POST['deadline'] ?? null;

    if (!empty($_FILES['assignment_file']['name'])) {
        $file = $_FILES['assignment_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];

        if (in_array($ext, $allowed)) {
            $uploadDir = "../uploads/assignments/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            $newFile = uniqid("assign_", true) . "." . $ext;
            $dest = $uploadDir . $newFile;

            if (move_uploaded_file($file['tmp_name'], $dest)) {
                $stmt = $conn->prepare("INSERT INTO assignments (teacher_id, title, description, class, subject, file_path, deadline, created_at)
                                        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
                $stmt->bind_param("issssss", $teacher_id, $title, $description, $class, $subject, $newFile, $deadline);
                if ($stmt->execute()) {
                    $upload_msg = "<p class='success'>✅ Assignment uploaded successfully.</p>";
                } else {
                    $upload_msg = "<p class='error'>❌ Database error: " . $stmt->error . "</p>";
                }
            } else {
                $upload_msg = "<p class='error'>❌ Upload failed.</p>";
            }
        } else {
            $upload_msg = "<p class='error'>❌ Invalid file type.</p>";
        }
    }
}

// Fetch uploaded assignments by this teacher
$stmt = $conn->prepare("SELECT * FROM assignments WHERE teacher_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$assignments = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Assignment</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f4f7f9; }
    main { max-width: 860px; margin: 20px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    h2, h3 { color: #004080; margin-bottom: 20px; }
    form label { display: block; font-weight: 600; margin-top: 10px; }
    input[type="text"], select, textarea, input[type="file"], input[type="date"] {
      width: 100%; padding: 10px; border-radius: 4px; border: 1px solid #ccc; margin-top: 5px; margin-bottom: 10px; box-sizing: border-box;
    }
    button {
      background: #004080; color: #fff; border: none; padding: 10px 20px; margin-top: 10px; border-radius: 4px; cursor: pointer;
    }
    button:hover { background: #003060; }
    .assignment-list li {
      background: #f0f4f8; padding: 12px; margin-bottom: 10px; border-radius: 6px;
    }
    .success { background: #dff0d8; color: #3c763d; padding: 10px; border-radius: 4px; }
    .error { background: #f2dede; color: #a94442; padding: 10px; border-radius: 4px; }
    @media (max-width: 600px) { main { padding: 15px; } }
  </style>
</head>
<body>

<main>
  <h2>📄 Upload Assignment</h2>
  <?= $upload_msg ?>

  <form method="POST" enctype="multipart/form-data">
    <label for="title">Title</label>
    <input type="text" name="title" required>

    <label for="description">Description</label>
    <textarea name="description" rows="3" required></textarea>

    <label for="class">Class</label>
    <select name="class" onchange="this.form.submit()" required>
      <option value="">-- Select Class --</option>
      <?php foreach ($allClasses as $cls): ?>
        <option value="<?= $cls ?>" <?= (isset($_POST['class']) && $_POST['class'] === $cls) ? 'selected' : '' ?>><?= $cls ?></option>
      <?php endforeach; ?>
    </select>

    <label for="subject">Subject</label>
    <select name="subject" required>
      <option value="">-- Select Subject --</option>
      <?php
        $selectedClass = $_POST['class'] ?? '';
        foreach (getSubjectsByClass($selectedClass) as $sub) {
            echo "<option value=\"$sub\">$sub</option>";
        }
      ?>
    </select>

    <label for="deadline">Deadline (optional)</label>
    <input type="date" name="deadline">

    <label for="assignment_file">Upload File</label>
    <input type="file" name="assignment_file" required>

    <button type="submit">Upload Assignment</button>
  </form>

  <h3>📚 Uploaded Assignments</h3>
  <?php if ($assignments->num_rows > 0): ?>
    <ul class="assignment-list">
      <?php while ($a = $assignments->fetch_assoc()): ?>
        <li>
          <strong><?= htmlspecialchars($a['title']) ?></strong><br>
          <?= htmlspecialchars($a['class']) ?> - <?= htmlspecialchars($a['subject']) ?><br>
          <small>Uploaded on: <?= date("F j, Y", strtotime($a['created_at'])) ?></small><br>
          <?php if (!empty($a['deadline'])): ?>
            <small>Deadline: <?= htmlspecialchars($a['deadline']) ?></small><br>
          <?php endif; ?>
          <a href="../uploads/assignments/<?= htmlspecialchars($a['file_path']) ?>" download style="color: #004080; text-decoration: underline;">⬇️ Download</a>
        </li>
      <?php endwhile; ?>
    </ul>
  <?php else: ?>
    <p class="text-gray-600">No assignments uploaded yet.</p>
  <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
</body>
</html>

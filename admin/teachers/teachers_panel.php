<?php
session_start();
include(__DIR__ . '/../../includes/db_connection.php');

// Redirect if not logged in as admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin-login.php");
    exit();
}

// 🔐 Handle password reset
if (isset($_GET['reset_id'])) {
    $reset_id = (int)$_GET['reset_id'];

    function generateRandomPassword($length = 8) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$!';
        return substr(str_shuffle($chars), 0, $length);
    }

    $newPassword = generateRandomPassword();
    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE teachers SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $hashed, $reset_id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "✅ Password reset successfully. New password: <strong>$newPassword</strong>";
    } else {
        $_SESSION['success'] = "❌ Password reset failed.";
    }

    $stmt->close();
    header("Location: teachers_panel.php");
    exit();
}

// 🗑️ Handle delete
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    $conn->query("DELETE FROM teachers WHERE id = $delete_id");
    $_SESSION['success'] = "Teacher deleted successfully.";
    header("Location: teachers_panel.php");
    exit();
}

// 💾 Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $id = (int)$_POST['edit_id'];
    $name = trim($_POST['teacherName']);
    $gender = trim($_POST['gender']);
    $subjects = trim($_POST['subjects']);
    $qualification = trim($_POST['qualification']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("UPDATE teachers SET teacherName=?, gender=?, subjects=?, qualification=?, phone=?, teacherEmail=? WHERE id=?");
    $stmt->bind_param("ssssssi", $name, $gender, $subjects, $qualification, $phone, $email, $id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['success'] = "Teacher updated successfully.";
    header("Location: teachers_panel.php");
    exit();
}

// 📄 Fetch teachers
$search = $_GET['search'] ?? '';
$subjectFilter = $_GET['subject'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$where = "WHERE 1";
if (!empty($search)) {
    $where .= " AND teacherName LIKE '%" . $conn->real_escape_string($search) . "%'";
}
if (!empty($subjectFilter)) {
    $where .= " AND subjects LIKE '%" . $conn->real_escape_string($subjectFilter) . "%'";
}

$countRes = $conn->query("SELECT COUNT(*) as total FROM teachers $where");
$total = $countRes->fetch_assoc()['total'] ?? 0;
$totalPages = ceil($total / $perPage);

$teachers = $conn->query("SELECT * FROM teachers $where ORDER BY created_at DESC LIMIT $offset, $perPage");
$subjects = $conn->query("SELECT DISTINCT subjects FROM teachers ORDER BY subjects");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Teacher Management</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; background: #eef1f4; }
    .container { padding: 20px; max-width: 1200px; margin: auto; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
    h2 { text-align: center; color: #004080; margin-bottom: 20px; }
    form, table { margin-top: 20px; }
    input, select { padding: 8px; margin-bottom: 10px; width: 100%; box-sizing: border-box; }
    button { padding: 10px 15px; background: #004080; color: white; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #002f5d; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
    th { background: #004080; color: white; }
    .pagination { text-align: center; margin-top: 20px; }
    .pagination a { padding: 6px 10px; margin: 0 2px; background: #eee; text-decoration: none; color: #333; border-radius: 4px; }
    .edit-box { background: #f4f4f4; padding: 10px; border-radius: 6px; }
    .success { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 10px; border-radius: 4px; }
    img.photo { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
    @media (max-width: 768px) {
      table, thead, tbody, th, td, tr { display: block; }
      thead { display: none; }
      td { border: none; padding-left: 50%; position: relative; }
      td:before {
        position: absolute; top: 10px; left: 10px; width: 45%; white-space: nowrap; font-weight: bold;
      }
      td:nth-of-type(1):before { content: "#"; }
      td:nth-of-type(2):before { content: "Photo"; }
      td:nth-of-type(3):before { content: "Name"; }
      td:nth-of-type(4):before { content: "Gender"; }
      td:nth-of-type(5):before { content: "Subjects"; }
      td:nth-of-type(6):before { content: "Emp. ID"; }
      td:nth-of-type(7):before { content: "Qualification"; }
      td:nth-of-type(8):before { content: "Phone"; }
      td:nth-of-type(9):before { content: "Email"; }
      td:nth-of-type(10):before { content: "Registered"; }
      td:nth-of-type(11):before { content: "Actions"; }
    }
  </style>
</head>
<body>
<?php include '../includes/admin-dashboard-header.php'; ?>
<div class="container">
  <h2>📘 Teacher Management</h2>

  <?php if (isset($_SESSION['success'])): ?>
    <div class="success"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); endif; ?>

  <form method="GET">
    <input type="text" name="search" placeholder="Search by name" value="<?= htmlspecialchars($search) ?>">
    <select name="subject">
      <option value="">Filter by Subject</option>
      <?php while($row = $subjects->fetch_assoc()): ?>
        <option value="<?= htmlspecialchars($row['subjects']) ?>" <?= $subjectFilter === $row['subjects'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($row['subjects']) ?>
        </option>
      <?php endwhile; ?>
    </select>
    <button type="submit">🔍 Search</button>
  </form>

  <table>
    <thead>
    <tr>
      <th>#</th>
      <th>Photo</th>
      <th>Name</th>
      <th>Gender</th>
      <th>Subjects</th>
      <th>Emp. ID</th>
      <th>Qualification</th>
      <th>Phone</th>
      <th>Email</th>
      <th>Registered</th>
      <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php while($t = $teachers->fetch_assoc()): ?>
      <tr>
        <td><?= $t['id'] ?></td>
        <td>
          <?php if (!empty($t['photo']) && file_exists(__DIR__ . '/../../uploads/teachers/' . $t['photo'])): ?>
            <img src="../../uploads/teachers/<?= htmlspecialchars($t['photo']) ?>" class="photo" alt="Photo">
          <?php else: ?>
            <span>No Photo</span>
          <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($t['teacherName']) ?></td>
        <td><?= $t['gender'] ?></td>
        <td><?= $t['subjects'] ?></td>
        <td><?= $t['employee_id'] ?></td>
        <td><?= $t['qualification'] ?></td>
        <td><?= $t['phone'] ?></td>
        <td><?= $t['teacherEmail'] ?></td>
        <td><?= date('Y-m-d', strtotime($t['created_at'])) ?></td>
        <td>
          <details>
            <summary>Edit</summary>
            <form method="POST" class="edit-box">
              <input type="hidden" name="edit_id" value="<?= $t['id'] ?>">
              <input type="text" name="teacherName" value="<?= htmlspecialchars($t['teacherName']) ?>" required>
              <select name="gender">
                <option value="Male" <?= $t['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $t['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
              </select>
              <input type="text" name="subjects" value="<?= $t['subjects'] ?>" required>
              <input type="text" name="qualification" value="<?= $t['qualification'] ?>">
              <input type="text" name="phone" value="<?= $t['phone'] ?>">
              <input type="email" name="email" value="<?= $t['teacherEmail'] ?>">
              <button type="submit">💾 Save</button>
            </form>
            <hr>
            <a href="?reset_id=<?= $t['id'] ?>" onclick="return confirm('Reset password for <?= $t['teacherName'] ?>?')">🔐 Reset</a> |
            <a href="?delete_id=<?= $t['id'] ?>" onclick="return confirm('Are you sure you want to delete this teacher?')">🗑️ Delete</a>
          </details>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>

  <div class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&subject=<?= urlencode($subjectFilter) ?>" class="<?= $page === $i ? 'active' : '' ?>">Page <?= $i ?></a>
    <?php endfor; ?>
  </div>
</div>
<?php include '../includes/admin-dashboard-footer.php'; ?>
</body>
</html>
<?php $conn->close(); ?>

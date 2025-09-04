<?php
session_start();
require_once __DIR__ . '/../../includes/db_connection.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin-login.php");
    exit();
}

$success = '';
$search = trim($_GET['search'] ?? '');
$class_filter = $_GET['class'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Get unique classes
$class_result = $conn->query("SELECT DISTINCT class FROM students WHERE class IS NOT NULL ORDER BY class ASC");
$classes = [];
while ($row = $class_result->fetch_assoc()) {
    $classes[] = $row['class'];
}

// Query students
$where = "1";
$params = [];
$types = '';

if ($search) {
    $where .= " AND (full_name LIKE ? OR student_id LIKE ? OR parent_email LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= 'sss';
}

if ($class_filter) {
    $where .= " AND class = ?";
    $params[] = $class_filter;
    $types .= 's';
}

$sql = "SELECT id, student_id, full_name, class, dob, gender, parent_email, phone, address, photo, username, login_password FROM students WHERE $where ORDER BY class, full_name LIMIT ? OFFSET ?";
$params[] = $perPage;
$params[] = $offset;
$types .= 'ii';

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Database</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; margin: 0; }
        .container { max-width: 1200px; margin: auto; padding: 20px; background: #fff; box-shadow: 0 0 5px #ccc; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; }
        th { background: #B8033D; color: white; text-align: left; }
        img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
        .filter-form { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
        .filter-form input, .filter-form select, .filter-form button {
            padding: 8px; font-size: 14px;
        }
        .actions a { margin-right: 5px; text-decoration: none; }
        @media (max-width: 600px) {
            table, thead, tbody, th, td, tr { display: block; }
            td:before { content: attr(data-label); font-weight: bold; display: block; }
        }
    </style>
</head>
<body>
<?php include '../includes/admin-dashboard-header.php'; ?>

<div class="container">
    <h2>📘 Student Database</h2>

    <form class="filter-form" method="GET">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search...">
        <select name="class">
            <option value="">Filter by Class</option>
            <?php foreach ($classes as $cls): ?>
                <option value="<?= htmlspecialchars($cls) ?>" <?= $cls === $class_filter ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cls) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">🔍 Filter</button>
    </form>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Reg Number</th>
                    <th>Full Name</th>
                    <th>Class</th>
                    <th>DOB</th>
                    <th>Gender</th>
                    <th>Parent Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Username</th>
                    <th>Password</th>

                </tr>
            </thead>
            <tbody>
                <?php $count = $offset + 1; while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $count++ ?></td>
                        <td><img src="../../uploads/students/<?= htmlspecialchars($row['photo'] ?? 'default.png') ?>" alt="photo"></td>
                        <?php
$reg_number = 'RHIS/' . date('y') . '/' . str_pad($row['id'], 3, '0', STR_PAD_LEFT);
?>
<td><?= htmlspecialchars($reg_number) ?></td>
<td><?= htmlspecialchars($row['full_name']) ?></td>
                        <td><?= htmlspecialchars($row['class']) ?></td>
                        <td><?= htmlspecialchars($row['dob']) ?></td>
                        <td><?= htmlspecialchars($row['gender']) ?></td>
                        <td><?= htmlspecialchars($row['parent_email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['address']) ?></td>
                        <td><?= htmlspecialchars($row['username'] ?? '') ?></td>
<td><?= htmlspecialchars($row['login_password'] ?? '') ?></td>

                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="color: red;">No students found.</p>
    <?php endif; ?>
</div>

<?php include '../includes/admin-dashboard-footer.php'; ?>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>

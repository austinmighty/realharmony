<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid result ID.");
}

$result_id = (int) $_GET['id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ca1 = (int) $_POST['ca1'];
    $ca2 = (int) $_POST['ca2'];
    $exam = (int) $_POST['exam'];
    $total = $ca1 + $ca2 + $exam;

    // Grade and Remark logic
    if ($total >= 70) {
        $grade = 'A'; $remark = 'Excellent';
    } elseif ($total >= 60) {
        $grade = 'B'; $remark = 'Very Good';
    } elseif ($total >= 50) {
        $grade = 'C'; $remark = 'Good';
    } elseif ($total >= 40) {
        $grade = 'D'; $remark = 'Pass';
    } else {
        $grade = 'F'; $remark = 'Fail';
    }

    $stmt = $conn->prepare("UPDATE results SET ca1=?, ca2=?, exam=?, total=?, grade=?, remark=? WHERE id=?");
    $stmt->bind_param("iiiissi", $ca1, $ca2, $exam, $total, $grade, $remark, $result_id);

    if ($stmt->execute()) {
        $message = "Result updated successfully!";
    } else {
        $message = "Update failed: " . $stmt->error;
    }
}

// Fetch result
$stmt = $conn->prepare("SELECT r.*, s.fullname FROM results r JOIN students s ON r.student_id = s.id WHERE r.id = ?");
$stmt->bind_param("i", $result_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Result</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
<?php include 'admin-dashboard-header.php'; ?>

<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">
  <h1 class="text-xl font-bold mb-4">Edit Result for <?= htmlspecialchars($result['fullname']) ?> - <?= $result['subject'] ?></h1>

  <?php if ($message): ?>
    <p class="mb-4 text-green-600 font-semibold"><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <form method="POST">
    <label class="block mb-2">CA1:</label>
    <input type="number" name="ca1" value="<?= $result['ca1'] ?>" class="w-full border px-3 py-2 mb-4 rounded" required>

    <label class="block mb-2">CA2:</label>
    <input type="number" name="ca2" value="<?= $result['ca2'] ?>" class="w-full border px-3 py-2 mb-4 rounded" required>

    <label class="block mb-2">Exam:</label>
    <input type="number" name="exam" value="<?= $result['exam'] ?>" class="w-full border px-3 py-2 mb-4 rounded" required>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update Result</button>
    <a href="manage-results.php" class="ml-4 text-gray-700 underline">Cancel</a>
  </form>
</div>

<?php include 'admin-dashboard-footer.php'; ?>
</body>
</html>

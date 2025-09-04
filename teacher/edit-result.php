<?php
session_start();
require_once('../db.php');

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher-login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$success = $error = "";
$result_id = $_GET['id'] ?? null;

if (!$result_id || !is_numeric($result_id)) {
    die("Invalid result ID.");
}

// Fetch the result to edit
$stmt = $conn->prepare("SELECT * FROM results WHERE id = ? AND uploaded_by = ?");
$stmt->bind_param("ii", $result_id, $teacher_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

if (!$result) {
    die("Result not found or you don't have permission to edit this record.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ca1 = (int)$_POST['ca1'];
    $ca2 = (int)$_POST['ca2'];
    $exam = (int)$_POST['exam'];

    $total = $ca1 + $ca2 + $exam;
    $percentage = round(($total / 100) * 100, 2);

    if ($percentage >= 70) {
        $grade = 'A'; $remark = 'Excellent';
    } elseif ($percentage >= 60) {
        $grade = 'B'; $remark = 'Very Good';
    } elseif ($percentage >= 50) {
        $grade = 'C'; $remark = 'Good';
    } elseif ($percentage >= 40) {
        $grade = 'D'; $remark = 'Fair';
    } else {
        $grade = 'F'; $remark = 'Poor';
    }

    $updateStmt = $conn->prepare("
        UPDATE results 
        SET ca1 = ?, ca2 = ?, exam = ?, total = ?, percentage = ?, grade = ?, remark = ?
        WHERE id = ? AND uploaded_by = ?
    ");
    $updateStmt->bind_param("iiiissiii", $ca1, $ca2, $exam, $total, $percentage, $grade, $remark, $result_id, $teacher_id);

    if ($updateStmt->execute()) {
        $success = "Result updated successfully.";
    } else {
        $error = "Error updating result: " . $conn->error;
    }
}
?>

<?php include 'teacher-header.php'; ?>

<main class="p-6 max-w-3xl mx-auto">
    <h2 class="text-2xl font-semibold text-blue-800 mb-4">✏️ Edit Result for <?= htmlspecialchars($result['subject']) ?></h2>

    <?php if ($success): ?>
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-4 bg-white p-6 shadow rounded">
        <div>
            <label>CA1 Score:</label>
            <input type="number" name="ca1" value="<?= $result['ca1'] ?>" class="border rounded p-2 w-full" required>
        </div>
        <div>
            <label>CA2 Score:</label>
            <input type="number" name="ca2" value="<?= $result['ca2'] ?>" class="border rounded p-2 w-full" required>
        </div>
        <div>
            <label>Exam Score:</label>
            <input type="number" name="exam" value="<?= $result['exam'] ?>" class="border rounded p-2 w-full" required>
        </div>
        <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Update Result</button>
    </form>
</main>

<?php include 'teacher-footer.php'; ?>

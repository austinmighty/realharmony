<?php
session_start();
if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher-login.php");
    exit();
}

require_once '../includes/db_connection.php';
include(__DIR__ . '/teacher-header.php');

// Handle selected class filter
$selected_class = $_GET['class'] ?? '';

// Get unique class list
$classes_result = $conn->query("SELECT DISTINCT class FROM students WHERE class IS NOT NULL ORDER BY class ASC");
$classes = [];
while ($row = $classes_result->fetch_assoc()) {
    $classes[] = $row['class'];
}

// Fetch students based on selected class
if ($selected_class) {
    $stmt = $conn->prepare("SELECT student_id, class, dob, gender, parent_email FROM students WHERE class = ? ORDER BY student_id ASC");
    $stmt->bind_param("s", $selected_class);
    $stmt->execute();
    $students = $stmt->get_result();
    $stmt->close();
} else {
    $students = $conn->query("SELECT student_id, class, dob, gender, parent_email FROM students ORDER BY class ASC");
}
?>

<main class="p-6">
    <h2 class="text-xl font-bold text-blue-800 mb-4">📘 Registered Students</h2>

    <form method="GET" class="mb-4">
        <label for="class" class="mr-2 font-semibold">Filter by Class:</label>
        <select name="class" id="class" onchange="this.form.submit()" class="p-2 border rounded">
            <option value="">All Classes</option>
            <?php foreach ($classes as $c): ?>
                <option value="<?= htmlspecialchars($c ?? '') ?>" <?= $selected_class === $c ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c ?? '') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($students && $students->num_rows > 0): ?>
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 text-sm bg-white rounded shadow">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="px-4 py-2">Student ID</th>
                        <th class="px-4 py-2">Class</th>
                        <th class="px-4 py-2">Gender</th>
                        <th class="px-4 py-2">Date of Birth</th>
                        <th class="px-4 py-2">Parent Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($s = $students->fetch_assoc()): ?>
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-2"><?= htmlspecialchars($s['student_id'] ?? '') ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($s['class'] ?? '') ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($s['gender'] ?? '') ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($s['dob'] ?? '') ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($s['parent_email'] ?? '') ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="text-red-600">No students found<?= $selected_class ? " in class <strong>" . htmlspecialchars($selected_class) . "</strong>" : "" ?>.</p>
    <?php endif; ?>
</main>

<?php include_once '../includes/footer.php'; ?>

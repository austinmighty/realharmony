<?php
session_start();
require_once('db.php');

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher-login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$filter_feedback = "";
$results = [];

$class = $_GET['class'] ?? '';
$term = $_GET['term'] ?? '';
$session_year = $_GET['session'] ?? '';

$where = "r.uploaded_by = ?";
$params = [$teacher_id];
$types = "i";

if ($class) {
    $where .= " AND r.class = ?";
    $params[] = $class;
    $types .= "s";
}
if ($term) {
    $where .= " AND r.term = ?";
    $params[] = $term;
    $types .= "s";
}
if ($session_year) {
    $where .= " AND r.session = ?";
    $params[] = $session_year;
    $types .= "s";
}

$sql = "SELECT r.*, s.fullname FROM results r 
        JOIN students s ON r.student_id = s.id
        WHERE $where
        ORDER BY r.session DESC, r.term DESC, s.fullname ASC, r.subject ASC";

$stmt = $conn->prepare($sql);

if ($types !== "") {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $results[] = $row;
}

?>
<?php include 'teacher-header.php'; ?>

<div class="p-6">
    <h2 class="text-xl font-semibold mb-4">📄 My Submitted Results</h2>

    <!-- Filter Form -->
    <form method="GET" class="grid md:grid-cols-4 gap-4 bg-gray-100 p-4 rounded mb-6">
        <select name="class" class="border p-2 rounded">
            <option value="">All Classes</option>
            <?php
            $classes = $conn->query("SELECT DISTINCT class FROM results ORDER BY class ASC");
            while ($row = $classes->fetch_assoc()) {
                $selected = ($class === $row['class']) ? 'selected' : '';
                echo "<option value='{$row['class']}' $selected>{$row['class']}</option>";
            }
            ?>
        </select>
        <select name="term" class="border p-2 rounded">
            <option value="">All Terms</option>
            <?php foreach (["First Term", "Second Term", "Third Term"] as $t): ?>
                <option value="<?= $t ?>" <?= ($term === $t) ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="session" placeholder="e.g. 2024/2025" value="<?= htmlspecialchars($session_year) ?>" class="border p-2 rounded">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
    </form>

    <?php if (empty($results)): ?>
        <div class="bg-yellow-100 text-yellow-800 px-4 py-3 rounded">No results found for your filters.</div>
    <?php else: ?>
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full text-sm border border-gray-200">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="px-3 py-2">Student</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>CA1</th>
                        <th>CA2</th>
                        <th>Exam</th>
                        <th>Total</th>
                        <th>Grade</th>
                        <th>Remark</th>
                        <th>Term</th>
                        <th>Session</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($results as $r): ?>
                    <tr class="border-t text-center">
                        <td class="px-3"><?= htmlspecialchars($r['fullname']) ?></td>
                        <td><?= $r['class'] ?></td>
                        <td><?= $r['subject'] ?></td>
                        <td><?= $r['ca1'] ?></td>
                        <td><?= $r['ca2'] ?></td>
                        <td><?= $r['exam'] ?></td>
                        <td class="font-semibold"><?= $r['total'] ?></td>
                        <td><?= $r['grade'] ?></td>
                        <td><?= $r['remark'] ?></td>
                        <td><?= $r['term'] ?></td>
                        <td><?= $r['session'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include 'teacher-footer.php'; ?>

<?php
session_start();
if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher-login.php");
    exit();
}

require_once '../db.php';
include 'teacher-header.php';

$teacher_id = $_SESSION['teacher_id'];
$feedback = '';
$class = $_POST['class'] ?? $_GET['class'] ?? '';
$subject = $_POST['subject'] ?? $_GET['subject'] ?? '';
$term = $_POST['term'] ?? '';
$session_year = $_POST['session'] ?? '';

// ✅ Handle Save/Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_id'])) {
    $student_ids = $_POST['student_id'];
    $ca1s = $_POST['ca1'] ?? [];
    $ca2s = $_POST['ca2'] ?? [];
    $exams = $_POST['exam'] ?? [];

    for ($i = 0; $i < count($student_ids); $i++) {
        $student_id = (int)$student_ids[$i];
        $ca1 = (int)($ca1s[$i] ?? 0);
        $ca2 = (int)($ca2s[$i] ?? 0);
        $exam = (int)($exams[$i] ?? 0);
        $total = $ca1 + $ca2 + $exam;
        $percentage = $total;

        // Grade & Remark
        if ($percentage >= 70) { $grade = 'A'; $remark = 'Excellent'; }
        elseif ($percentage >= 60) { $grade = 'B'; $remark = 'Very Good'; }
        elseif ($percentage >= 50) { $grade = 'C'; $remark = 'Good'; }
        elseif ($percentage >= 40) { $grade = 'D'; $remark = 'Pass'; }
        else { $grade = 'F'; $remark = 'Fail'; }

        // Check if result already exists
        $check = $conn->prepare("SELECT id, teacher_id FROM results WHERE student_id = ? AND subject = ? AND class = ? AND term = ? AND session = ?");
        $check->bind_param("issss", $student_id, $subject, $class, $term, $session_year);
        $check->execute();
        $res = $check->get_result();
        $existing = $res->fetch_assoc();
        $check->close();

        if ($existing) {
            if ($existing['teacher_id'] == $teacher_id) {
                $update = $conn->prepare("UPDATE results SET ca1=?, ca2=?, exam=?, total=?, percentage=?, grade=?, remark=? WHERE id=? AND teacher_id=?");
                $update->bind_param("iiidsssii", $ca1, $ca2, $exam, $total, $percentage, $grade, $remark, $existing['id'], $teacher_id);
                $update->execute();
                $update->close();
            }
        } else {
            $insert = $conn->prepare("INSERT INTO results (student_id, class, term, session, subject, ca1, ca2, exam, total, percentage, grade, remark, teacher_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $insert->bind_param("isssssiiidssi", $student_id, $class, $term, $session_year, $subject, $ca1, $ca2, $exam, $total, $percentage, $grade, $remark, $teacher_id);
            $insert->execute();
            $insert->close();
        }
    }

    // Log activity
    $desc = "Uploaded/Updated results for $class - $subject - $term ($session_year)";
    $log = $conn->prepare("INSERT INTO teacher_activities (teacher_id, activity_type, description) VALUES (?, 'result', ?)");
    $log->bind_param("is", $teacher_id, $desc);
    $log->execute();
    $log->close();

    $feedback = "✅ Results saved successfully!";
}

// 📦 Fetch students and their results
$students = [];
$results = [];

if (!empty($class)) {
    $stmt = $conn->prepare("SELECT id, student_id, full_name FROM students WHERE class = ? ORDER BY full_name ASC");
    $stmt->bind_param("s", $class);
    $stmt->execute();
    $students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    if (!empty($subject) && !empty($term) && !empty($session_year)) {
        $res = $conn->prepare("SELECT * FROM results WHERE class = ? AND subject = ? AND term = ? AND session = ?");
        $res->bind_param("ssss", $class, $subject, $term, $session_year);
        $res->execute();
        $resultSet = $res->get_result();
        while ($r = $resultSet->fetch_assoc()) {
            $results[$r['student_id']] = $r;
        }
        $res->close();
    }
}
?>

<main class="max-w-5xl mx-auto px-4 py-6">
    <h2 class="text-2xl font-semibold text-blue-800 mb-4">📘 Post / Edit Results</h2>

    <?php if ($feedback): ?>
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-5">
            <?= $feedback ?>
        </div>
    <?php endif; ?>

    <!-- Filter Form -->
    <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white p-4 rounded shadow mb-6">
        <select name="class" required class="border p-2 rounded">
            <option value="">Select Class</option>
            <?php foreach (["JSS1","JSS2","JSS3","SS1","SS2","SS3"] as $cls): ?>
                <option value="<?= $cls ?>" <?= $class === $cls ? 'selected' : '' ?>><?= $cls ?></option>
            <?php endforeach; ?>
        </select>

        <select name="subject" required class="border p-2 rounded">
            <option value="">Select Subject</option>
            <?php
            $subjects = ["Mathematics", "English Language", "Biology", "Chemistry", "Physics", "Further Mathematics", "Literature in English", "Government", "Civic Education", "CRS", "Agricultural Science", "Computer Science", "Commerce", "Economics", "Technical Drawing", "French", "Igbo", "Yoruba", "Data Processing", "Food and Nutrition", "Basic Technology", "Social Studies", "History"];
            foreach ($subjects as $sub) {
                echo "<option value=\"$sub\" " . ($subject === $sub ? 'selected' : '') . ">$sub</option>";
            }
            ?>
        </select>

        <select name="term" required class="border p-2 rounded">
            <option value="">Select Term</option>
            <?php foreach (["First Term", "Second Term", "Third Term"] as $t): ?>
                <option value="<?= $t ?>" <?= $term === $t ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>

        <input type="text" name="session" placeholder="e.g. 2025/2026" required class="border p-2 rounded" value="<?= htmlspecialchars($session_year) ?>">

        <button type="submit" class="col-span-2 bg-blue-700 hover:bg-blue-800 text-white py-2 px-4 rounded">
            🎓 Fetch Students
        </button>
    </form>

    <!-- Result Entry Table -->
    <?php if (!empty($students)): ?>
        <form method="POST" class="bg-white p-4 rounded shadow overflow-x-auto">
            <input type="hidden" name="class" value="<?= htmlspecialchars($class) ?>">
            <input type="hidden" name="subject" value="<?= htmlspecialchars($subject) ?>">
            <input type="hidden" name="term" value="<?= htmlspecialchars($term) ?>">
            <input type="hidden" name="session" value="<?= htmlspecialchars($session_year) ?>">

            <table class="w-full table-auto text-sm border border-gray-300">
                <thead class="bg-gray-100 text-xs">
                    <tr>
                        <th class="p-2">Student Name</th>
                        <th class="p-2">CA1</th>
                        <th class="p-2">CA2</th>
                        <th class="p-2">Exam</th>
                        <th class="p-2">Total</th>
                        <th class="p-2">Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $s):
                        $sid = $s['id'];
                        $name = $s['full_name'];
                        $r = $results[$sid] ?? ['ca1'=>'', 'ca2'=>'', 'exam'=>'', 'total'=>'', 'grade'=>'', 'teacher_id'=>null];
                        $is_owned = !$r['teacher_id'] || $r['teacher_id'] == $teacher_id;
                    ?>
                    <tr class="border-t <?= !$is_owned ? 'bg-gray-100' : '' ?>">
                        <td class="p-2 whitespace-nowrap">
                            <?= htmlspecialchars($name) ?>
                            <input type="hidden" name="student_id[]" value="<?= $sid ?>">
                        </td>
                        <?php if ($is_owned): ?>
                            <td><input type="number" name="ca1[]" value="<?= $r['ca1'] ?>" min="0" max="20" class="border px-2 py-1 rounded w-full" required></td>
                            <td><input type="number" name="ca2[]" value="<?= $r['ca2'] ?>" min="0" max="20" class="border px-2 py-1 rounded w-full" required></td>
                            <td><input type="number" name="exam[]" value="<?= $r['exam'] ?>" min="0" max="60" class="border px-2 py-1 rounded w-full" required></td>
                        <?php else: ?>
                            <td colspan="3" class="text-center text-red-600 italic font-medium">🔒 Not allowed</td>
                        <?php endif; ?>
                        <td class="text-center"><?= $r['total'] ?? '-' ?></td>
                        <td class="text-center"><?= $r['grade'] ?? '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="mt-4 text-center">
                <button type="submit" class="bg-green-700 hover:bg-green-800 text-white px-6 py-2 rounded">
                    ✅ Save / Update Results
                </button>
            </div>
        </form>
    <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>

<?php
// Redirect unauthorized users
function requireRole($role) {
    switch ($role) {
        case 'admin':
            if (!isset($_SESSION['admin_id'])) {
                header("Location: ../auth/login.php");
                exit();
            }
            break;
        case 'teacher':
            if (!isset($_SESSION['teacher_id'])) {
                header("Location: ../auth/login.php");
                exit();
            }
            break;
        case 'student':
            if (!isset($_SESSION['student_id'])) {
                header("Location: ../auth/login.php");
                exit();
            }
            break;
        default:
            header("Location: ../auth/login.php");
            exit();
    }
}
?>

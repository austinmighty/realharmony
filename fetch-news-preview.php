<?php
include 'db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT file_path FROM announcement_files WHERE news_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

$files = [];
while ($row = $res->fetch_assoc()) {
    $files[] = $row['file_path'];
}

header('Content-Type: application/json');
echo json_encode($files);
?>

<?php
include 'db.php';

$gallery_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$files = [];
$stmt = $conn->prepare("SELECT file_path FROM gallery_files WHERE gallery_id = ?");
$stmt->bind_param("i", $gallery_id);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $files[] = $row['file_path'];
}

header('Content-Type: application/json');
echo json_encode($files);
?>

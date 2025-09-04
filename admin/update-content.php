<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$dataFile   = __DIR__ . '/../data/static-content.json';
$uploadsDir = __DIR__ . '/../uploads';
$adminName  = $_SESSION['admin_name'] ?? 'Admin';

// ✅ Load helper functions
require_once __DIR__ . "/helpers.php";

// ✅ Save and compress+watermark uploaded file
function saveFile($input, $folder) {
    if (isset($_FILES[$input]) && $_FILES[$input]['error'] === UPLOAD_ERR_OK) {
        $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_.]/', '', basename($_FILES[$input]['name']));
        $target = "$folder/$filename";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }
        
        if (move_uploaded_file($_FILES[$input]['tmp_name'], $target)) {
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                compressImage($target, $target, 1200, 65);
                applyWatermark($target);
            }
            return $filename;
        }
    }
    return null;
}

// ✅ Load or initialize JSON
if (!file_exists($dataFile)) file_put_contents($dataFile, json_encode([]));
$json = json_decode(file_get_contents($dataFile), true);
if (!is_array($json)) $json = [];

$type = $_POST['edit_type'] ?? $_POST['type'] ?? '';
$success = false;

/* ==============================
   ADD CONTENT
============================== */
switch ($type) {
    case 'add_news':
        $title = trim($_POST['title'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $file = saveFile('image', "$uploadsDir/news");
        if ($title && $desc) {
            $json['news'][] = [
                'title' => htmlspecialchars($title),
                'description' => htmlspecialchars($desc),
                'file' => $file,
                'date' => date('Y-m-d')
            ];
            $success = true;
        }
        break;

    case 'add_gallery':
        $category = $_POST['category'] ?? '';
        if (isset($json['gallery'][$category])) {
            $img = saveFile('image', "$uploadsDir/gallery");
            if ($img) {
                $json['gallery'][$category][] = $img;
                $success = true;
            }
        }
        break;

    case 'add_spotlight':
        $category = $_POST['category'] ?? '';
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $img = saveFile('image', "$uploadsDir/spotlight");
        if ($name && isset($json['spotlights'][$category]) && $img) {
            $json['spotlights'][$category][] = [
                'name' => htmlspecialchars($name),
                'description' => htmlspecialchars($desc),
                'image' => $img
            ];
            $success = true;
        }
        break;

    case 'add_testimonial':
        $name = trim($_POST['name'] ?? '');
        $msg = trim($_POST['message'] ?? '');
        if ($name && $msg) {
            $json['testimonials'][] = [
                'name' => htmlspecialchars($name),
                'message' => htmlspecialchars($msg)
            ];
            $success = true;
        }
        break;

    case 'announcement':
        $msg = trim($_POST['message'] ?? $_POST['announcement'] ?? '');
        $index = $_POST['index'] ?? null;
        if ($msg !== '') {
            if ($index !== null && isset($json['announcements'][$index])) {
                $json['announcements'][$index]['message'] = htmlspecialchars($msg);
            } else {
                $json['announcements'][] = [
                    'message' => htmlspecialchars($msg),
                    'by' => $adminName,
                    'created_at' => date('Y-m-d H:i:s')
                ];
            }
            $success = true;
        }
        break;

    case 'add_hero_media':
        if (!isset($_FILES['media']) || $_FILES['media']['error'] !== UPLOAD_ERR_OK) break;
        $caption = trim($_POST['caption'] ?? '');
        $ext = strtolower(pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'mp4'])) break;
        $maxSize = ($ext === 'mp4') ? 5 * 1024 * 1024 : 2 * 1024 * 1024;
        if ($_FILES['media']['size'] > $maxSize) break;

        if (!is_dir("$uploadsDir/hero-media")) mkdir("$uploadsDir/hero-media", 0777, true);
        if (!isset($json['hero_media'])) $json['hero_media'] = [];
        if (count($json['hero_media']) >= 5) break;

        $newName = 'hero_' . time() . '_' . rand(100, 999) . '.' . $ext;
        $dest = "$uploadsDir/hero-media/$newName";

        if (move_uploaded_file($_FILES['media']['tmp_name'], $dest)) {
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                compressImage($dest, $dest, 1200, 65);
                applyWatermark($dest);
            }

            $json['hero_media'][] = [
                'file' => $newName,
                'caption' => htmlspecialchars($caption)
            ];
            $success = true;
        }
        break;

    case 'add_timetable':
        $class = $_POST['class'] ?? '';
        $file = saveFile('timetable', "$uploadsDir/timetables");
        if ($file && $class) {
            if (!isset($json['timetables'])) $json['timetables'] = [];
            $json['timetables'][$class] = [
                'file' => $file,
                'date' => date('Y-m-d')
            ];
            $success = true;
        }
        break;
}

/* ==============================
   UPDATE EXISTING
============================== */
switch ($type) {
    case 'news':
        $i = $_POST['index'] ?? null;
        $title = trim($_POST['title'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if (isset($json['news'][$i])) {
            $json['news'][$i]['title'] = htmlspecialchars($title);
            $json['news'][$i]['description'] = htmlspecialchars($desc);
            $success = true;
        }
        break;

    case 'gallery':
        $cat = $_POST['category'] ?? '';
        $i = $_POST['index'] ?? null;
        $img = saveFile('new_image', "$uploadsDir/gallery");
        if (isset($json['gallery'][$cat][$i]) && $img) {
            $json['gallery'][$cat][$i] = $img;
            $success = true;
        }
        break;

    case 'spotlight':
        $cat = $_POST['category'] ?? '';
        $i = $_POST['index'] ?? null;
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if (isset($json['spotlights'][$cat][$i])) {
            $json['spotlights'][$cat][$i]['name'] = htmlspecialchars($name);
            $json['spotlights'][$cat][$i]['description'] = htmlspecialchars($desc);
            $newImg = saveFile('new_image', "$uploadsDir/spotlight");
            if ($newImg) $json['spotlights'][$cat][$i]['image'] = $newImg;
            $success = true;
        }
        break;

    case 'testimonial':
        $i = $_POST['index'] ?? null;
        $name = trim($_POST['name'] ?? '');
        $msg = trim($_POST['message'] ?? '');
        if (isset($json['testimonials'][$i])) {
            $json['testimonials'][$i]['name'] = htmlspecialchars($name);
            $json['testimonials'][$i]['message'] = htmlspecialchars($msg);
            $success = true;
        }
        break;

    case 'hero_media':
        $i = $_POST['index'] ?? null;
        $caption = trim($_POST['caption'] ?? '');
        if (isset($json['hero_media'][$i])) {
            $json['hero_media'][$i]['caption'] = htmlspecialchars($caption);
            if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'mp4'])) {
                    $newName = 'hero_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    $dest = "$uploadsDir/hero-media/$newName";

                    if (move_uploaded_file($_FILES['media']['tmp_name'], $dest)) {
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                            compressImage($dest, $dest, 1200, 65);
                            applyWatermark($dest);
                        }
                        $oldFile = $json['hero_media'][$i]['file'] ?? '';
                        if ($oldFile && file_exists("$uploadsDir/hero-media/$oldFile")) {
                            unlink("$uploadsDir/hero-media/$oldFile");
                        }

                        $json['hero_media'][$i]['file'] = $newName;
                        $success = true;
                    }
                }
            } else {
                $success = true;
            }
        }
        break;
}

/* ==============================
   SAVE + REDIRECT
============================== */
if ($success) {
    file_put_contents($dataFile, json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("Location: admin-dashboard.php?success=1");
} else {
    header("Location: admin-dashboard.php?error=1");
}
exit();

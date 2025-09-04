<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Unauthorized');
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$dataFile   = __DIR__ . '/../data/static-content.json';
$uploadsDir = __DIR__ . '/../uploads';

$json = json_decode(file_get_contents($dataFile), true);
if (!is_array($json)) $json = [];

$type     = $_POST['type']     ?? '';
$index    = (int)($_POST['index'] ?? -1);
$category = $_POST['category'] ?? null;

$success = false;

/**
 * Handle delete for news, announcements, testimonials
 */
if ($index >= 0 && $type && isset($json[$type])) {
    switch ($type) {
        case 'announcements':
        case 'news':
        case 'testimonials':
            if (isset($json[$type][$index])) {
                // delete attachment if present
                if (!empty($json[$type][$index]['file'])) {
                    $filePath = $uploadsDir . '/' . $json[$type][$index]['file'];
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
                array_splice($json[$type], $index, 1);
                $success = true;
            }
            break;

        case 'gallery':
        case 'spotlights':
            if ($category && isset($json[$type][$category][$index])) {
                if (!empty($json[$type][$category][$index]['file'])) {
                    $filePath = $uploadsDir . '/' . $json[$type][$category][$index]['file'];
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
                array_splice($json[$type][$category], $index, 1);
                $success = true;
            }
            break;
    }
}

/**
 * Hero media deletion
 */
if ($type === 'hero_media') {
    if (isset($json['hero_media'][$index])) {
        $file = $json['hero_media'][$index]['file'] ?? '';
        if ($file && file_exists("$uploadsDir/hero-media/$file")) {
            unlink("$uploadsDir/hero-media/$file");
        }
        array_splice($json['hero_media'], $index, 1);
        $success = true;
    }
}

/**
 * Timetable deletion
 */
if ($type === 'timetable') {
    $class = $_POST['class'] ?? '';
    if (isset($json['timetables'][$class])) {
        $path = "$uploadsDir/timetables/" . $json['timetables'][$class]['file'];
        if (file_exists($path)) unlink($path);
        unset($json['timetables'][$class]);
        $success = true;
    }
}

if ($success) {
    file_put_contents($dataFile, json_encode($json, JSON_PRETTY_PRINT));
    header("Location: " . $_SERVER['HTTP_REFERER'] . "?deleted=1");
    exit;
} else {
    http_response_code(400);
    exit("Delete failed");
}

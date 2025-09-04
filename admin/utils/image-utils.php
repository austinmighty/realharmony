<?php
function compressAndResizeImage($sourcePath, $destPath, $maxWidth = 800, $maxHeight = 800, $quality = 80) {
    $info = getimagesize($sourcePath);
    if (!$info) return false;

    list($width, $height) = $info;
    $mime = $info['mime'];

    // Calculate new size
    $ratio = min($maxWidth / $width, $maxHeight / $height);
    $newWidth = round($width * $ratio);
    $newHeight = round($height * $ratio);

    // Create source image
    switch ($mime) {
        case 'image/jpeg': $srcImage = imagecreatefromjpeg($sourcePath); break;
        case 'image/png':  $srcImage = imagecreatefrompng($sourcePath); break;
        case 'image/gif':  $srcImage = imagecreatefromgif($sourcePath); break;
        default: return false;
    }

    $dstImage = imagecreatetruecolor($newWidth, $newHeight);
    if ($mime == 'image/png' || $mime == 'image/gif') {
        imagecolortransparent($dstImage, imagecolorallocatealpha($dstImage, 0, 0, 0, 127));
        imagealphablending($dstImage, false);
        imagesavealpha($dstImage, true);
    }

    imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    // Save output
    switch ($mime) {
        case 'image/jpeg': imagejpeg($dstImage, $destPath, $quality); break;
        case 'image/png':  imagepng($dstImage, $destPath); break;
        case 'image/gif':  imagegif($dstImage, $destPath); break;
    }

    imagedestroy($srcImage);
    imagedestroy($dstImage);
    return true;
}

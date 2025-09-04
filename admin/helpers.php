<?php
/**
 * Compress image with optional resize
 */
if (!function_exists('compressImage')) {
    function compressImage($source, $destination, $maxWidth = 1200, $quality = 75)
    {
        $info = getimagesize($source);
        if ($info === false) {
            return false;
        }

        switch ($info['mime']) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($source);
                break;
            case 'image/png':
                $image = imagecreatefrompng($source);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($source);
                break;
            case 'image/webp':
                $image = imagecreatefromwebp($source);
                break;
            default:
                return false;
        }

        $width  = imagesx($image);
        $height = imagesy($image);

        // scale down if wider than $maxWidth
        if ($width > $maxWidth) {
            $newWidth  = $maxWidth;
            $newHeight = (int)(($height / $width) * $newWidth);

            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($image);
            $image = $resized;
        }

        // save according to type
        switch ($info['mime']) {
            case 'image/jpeg':
                imagejpeg($image, $destination, $quality);
                break;
            case 'image/png':
                imagepng($image, $destination, 9);
                break;
            case 'image/gif':
                imagegif($image, $destination);
                break;
            case 'image/webp':
                imagewebp($image, $destination, $quality);
                break;
        }

        imagedestroy($image);
        return true;
    }
}

/**
 * Apply watermark logo at top-left corner
 */
if (!function_exists('applyWatermark')) {
    function applyWatermark($imagePath, $logoPath = __DIR__ . "/images/logo.png")
    {
        if (!file_exists($logoPath)) {
            return false;
        }

        $info = getimagesize($imagePath);
        if ($info === false) {
            return false;
        }

        switch ($info['mime']) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($imagePath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($imagePath);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($imagePath);
                break;
            case 'image/webp':
                $image = imagecreatefromwebp($imagePath);
                break;
            default:
                return false;
        }

        $logo = imagecreatefrompng($logoPath);
        imagealphablending($logo, true);
        imagesavealpha($logo, true);

        $imgW = imagesx($image);
        $imgH = imagesy($image);
        $logoW = imagesx($logo);
        $logoH = imagesy($logo);

        // scale logo ~10% of image width
        $newLogoW = max(40, (int)($imgW * 0.1));
        $newLogoH = (int)(($logoH / $logoW) * $newLogoW);

        $resizedLogo = imagecreatetruecolor($newLogoW, $newLogoH);
        imagealphablending($resizedLogo, false);
        imagesavealpha($resizedLogo, true);
        imagecopyresampled($resizedLogo, $logo, 0, 0, 0, 0, $newLogoW, $newLogoH, $logoW, $logoH);

        // Top-left corner with padding
        $padding = 15;
        imagecopy($image, $resizedLogo, $padding, $padding, 0, 0, $newLogoW, $newLogoH);

        // Save back
        switch ($info['mime']) {
            case 'image/jpeg':
                imagejpeg($image, $imagePath, 90);
                break;
            case 'image/png':
                imagepng($image, $imagePath, 9);
                break;
            case 'image/gif':
                imagegif($image, $imagePath);
                break;
            case 'image/webp':
                imagewebp($image, $imagePath, 90);
                break;
        }

        imagedestroy($image);
        imagedestroy($logo);
        imagedestroy($resizedLogo);

        return true;
    }
}

/**
 * Save uploaded file to directory
 */
if (!function_exists('saveFile')) {
    function saveFile($field, $uploadDir = 'uploads')
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return null; // No new file uploaded
        }

        // Ensure upload directory exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileTmp = $_FILES[$field]['tmp_name'];
        $fileName = time() . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '_', $_FILES[$field]['name']);
        $destination = $uploadDir . '/' . $fileName;

        if (move_uploaded_file($fileTmp, $destination)) {
            // ✅ return as relative web path
            return '/' . ltrim($destination, '/');
        }

        return null;
    }
}

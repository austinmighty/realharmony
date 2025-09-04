<?php
// Format full name
function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

// Generate student registration number
function generateRegNumber($student_id) {
    $schoolCode = 'RHIS';
    $year = date('y');
    $sequence = str_pad($student_id, 3, '0', STR_PAD_LEFT);
    return "{$schoolCode}/{$year}/{$sequence}";
}

// Generate random password
function generateRandomPassword($length = 8) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$!';
    return substr(str_shuffle($chars), 0, $length);
}

// Subjects per class
function getSubjectsByClass($class) {
    $jssSubjects = ["Mathematics", "English Language", "Business Studies", "Social Studies", "Basic Technology", "Agricultural Science", "Physical Education", "Christian Religious Studies (CRS)", "ICT", "Civic Education", "French", "Co-Curricular Activities (CCA)", "Music", "Security Education", "Home Economics", "History", "Igbo"];
    $scienceSubjects = ["Mathematics", "English Language", "Civic Education", "Chemistry", "Biology", "Physics", "Further Mathematics", "Computer Science / ICT", "Economics", "Technical Drawing", "Food and Nutrition", "Agricultural Science", "Geography", "Data Processing"];
    $artsSubjects = ["Mathematics", "English Language", "Civic Education", "Government", "Literature in English", "Christian Religious Knowledge", "Fine/Creative Art", "French / Yoruba / Igbo", "History", "ICT", "Food and Nutrition", "Agricultural Science", "Book Keeping", "Data Processing"];
    $businessSubjects = ["Mathematics", "English Language", "Civic Education", "Financial Accounting", "Commerce", "Further Mathematics", "Computer Science / ICT", "Economics", "Government", "Data Processing", "Food and Nutrition", "Agricultural Science", "Book Keeping"];

    if (in_array($class, ["JSS1", "JSS2", "JSS3"])) return $jssSubjects;
    if (in_array($class, ["SS1", "SS2", "SS3"])) return array_unique(array_merge($scienceSubjects, $artsSubjects, $businessSubjects));
    return [];
}

// Remark by score
function getRemark($score) {
    if ($score >= 75) return "Excellent";
    if ($score >= 60) return "Very Good";
    if ($score >= 50) return "Good";
    if ($score >= 40) return "Fair";
    return "Poor";
}

// ✅ Resize & compress image
function resizeAndCompress($sourcePath, $destPath, $maxWidth = 1000, $quality = 65) {
    if (!file_exists($sourcePath)) return false;

    [$width, $height, $type] = getimagesize($sourcePath);
    $ratio = $width / $height;
    $newWidth = min($width, $maxWidth);
    $newHeight = $newWidth / $ratio;

    switch ($type) {
        case IMAGETYPE_JPEG:
            $srcImage = imagecreatefromjpeg($sourcePath);
            break;
        case IMAGETYPE_PNG:
            $srcImage = imagecreatefrompng($sourcePath);
            break;
        case IMAGETYPE_WEBP:
            $srcImage = imagecreatefromwebp($sourcePath);
            break;
        default:
            return false; // unsupported type
    }

    $dstImage = imagecreatetruecolor($newWidth, $newHeight);
    imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($dstImage, $destPath, $quality);
            break;
        case IMAGETYPE_PNG:
            imagepng($dstImage, $destPath, 6);
            break;
        case IMAGETYPE_WEBP:
            imagewebp($dstImage, $destPath, $quality);
            break;
    }

    imagedestroy($srcImage);
    imagedestroy($dstImage);
    return true;
}

// ✅ Generate teacher confirmation PDF using DOMPDF
function generateTeacherPDF($data, $savePath) {
    require_once __DIR__ . '/../../vendor/autoload.php';
    $options = new \Dompdf\Options();
    $options->set('defaultFont', 'Helvetica');
    $options->set('isRemoteEnabled', true);
    $options->set('dpi', 96);
    $dompdf = new \Dompdf\Dompdf($options);

    $logoPath = __DIR__ . '/../../images/logo.png';
    ob_start();
    ?>
    <style>
        body { font-family: Helvetica, sans-serif; font-size: 10pt; }
        .header { text-align: center; margin-bottom: 10px; }
        .logo img { width: 60px; }
        .school-name { font-size: 14pt; font-weight: bold; color: #004080; }
        .motto { font-size: 10pt; font-style: italic; color: #888; }
        .photo { text-align: center; margin: 10px 0; }
        .photo img { width: 80px; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 5px 6px; vertical-align: top; }
    </style>

    <div class="header">
        <?php if (file_exists($logoPath)): ?>
            <div class="logo"><img src="<?= $logoPath ?>" alt="School Logo"></div>
        <?php endif; ?>
        <div class="school-name">REAL HARMONY INTERNATIONAL SCHOOL</div>
        <div class="motto">Gateway to Success</div>
    </div>

    <div class="photo">
        <?php if (file_exists($data['photo'])): ?>
            <img src="<?= $data['photo'] ?>" alt="Passport">
        <?php endif; ?>
    </div>

    <table>
        <tr><td><strong>Full Name:</strong></td><td><?= $data['teacherName'] ?></td></tr>
        <tr><td><strong>Employee ID:</strong></td><td><?= $data['employee_id'] ?></td></tr>
        <tr><td><strong>Email:</strong></td><td><?= $data['teacherEmail'] ?></td></tr>
        <tr><td><strong>Phone:</strong></td><td><?= $data['phone'] ?></td></tr>
        <tr><td><strong>Address:</strong></td><td><?= $data['address'] ?></td></tr>
        <tr><td><strong>Gender:</strong></td><td><?= $data['gender'] ?></td></tr>
        <tr><td><strong>Qualification:</strong></td><td><?= $data['qualification'] ?></td></tr>
        <tr><td><strong>Subjects:</strong></td><td><?= $data['subjects'] ?></td></tr>
        <tr><td><strong>Classes:</strong></td><td><?= $data['teacherClass'] ?></td></tr>
        <tr><td><strong>Role:</strong></td><td><?= $data['userRole'] ?></td></tr>
        <tr><td><strong>Date Registered:</strong></td><td><?= $data['created_at'] ?></td></tr>
        <tr><td><strong>Password:</strong></td><td><?= $data['login_password'] ?></td></tr>
    </table>
    <?php
    $html = ob_get_clean();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A5', 'portrait');
    $dompdf->render();
    file_put_contents($savePath, $dompdf->output());
}

// ✅ Generate student confirmation PDF using DOMPDF
function generateStudentPDF($data, $savePath) {
    require_once __DIR__ . '/../../vendor/autoload.php';
    $options = new \Dompdf\Options();
    $options->set('defaultFont', 'Helvetica');
    $options->set('isRemoteEnabled', true);
    $options->set('dpi', 96);
    $dompdf = new \Dompdf\Dompdf($options);

    $logoPath = __DIR__ . '/../../images/logo.png';
    ob_start();
    ?>
    <style>
        body { font-family: Helvetica, sans-serif; font-size: 10pt; }
        .header { text-align: center; margin-bottom: 10px; }
        .logo img { width: 60px; }
        .school-name { font-size: 14pt; font-weight: bold; color: #004080; }
        .motto { font-size: 10pt; font-style: italic; color: #888; }
        .photo { text-align: center; margin: 10px 0; }
        .photo img { width: 80px; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 5px 6px; vertical-align: top; }
    </style>

    <div class="header">
        <?php if (file_exists($logoPath)): ?>
            <div class="logo"><img src="<?= $logoPath ?>" alt="School Logo"></div>
        <?php endif; ?>
        <div class="school-name">REAL HARMONY INTERNATIONAL SCHOOL</div>
        <div class="motto">Gateway to Success</div>
    </div>

    <div class="photo">
        <?php if (file_exists($data['photo'])): ?>
            <img src="<?= $data['photo'] ?>" alt="Passport">
        <?php endif; ?>
    </div>

    <table>
        <tr><td><strong>Full Name:</strong></td><td><?= $data['full_name'] ?></td></tr>
        <tr><td><strong>Registration Number:</strong></td><td><?= $data['reg_number'] ?></td></tr>
        <tr><td><strong>Username:</strong></td><td><?= $data['username'] ?></td></tr>
        <tr><td><strong>Password:</strong></td><td><?= $data['login_password'] ?></td></tr>
        <tr><td><strong>Class:</strong></td><td><?= $data['class'] ?></td></tr>
        <tr><td><strong>DOB:</strong></td><td><?= $data['dob'] ?></td></tr>
        <tr><td><strong>Gender:</strong></td><td><?= $data['gender'] ?></td></tr>
        <tr><td><strong>Phone:</strong></td><td><?= $data['phone'] ?></td></tr>
        <tr><td><strong>Address:</strong></td><td><?= $data['address'] ?></td></tr>
        <tr><td><strong>Parent Email:</strong></td><td><?= $data['parent_email'] ?></td></tr>
        <tr><td><strong>Registration Date:</strong></td><td><?= $data['created_at'] ?></td></tr>
    </table>
    <?php
    $html = ob_get_clean();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A5', 'portrait');
    $dompdf->render();
    file_put_contents($savePath, $dompdf->output());
}

<?php
function spotlightCard($name, $desc, $img) {
  return "
    <div onclick=\"openModal('uploads/spotlight/$img', '$name', `$desc`)\" class='cursor-pointer bg-white border border-yellow-300 p-4 rounded-lg shadow-lg hover:shadow-2xl transform hover:scale-105 transition duration-300'>
      <img src='uploads/spotlight/$img' alt='$name' class='w-24 h-24 mx-auto rounded-full object-cover shadow mb-3 border-4 border-yellow-200'>
      <h4 class='text-lg font-semibold text-yellow-800'>$name</h4>
      <p class='text-sm text-gray-600'>$desc</p>
    </div>
  ";
}
?>

<?php
 function getSubjectsByClass($class) {
    $jssSubjects = [
        "Mathematics", "English Language", "Business Studies", "Social Studies", "Basic Technology",
        "Agricultural Science", "Physical Education", "Christian Religious Studies (CRS)",
        "ICT", "Civic Education", "French", "Co-Curricular Activities (CCA)", "Music",
        "Security Education", "Home Economics", "History", "Igbo"
    ];

    $scienceSubjects = [
        "Mathematics", "English Language", "Civic Education", "Chemistry", "Biology",
        "Physics", "Further Mathematics", "Computer Science / ICT", "Economics",
        "Technical Drawing", "Food and Nutrition", "Agricultural Science",
        "Geography", "Data Processing"
    ];

    $artsSubjects = [
        "Mathematics", "English Language", "Civic Education", "Government", "Literature in English",
        "Christian Religious Knowledge", "Fine/Creative Art", "French / Yoruba / Igbo", "History",
        "ICT", "Food and Nutrition", "Agricultural Science", "Book Keeping", "Data Processing"
    ];

    $businessSubjects = [
        "Mathematics", "English Language", "Civic Education", "Financial Accounting", "Commerce",
        "Further Mathematics", "Computer Science / ICT", "Economics", "Government",
        "Data Processing", "Food and Nutrition", "Agricultural Science", "Book Keeping"
    ];

    if (in_array($class, ["JSS1", "JSS2", "JSS3"])) {
        return $jssSubjects;
    }

    if (in_array($class, ["SS1", "SS2", "SS3"])) {
        // Default to science + arts + business subjects (or customize if you have track selection)
        return array_unique(array_merge($scienceSubjects, $artsSubjects, $businessSubjects));
    }

    return []; // For primary/KG/Nursery
}
function resizeAndCompress($src, $dest, $maxWidth = 200, $quality = 65) {
    $info = getimagesize($src);
    if (!$info) return false;

    list($width, $height) = $info;
    $mime = $info['mime'];

    switch ($mime) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($src);
            break;
        case 'image/png':
            $image = imagecreatefrompng($src);
            break;
        default:
            return false;
    }

    // Resize proportionally
    $newWidth = $maxWidth;
    $newHeight = floor($height * ($newWidth / $width));

    $resized = imagecreatetruecolor($newWidth, $newHeight);
    imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    // Convert to JPEG and compress
    return imagejpeg($resized, $dest, $quality); // quality: 60–70 is optimal
}

?>
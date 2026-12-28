<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require 'blade.php';

$errors = [];

$title = '';
$description = '';
$imagePath = '';
$altText = '';
$resourceURL = '';
$courseID = '';

// Get available courses for the dropdown
$courses = $pdo->query(
    "SELECT CourseID, CourseName FROM Courses ORDER BY CourseName"
)->fetchAll();

// Process the form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imagePath = '';
    $altText = trim($_POST['altText'] ?? '');
    $resourceURL = trim($_POST['resourceURL'] ?? '');
    $courseID = $_POST['courseID'] ?? '';
     
// Check the uploaded image
$uploadedFile = null;

if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'There was a problem uploading the image.';
    } elseif ($_FILES['file']['size'] > 2 * 1024 * 1024) {
        $errors[] = 'Image must not be larger than 2 MB.';
    } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($_FILES['file']['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!array_key_exists($mimeType, $allowedTypes)) {
            $errors[] = 'Only JPEG, PNG and WEBP images are allowed.';
        } else {
            $uploadedFile = $_FILES['file'];
            $imageExtension = $allowedTypes[$mimeType];
        }
    }
}


    // Validate title
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must not exceed 150 characters.';
    }

    // Validate image path
    if (mb_strlen($imagePath) > 255) {
        $errors[] = 'Image path must not exceed 255 characters.';
    }

    // Validate alt text
    if (mb_strlen($altText) > 255) {
        $errors[] = 'Alt text must not exceed 255 characters.';
    }

    // Validate resource URL
    if (mb_strlen($resourceURL) > 255) {
        $errors[] = 'Resource URL must not exceed 255 characters.';
    }

    if ($resourceURL !== '' && !filter_var($resourceURL, FILTER_VALIDATE_URL)) {
        $errors[] = 'Please enter a valid resource URL.';
    }

    // Validate CourseID
    $validCourseIDs = array_column($courses, 'CourseID');

    if (!filter_var($courseID, FILTER_VALIDATE_INT) ||
        !in_array((int)$courseID, array_map('intval', $validCourseIDs), true)) {
        $errors[] = 'Please select a valid course.';
    }


// Insert into database
if (!$errors) {

    $imageFile = null;
    $imageDestination = null;

    try {

        // Save the uploaded image
        if ($uploadedFile !== null) {

            $filename = bin2hex(random_bytes(16)) . '.' . $imageExtension;

            $imageDestination = __DIR__ . '/uploads/' . $filename;

            if (move_uploaded_file($uploadedFile['tmp_name'], $imageDestination)) {
                $imageFile = 'uploads/' . $filename;
            } else {
                throw new RuntimeException('Failed to save the uploaded image.');
            }
        }

        // Insert resource into database
        $sql = "INSERT INTO Resources
                (Title, Description, ImagePath, AltText, ResourceURL, CourseID)
                VALUES
                (:title, :description, :imagePath, :altText, :resourceURL, :courseID)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'imagePath' => $imageFile,
            'altText' => $altText,
            'resourceURL' => $resourceURL,
            'courseID' => $courseID
        ]);

        header('Location: index.php');
        exit;

    } catch (Throwable $e) {

        // Delete uploaded image if database saving fails
        if ($imageDestination !== null && is_file($imageDestination)) {
            unlink($imageDestination);
        }

        error_log($e->getMessage());
        $errors[] = 'The resource could not be saved. Please try again.';
    }
}


    // Insert resource into database
    if (!$errors) {

        $sql = "INSERT INTO Resources
                (Title, Description, ImagePath, AltText, ResourceURL, CourseID)
                VALUES
                (:title, :description, :imagePath, :altText, :resourceURL, :courseID)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'imagePath' => $imagePath,
            'altText' => $altText,
            'resourceURL' => $resourceURL,
            'courseID' => $courseID
        ]);

        header('Location: index.php');
        exit;
    }
}

echo $blade->run('add', [
    'errors' => $errors,
    'title' => $title,
    'description' => $description,
    'altText' => $altText,
    'resourceURL' => $resourceURL,
    'courseID' => $courseID,
    'courses' => $courses
]);
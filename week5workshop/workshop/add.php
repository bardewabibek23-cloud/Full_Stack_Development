<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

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

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Learning Resource</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="form-page">

<header>
    <h1>Add Learning Resource</h1>
</header>

<main>
    <div class="main-content">

        <section>

            <h2>Resource Details</h2>

            <?php if ($errors): ?>
                <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">

                <label for="title">Title</label>
                <input type="text" id="title" name="title"
                    value="<?= htmlspecialchars($title) ?>" required>

                <label for="description">Description</label>
                <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>

                <label for="file">Choose Resource Image</label>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

                <label for="altText">Alt Text</label>
                <input type="text" id="altText" name="altText"
                    value="<?= htmlspecialchars($altText) ?>">

                <label for="resourceURL">Resource URL</label>
                <input type="url" id="resourceURL" name="resourceURL"
                    value="<?= htmlspecialchars($resourceURL) ?>">

                <label for="courseID">Course</label>
                <select id="courseID" name="courseID" required>
                    <option value="">Select a course</option>

                    <?php foreach ($courses as $course): ?>
                        <option value="<?= (int)$course['CourseID'] ?>"
                            <?= (string)$courseID === (string)$course['CourseID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($course['CourseName']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <button type="submit">Add Resource</button>

            </form>

            <p><a href="index.php">Back to Resources</a></p>

        </section>

    </div>
</main>

</body>
</html>

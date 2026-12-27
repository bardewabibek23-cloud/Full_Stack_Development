<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$errors = [];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid resource ID.');
}

// Get the existing resource
$stmt = $pdo->prepare(
    "SELECT * FROM Resources WHERE ResourceID = :id"
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

// Get available courses
$courses = $pdo->query(
    "SELECT CourseID, CourseName FROM Courses ORDER BY CourseName"
)->fetchAll();

// Fill the form with existing values
$title = $resource['Title'];
$description = $resource['Description'];
$imagePath = $resource['ImagePath'];
$altText = $resource['AltText'];
$resourceURL = $resource['ResourceURL'];
$courseID = $resource['CourseID'];

// Process the submitted form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $altText = trim($_POST['altText'] ?? '');
    $resourceURL = trim($_POST['resourceURL'] ?? '');
    $courseID = $_POST['courseID'] ?? '';

// Check the replacement image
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



    // Validate the information
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must not exceed 150 characters.';
    }

    if (mb_strlen($imagePath) > 255) {
        $errors[] = 'Image path must not exceed 255 characters.';
    }

    if (mb_strlen($altText) > 255) {
        $errors[] = 'Alt text must not exceed 255 characters.';
    }

    if (mb_strlen($resourceURL) > 255) {
        $errors[] = 'Resource URL must not exceed 255 characters.';
    }

    if ($resourceURL !== '' && !filter_var($resourceURL, FILTER_VALIDATE_URL)) {
        $errors[] = 'Please enter a valid resource URL.';
    }

    $validCourseIDs = array_column($courses, 'CourseID');

    if (
        !filter_var($courseID, FILTER_VALIDATE_INT) ||
        !in_array((int)$courseID, array_map('intval', $validCourseIDs), true)
    ) {
        $errors[] = 'Please select a valid course.';
    }

     

// Update the database if there are no errors
if (!$errors) {

    // Keep the existing image path
    $oldImagePath = $resource['ImagePath'];

    // Prepare the new image filename
    $imageFile = null;
    $newImagePath = null;

    try {

        // Save the new image if one was uploaded
        if ($uploadedFile !== null) {

            $filename = bin2hex(random_bytes(16)) . '.' . $imageExtension;

            $destination = __DIR__ . '/uploads/' . $filename;

            if (move_uploaded_file($uploadedFile['tmp_name'], $destination)) {

                $imageFile = 'uploads/' . $filename;
                $newImagePath = $destination;

            } else {
                throw new RuntimeException('Failed to save the uploaded image.');
            }
        }

        // Update the resource in the database
        $sql = "UPDATE Resources SET
                    Title = :title,
                    Description = :description,
                    ImagePath = COALESCE(:imagePath, ImagePath),
                    AltText = :altText,
                    ResourceURL = :resourceURL,
                    CourseID = :courseID
                WHERE ResourceID = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'imagePath' => $imageFile,
            'altText' => $altText,
            'resourceURL' => $resourceURL,
            'courseID' => $courseID,
            'id' => $id
        ]);

        // Delete the old image after successful database update
        if ($imageFile !== null && !empty($oldImagePath)) {

            $oldPath = __DIR__ . '/uploads/' . basename($oldImagePath);

            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }

        header('Location: index.php');
        exit;

    } catch (Throwable $e) {

        // Remove the newly uploaded image if saving failed
        if ($newImagePath !== null && is_file($newImagePath)) {
            unlink($newImagePath);
        }

        error_log($e->getMessage());
        $errors[] = 'The resource could not be updated. Please try again.';
    }
}
    // Update the resource in the database
    if (!$errors) {

        $sql = "UPDATE Resources SET
                    Title = :title,
                    Description = :description,
                    ImagePath = :imagePath,
                    AltText = :altText,
                    ResourceURL = :resourceURL,
                    CourseID = :courseID
                WHERE ResourceID = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'imagePath' => $imagePath,
            'altText' => $altText,
            'resourceURL' => $resourceURL,
            'courseID' => $courseID,
            'id' => $id
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Learning Resource</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="form-page">

<header>
    <h1>Edit Learning Resource</h1>
</header>

<main>
    <div class="main-content">
        <section>
            <h2>Update Resource Details</h2>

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

                <label for="file">Change Resource Image</label>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

                <p>Current image: <?= htmlspecialchars($imagePath) ?></p>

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

                <button type="submit">Update Resource</button>

            </form>

            <p><a href="index.php">Back to Resources</a></p>
        </section>
    </div>
</main>

</body>
</html>

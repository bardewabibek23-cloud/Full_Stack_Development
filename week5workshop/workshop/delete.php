<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid resource ID.');
}

// Find the resource
$stmt = $pdo->prepare(
    "SELECT * FROM Resources WHERE ResourceID = :id"
);

$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}


// Delete the resource after confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        // Delete the resource from the database
        $stmt = $pdo->prepare(
            "DELETE FROM Resources WHERE ResourceID = :id"
        );

        $stmt->execute(['id' => $id]);

        // Delete the associated image file
        if (!empty($resource['ImagePath'])) {

            $path = __DIR__ . '/uploads/'
                  . basename($resource['ImagePath']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());
        exit('Unable to delete the resource. Please try again.');
    }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Learning Resource</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="form-page">

<header>
    <h1>Delete Learning Resource</h1>
</header>

<main>
    <div class="main-content">
        <section>
            <h2>Confirm Deletion</h2>

            <p>Are you sure you want to delete this resource?</p>

            <h3><?= htmlspecialchars($resource['Title']) ?></h3>

            <form method="post">
                <button type="submit">Yes, Delete Resource</button>
            </form>

            <p>
                <a href="index.php">Cancel and Go Back</a>
            </p>

        </section>
    </div>
</main>

</body>
</html>

<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require 'blade.php';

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


echo $blade->run('delete', [
    'resource' => $resource
]);

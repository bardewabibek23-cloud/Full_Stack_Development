<?php
require __DIR__ . '/db.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT BookID, Title, CoverImage FROM Books WHERE BookID = :id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$book = $stmt->fetch();
if (!$book) {
    http_response_code(404);
    exit('Book not found.');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare('DELETE FROM Books WHERE BookID = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if (!empty($book['CoverImage'])) {
            @unlink(__DIR__ . '/uploads/' . $book['CoverImage']);
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errors[] = 'This book could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete book | Book Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <a class="brand" href="index.php">Book Store</a>
    <nav><a href="index.php">Books</a><a href="add.php">Add book</a></nav>
</header>
<main>
    <h1>Delete book</h1>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <p>Are you sure you want to delete <strong><?= htmlspecialchars($book['Title']) ?></strong>?</p>

    <form method="post">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
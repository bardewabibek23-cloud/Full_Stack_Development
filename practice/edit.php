<?php
require __DIR__ . '/db.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT Books.BookID, Books.Title, Books.Price, Books.CoverImage, Authors.AuthorName
     FROM Books
     LEFT JOIN Authors ON Books.AuthorID = Authors.AuthorID
     WHERE Books.BookID = :id'
);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$book = $stmt->fetch();
if (!$book) {
    http_response_code(404);
    exit('Book not found.');
}

$title = $book['Title'];
$price = $book['Price'];
$authorName = $book['AuthorName'] ?? '';
$errors = [];
$image = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
    $price = is_string($_POST['price'] ?? null) ? trim($_POST['price']) : '';
    $authorName = is_string($_POST['author'] ?? null) ? trim($_POST['author']) : '';

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Enter a title of up to 100 characters.';
    }
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $price)) {
        $errors[] = 'Enter a valid price with up to two decimal places.';
    }
    if ($authorName === '' || mb_strlen($authorName) > 100) {
        $errors[] = 'Enter an author name of up to 100 characters.';
    }

    $file = $_FILES['file'] ?? null;
    if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'The image must be 2 MB or smaller.';
        } else {
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            if (!isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
            } else {
                $image = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $image)) {
                    $errors[] = 'The image could not be saved.';
                    $image = null;
                }
            }
        }
    }

    if (!$errors) {
        try {
            // Find or create the author
            $stmt = $pdo->prepare('SELECT AuthorID FROM Authors WHERE AuthorName = :name');
            $stmt->bindValue(':name', $authorName);
            $stmt->execute();
            $row = $stmt->fetch();

            if ($row) {
                $authorId = (int) $row['AuthorID'];
            } else {
                $stmt = $pdo->prepare('INSERT INTO Authors (AuthorName) VALUES (:name)');
                $stmt->bindValue(':name', $authorName);
                $stmt->execute();
                $authorId = (int) $pdo->lastInsertId();
            }

            $stmt = $pdo->prepare(
                'UPDATE Books SET Title = :title, Price = :price, CoverImage = COALESCE(:image, CoverImage), AuthorID = :author WHERE BookID = :id'
            );
            $stmt->bindValue(':title', $title);
            $stmt->bindValue(':price', $price);
            $stmt->bindValue(':image', $image);
            $stmt->bindValue(':author', $authorId, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($image !== null && !empty($book['CoverImage'])) {
                @unlink(__DIR__ . '/uploads/' . $book['CoverImage']);
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($image !== null) {
                @unlink(__DIR__ . '/uploads/' . $image);
            }
            error_log($e->getMessage());
            $errors[] = 'The book could not be updated. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit book | Book Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <a class="brand" href="index.php">Book Store</a>
    <nav><a href="index.php">Books</a><a href="add.php">Add book</a></nav>
</header>
<main>
    <h1>Edit book</h1>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <?php if (!empty($book['CoverImage'])): ?>
        <p>Current cover</p>
        <img class="product-image" src="uploads/<?= rawurlencode($book['CoverImage']) ?>" alt="<?= htmlspecialchars($book['Title']) ?>">
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="editor">
        <label for="title">Title</label>
        <input id="title" name="title" maxlength="100" required value="<?= htmlspecialchars($title) ?>">

        <label for="author">Author</label>
        <input id="author" name="author" maxlength="100" required value="<?= htmlspecialchars($authorName) ?>">

        <label for="price">Price</label>
        <input id="price" name="price" type="number" min="0" max="99999999.99" step="0.01" required value="<?= htmlspecialchars($price) ?>">

        <label for="file">New cover image (leave empty to keep current)</label>
        <input id="file" name="file" type="file" accept="image/jpeg,image/png,image/webp">

        <button type="submit">Save changes</button>
        <a href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
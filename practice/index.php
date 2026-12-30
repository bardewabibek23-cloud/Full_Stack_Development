<?php
require __DIR__ . '/db.php';

$stmt = $pdo->prepare(
    'SELECT Books.BookID, Books.Title, Books.Price, Books.CoverImage, Authors.AuthorName
     FROM Books
     LEFT JOIN Authors ON Books.AuthorID = Authors.AuthorID
     ORDER BY Books.BookID DESC'
);
$stmt->execute();
$books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Books | Book Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <a class="brand" href="index.php">Book Store</a>
    <nav><a href="index.php">Books</a><a href="add.php">Add book</a></nav>
</header>
<main>
    <h1>Books</h1>

    <?php if (!$books): ?>
        <p>No records found.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr><th>Cover</th><th>Title</th><th>Author</th><th>Price</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($books as $row): ?>
            <tr>
                <td>
                    <?php if (!empty($row['CoverImage'])): ?>
                        <img class="product-image" src="uploads/<?= rawurlencode($row['CoverImage']) ?>" alt="<?= htmlspecialchars($row['Title']) ?>">
                    <?php else: ?>
                        <span class="muted">No image</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['Title']) ?></td>
                <td><?= htmlspecialchars($row['AuthorName'] ?? 'Unknown') ?></td>
                <td><?= htmlspecialchars($row['Price']) ?></td>
                <td>
                    <a href="edit.php?id=<?= (int) $row['BookID'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $row['BookID'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</main>
</body>
</html>
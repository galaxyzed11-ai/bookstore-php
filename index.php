
<?php
require_once "config/database.php";

$stmt = $conn->query("SELECT * FROM books ORDER BY id DESC");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Bookstore</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>
    <h1>BOOKSTORE PHP</h1>
    <p>Thế giới sách dành cho bạn</p>
</header>

<main>
    <h2>Danh sách sách</h2>

    <div class="book-list">
        <?php foreach ($books as $book): ?>
            <div class="book-card">
                <h3><?= htmlspecialchars($book["name"]) ?></h3>

                <p>
                    Giá: <?= number_format($book["price"]) ?> VNĐ
                </p>

                <p>
                    <?= htmlspecialchars($book["description"] ?? "") ?>
                </p>

                <button>Thêm vào giỏ hàng</button>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<footer>
    <p>© 2026 PHP Bookstore</p>
</footer>

</body>
</html>

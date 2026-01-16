<?php
require_once __DIR__ . '/../configs/env.php';

// Kết nối DB
try {
    $conn = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USERNAME,
        DB_PASSWORD,
        DB_OPTIONS
    );

    // Lấy sản phẩm + thương hiệu
    $sql = "SELECT p.*, b.name AS brand_name 
            FROM products p
            LEFT JOIN brands b ON p.bra_id = b.bra_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $products = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Kết nối thất bại: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    
</head>
<body>
    <?php include PATH_VIEW . 'layouts/header.php'; ?>
    
    <nav class="main-nav">
        <a href="#">GIẢM GIÁ/SALE</a>
        <a href="#">SNEAKER</a>
        <a href="#">DÉP</a>
        <a href="#">ÁO</a>
        <a href="#">QUẦN</a>
        <a href="#">BALO</a>
    </nav>

    <div class="main-banner">
        <img src="/DuAnMau/BaseExam/views/layouts/img/Capture.png.avif" alt="New Balance 574">
        <div class="banner-content">
            <div class="banner-title">New Balance 574</div>
            <a href="#" class="banner-btn">XEM NGAY</a>
        </div>
    </div>

    <h2 class="section-title">Tất cả sản phẩm</h2>
    <div class="product-list">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <a href="index.php?action=product-detail&id=<?= $product['pro_id'] ?>">
                        <img src="<?= BASE_ASSETS_UPLOADS . urlencode($product['img_cover']) ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>">
                    </a>
                    <div class="product-name">
                        <a href="index.php?action=product-detail&id=<?= $product['pro_id'] ?>">
                            <?= htmlspecialchars($product['name']) ?>
                        </a>
                    </div>
                    <div class="product-price"><?= number_format($product['price'], 0, ',', '.') ?>đ</div>
                    <small>Thương hiệu: <?= htmlspecialchars($product['brand_name']) ?></small>
                    <br>
                    
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Không có sản phẩm nào.</p>
        <?php endif; ?>
    </div>

    <?php include PATH_VIEW . 'layouts/footer.php'; ?>
</body>
</html>

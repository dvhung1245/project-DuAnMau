<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả tìm kiếm</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<?php include PATH_VIEW . 'layouts/header.php'; ?>

<main style="padding:24px;">
    <h2>Kết quả tìm kiếm cho: "<?= htmlspecialchars($_GET['q'] ?? '') ?>"</h2>

    <?php if (!empty($results)): ?>
        <div class="product-list">
            <?php foreach ($results as $product): ?>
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
                    <div class="product-price">
                        <?= number_format($product['price'], 0, ',', '.') ?>đ
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Không tìm thấy sản phẩm nào phù hợp.</p>
    <?php endif; ?>
</main>

<?php include PATH_VIEW . 'layouts/footer.php'; ?>
</body>
</html>

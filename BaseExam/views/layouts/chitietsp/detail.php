<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết sản phẩm</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
    <?php include PATH_VIEW . 'layouts/header.php'; ?>

    <div class="product-detail" style="display:flex; gap:40px; margin:40px;">
        
        <div>
            <img src="<?= BASE_ASSETS_UPLOADS . urlencode($product['img_cover']) ?>"
                 alt="<?= htmlspecialchars($product['name']) ?>"
                 width="300">
        </div>

        
        <div>
            <h1><?= htmlspecialchars($product['name']) ?></h1>

            <div>
                Thương hiệu: <strong><?= htmlspecialchars($product['brand_name']) ?></strong>
            </div>

            <div style="margin:10px 0; font-size:18px; font-weight:bold; color:red;">
                <?= number_format($product['price'], 0, ',', '.') ?>đ
            </div>

            
            <div style="margin-top:20px; display:flex; gap:15px;">
                
                <a href="index.php?action=cart-add&id=<?= $product['pro_id'] ?>">
                    <button style="padding:10px 20px; cursor:pointer;">🛒 Thêm vào giỏ hàng</button>
                </a>

                
                <a href="index.php?action=checkout&id=<?= $product['pro_id'] ?>">
                    <button style="padding:10px 20px; background:red; color:white; cursor:pointer;">🔥 Mua ngay</button>
                </a>
            </div>
        </div>
    </div>

    <?php include PATH_VIEW . 'layouts/footer.php'; ?>
</body>
</html>

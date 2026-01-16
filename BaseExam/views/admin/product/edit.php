<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm</title>
</head>
<body>
<h2>✏ Sửa sản phẩm</h2>

<!-- ✅ tên action đã sửa đúng với routes -->
<form action="index.php?action=product-edit-process" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="pro_id" value="<?= (int)$product['pro_id'] ?>">
    <input type="hidden" name="old_img_cover" value="<?= htmlspecialchars($product['img_cover'] ?? '') ?>">

    <div>
        <label>Tên sản phẩm:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name'] ?? '') ?>" required>
    </div>

    <div>
        <label>Giá:</label>
        <input type="number" name="price" value="<?= htmlspecialchars($product['price'] ?? 0) ?>" required>
    </div>

    <div>
        <label>Tồn kho:</label>
        <input type="number" name="stock" value="<?= htmlspecialchars($product['stock'] ?? 0) ?>" required>
    </div>

    <div>
        <label>Thương hiệu:</label>
        <select name="bra_id" required>
            <?php foreach ($brands as $b): ?>
                <option value="<?= (int)$b['bra_id'] ?>"
                    <?= ((int)$b['bra_id'] === (int)($product['bra_id'] ?? 0)) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($b['name'] ?? $b['brand_name'] ?? '') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label>Ảnh sản phẩm hiện tại:</label><br>
        <?php
            // URL dùng cho <img>, path dùng cho file_exists()
            $url  = 'assets/uploads/img/' . ($product['img_cover'] ?? '');
            $path = __DIR__ . '/../../../' . $url;    // ✅ đường dẫn vật lý tới file
            $exists = !empty($product['img_cover']) && file_exists($path);
        ?>
        <?php if ($exists): ?>
            <img src="<?= $url ?>" alt="<?= htmlspecialchars($product['name'] ?? '') ?>" style="max-width:100px;">
        <?php else: ?>
            <img src="assets/uploads/img/no-image.png" alt="No image" style="max-width:100px;">
        <?php endif; ?>
        <br>
        <input type="file" name="img_cover" accept="image/*">
    </div>

    <button type="submit">Cập nhật</button>
    <a href="index.php?action=product-list">Hủy</a>

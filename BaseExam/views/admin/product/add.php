<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sản phẩm</title>
</head>
<body>
<h2>➕ Thêm sản phẩm</h2>

<!-- ✅ tên action đã sửa đúng với routes -->
<form action="index.php?action=product-add-process" method="POST" enctype="multipart/form-data">
    <div>
        <label>Tên:</label>
        <input type="text" name="name" required>
    </div>

    <div>
        <label>Giá:</label>
        <input type="number" name="price" required>
    </div>

    <div>
        <label>Tồn kho:</label>
        <input type="number" name="stock" required>
    </div>

    <div>
        <label>Thương hiệu:</label>
        <select name="bra_id" required>
            <option value="">-- Chọn thương hiệu --</option>
            <?php foreach ($brands as $b): ?>
                <option value="<?= (int)$b['bra_id'] ?>">
                    <?= htmlspecialchars($b['name'] ?? $b['brand_name'] ?? '') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label>Ảnh sản phẩm:</label>
        <input type="file" name="img_cover" accept="image/*">
    </div>

    <button type="submit">Lưu</button>
    <a href="index.php?action=product-list">Hủy</a>
</form>
</body>
</html>

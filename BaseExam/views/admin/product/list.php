<?php // views/admin/product/list.php ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📦 Quản lý sản phẩm</title>
    <link rel="stylesheet" href="assets/css/product.css">
</head>
<body>
    <?php include 'views/admin/layout/header.php'; ?>
    <?php include 'views/admin/layout/slidebar.php'; ?>

    <div class="content">
        <h2>📦 Danh sách sản phẩm</h2>

        <a href="index.php?action=product-add" class="btn btn-add">+ Thêm sản phẩm</a>

        <table class="product-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Giá</th>
                    <th>Ảnh</th>
                    <th>Thương hiệu</th>
                    <th>Tồn kho</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= (int)$p['pro_id'] ?></td>
                            <td><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= number_format((float)$p['price'], 0, ',', '.') ?> đ</td>
                            <td>
                                <?php
                                    $url  = 'assets/uploads/img/' . ($p['img_cover'] ?? '');
                                    $path = __DIR__ . '/../../../' . $url;
                                    $exists = !empty($p['img_cover']) && file_exists($path);
                                ?>
                                <?php if ($exists): ?>
                                    <img src="<?= $url ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                                <?php else: ?>
                                    <img src="assets/uploads/img/no-image.png" alt="No image">
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($p['brand_name'] ?? 'Chưa có') ?></td>
                            <td><?= (int)$p['stock'] ?></td>
                            <td>
                                <a href="index.php?action=product-edit&id=<?= (int)$p['pro_id'] ?>" class="btn btn-edit">Sửa</a>
                                <a href="index.php?action=product-delete&id=<?= (int)$p['pro_id'] ?>"
                                   onclick="return confirm('Xóa sản phẩm này?')" class="btn btn-delete">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="no-data">Không có sản phẩm nào</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

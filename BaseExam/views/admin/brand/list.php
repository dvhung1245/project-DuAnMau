<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>📂 Quản lý danh mục</title>
    <link rel="stylesheet" href="assets/css/admin_brand.css">
</head>
<body>
    <?php include 'views/admin/layout/header.php'; ?>
    <div class="admin-container">
        <?php include 'views/admin/layout/slidebar.php'; ?>

        <div class="content">
            <h2>📂 Danh sách danh mục</h2>
            <a href="index.php?action=brand-add" class="btn-add">➕ Thêm danh mục</a>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên danh mục</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($brands)): ?>
                    <?php foreach ($brands as $b): ?>
                        <tr>
                            <td><?= $b['bra_id'] ?></td>
                            <td><?= htmlspecialchars($b['name']) ?></td>
                            <td>
                                <a href="index.php?action=brand-edit&id=<?= $b['bra_id'] ?>" class="btn-edit">Sửa</a>
                                <a href="index.php?action=brand-delete&id=<?= $b['bra_id'] ?>" class="btn-delete" onclick="return confirm('Xóa danh mục này?')">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align:center;">Không có danh mục nào</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

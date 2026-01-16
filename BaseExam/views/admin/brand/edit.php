<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>✏️ Sửa danh mục</title>
    <link rel="stylesheet" href="assets/css/admin_brand.css">
</head>
<body>

    <div class="content">
        <h2>✏️ Sửa danh mục</h2>

        <?php if (!empty($_GET['err']) && $_GET['err']==='empty'): ?>
            <p class="alert">Tên danh mục không được để trống.</p>
        <?php endif; ?>

        <form action="index.php?action=brand-edit-process" method="POST" class="admin-form">
            <input type="hidden" name="id" value="<?= (int)$brand['bra_id'] ?>">
            <label>Tên danh mục:</label>
            <input type="text" name="name" required
                   value="<?= htmlspecialchars($brand['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">Cập nhật</button>
            
        </form>
    </div>
</div>
</body>
</html>

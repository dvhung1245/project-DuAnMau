<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>➕ Thêm danh mục</title>
    <link rel="stylesheet" href="assets/css/admin_brand.css">
</head>
<body>
    <div class="content">
        <h2>➕ Thêm danh mục</h2>

        <?php if (!empty($_GET['err']) && $_GET['err']==='empty'): ?>
            <p class="alert">Tên danh mục không được để trống.</p>
        <?php endif; ?>

        <form action="index.php?action=brand-add-process" method="POST" class="admin-form">
            <label>Tên danh mục:</label>
            
            <input type="text" name="name" required placeholder="Nhập tên danh mục">
            <button type="submit">Lưu</button>
            <a class="btn-back" href="index.php?action=brand-list">⬅ Quay lại</a>
        </form>
    </div>
</div>
</body>
</html>

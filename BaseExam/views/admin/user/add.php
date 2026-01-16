<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/admin_user.css">
</head>
<body>
    <div class="admin-content" >
    <h2>➕ Thêm người dùng</h2>

    <?php if (!empty($_GET['err']) && $_GET['err']==='empty'): ?>
        <p style="color:#c00">Vui lòng nhập đủ thông tin.</p>
    <?php endif; ?>

    <form method="POST" action="index.php?action=user-add-process">
        <div style="margin-bottom:10px">
            <label>Username</label><br>
            <input type="text" name="username" required style="width:100%;padding:8px">
        </div>
        <div style="margin-bottom:10px">
            <label>Email</label><br>
            <input type="email" name="email" required style="width:100%;padding:8px">
        </div>
        <div style="margin-bottom:10px">
            <label>Password</label><br>
            <input type="password" name="password" required style="width:100%;padding:8px">
        </div>
        <button type="submit">Lưu</button>
        <a href="index.php?action=user-list" style="margin-left:8px">Hủy</a>
    </form>
</div>
</body>
</html>
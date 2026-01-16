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
    <h2>✏ Sửa người dùng</h2>

    <form method="POST" action="index.php?action=user-edit-process">
        <input type="hidden" name="id" value="<?= (int)$user['id_user'] ?>">
        <div >
            <label>Username</label><br>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required style="width:100%;padding:8px">
        </div>
        <div >
            <label>Email</label><br>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required style="width:100%;padding:8px">
        </div>
        <div >
            <label>Đổi mật khẩu (để trống nếu không đổi)</label><br>
            <input type="password" name="password" style="width:100%;padding:8px">
        </div>
        <button type="submit">Cập nhật</button>
        <a href="index.php?action=user-list" style="margin-left:8px">Hủy</a>
    </form>
</div>

</body>
</html>
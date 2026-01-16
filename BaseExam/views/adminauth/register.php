<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký Admin</title>
    <link rel="stylesheet" href="assets/css/adminauth.css">
</head>
<body>
<div class="auth-container">
    <h2>Đăng ký Admin</h2>

    <?php if (!empty($error)) : ?>
        <p class="error-message"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?action=admin_register-process">
        <label for="name">Họ tên:</label>
        <input id="name" type="text" name="name" required>

        <label for="email">Email:</label>
        <input id="email" type="email" name="email" required>

        <label for="password">Mật khẩu:</label>
        <input id="password" type="password" name="password" required>

        <label for="confirm">Nhập lại mật khẩu:</label>
        <input id="confirm" type="password" name="confirm" required>

        <button type="submit">Đăng ký</button>
    </form>

    <p>Đã có tài khoản? <a href="index.php?action=admin_login">Đăng nhập</a></p>
</div>
</body>
</html>

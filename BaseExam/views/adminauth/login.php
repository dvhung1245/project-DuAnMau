<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Admin</title>
    <link rel="stylesheet" href="assets/css/adminauth.css">
</head>
<body>
<div class="auth-container">
    <h2>Đăng nhập Admin</h2>

    <?php if (!empty($error)) : ?>
        <p class="error-message"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?action=admin_login-process">
        <label for="email">Email:</label>
        <input id="email" type="email" name="email" required>

        <label for="password">Mật khẩu:</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Đăng nhập</button>
    </form>

    <p>Chưa có tài khoản? <a href="index.php?action=admin_register">Đăng ký</a></p>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Đăng nhập</title>
<link rel="stylesheet" href="/DuAnMau/BaseExam/assets/css/user.css">
</head>
<body>

<form action="?action=login-process" method="post">
    <h1>Đăng nhập</h1>
    
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Mật khẩu</label>
    <input type="password" name="password" required>

    <button type="submit">Đăng nhập</button>

    <p>
        Chưa có tài khoản? 
        <a href="?action=register">Đăng ký ngay</a>
    </p>
</form>

</body>
</html>

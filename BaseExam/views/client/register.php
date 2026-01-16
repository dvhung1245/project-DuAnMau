<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Đăng ký</title>
<link rel="stylesheet" href="/DuAnMau/BaseExam/assets/css/user.css">
</head>
<body>

<form action="?action=register-process" method="post">
    <h1>Đăng ký</h1>

    <label>Họ và tên</label>
    <input type="text" name="fullname" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Mật khẩu</label>
    <input type="password" name="password" required>

    <label>Nhập lại mật khẩu</label>
    <input type="password" name="confirm_password" required>

    <button type="submit">Đăng ký</button>

    <p>
        Đã có tài khoản? 
        <a href="?action=login">Đăng nhập ngay</a>
    </p>
</form>

</body>
</html>

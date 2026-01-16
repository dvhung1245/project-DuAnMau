<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảng điều khiển</title>
    <link rel="stylesheet" href="/DuAnMau/BaseExam/assets/css/admin.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <?php include 'slidebar.php'; ?>

    <div class="content">
        <h2>Bảng điều khiển</h2>
        <p>Chào mừng <b><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></b> đến trang quản trị.</p>

    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNEAKERSTORE</title>
    <link rel="stylesheet" href="/DuAnMau/BaseExam/assets/css/style.css">
</head>
<body>
<header class="main-header">
    <div class="header-left">
        <div class="logo">
            <a href="index.php" style="text-decoration:none; color:black; font-weight:bold;">
                SNEAKERSTORE
            </a>
        </div>
    </div>

    <div class="header-center">
        <form class="search-form" action="index.php" method="get">
            <input type="hidden" name="action" value="search">
            <input
                type="text"
                name="q"
                class="search-input"
                placeholder="Search for products"
                value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                required
            >
            <button type="submit" class="search-btn">
                <span class="search-icon">&#128269;</span>
            </button>
        </form>
    </div>

    <div class="header-right">
        <?php if (!empty($_SESSION['user'])): ?>
            <span>Xin chào, <?= htmlspecialchars($_SESSION['user']['username']) ?></span>
            <a href="?action=logout" title="Đăng xuất">🚪</a>
        <?php else: ?>
            <a href="?action=login" title="Tài khoản">👤</a>
        <?php endif; ?>
        <a href="index.php?action=cart" title="Giỏ hàng">🛒</a>
    </div>
</header>

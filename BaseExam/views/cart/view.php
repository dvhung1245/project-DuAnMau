<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>🛒 Giỏ hàng</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/cart.css">
</head>
<body>
<?php include PATH_VIEW . 'layouts/header.php'; ?>

<main style="padding: 20px;">
    <h2>🛒 Giỏ hàng của bạn</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <p>Giỏ hàng trống!</p>
    <?php else: ?>
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <tr>
                <th>Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Tổng</th>
                <th>Hành động</th>
            </tr>
            <?php 
            $total = 0;
            foreach ($_SESSION['cart'] as $item): 
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
            ?>
            <tr>
                <td>
                    <img src="<?= htmlspecialchars($item['image']) ?>" 
                         alt="<?= htmlspecialchars($item['name']) ?>" 
                         width="80" height="80" style="object-fit:cover">
                </td>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                <td><?= (int)$item['quantity'] ?></td>
                <td><?= number_format($subtotal, 0, ',', '.') ?>đ</td>
                <td>
                    <a href="index.php?action=cart-remove&id=<?= urlencode($item['id']) ?>"
                       onclick="return confirm('Xóa sản phẩm này khỏi giỏ?');">❌ Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="4" align="right"><strong>Tổng cộng:</strong></td>
                <td colspan="2"><strong><?= number_format($total, 0, ',', '.') ?>đ</strong></td>
            </tr>
        </table>

        <br>
        <a href="index.php?action=cart-clear" onclick="return confirm('Xóa toàn bộ giỏ hàng?');">
            🗑 Xóa toàn bộ giỏ hàng
        </a>
    <?php endif; ?>
</main>

<?php include PATH_VIEW . 'layouts/footer.php'; ?>
</body>
</html>

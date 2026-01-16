<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/admin_user.css">

</head>
<body>
    <?php include 'views/admin/layout/header.php'; ?>
    <?php include 'views/admin/layout/slidebar.php'; ?>
    <div class="admin-content" style="padding:20px">
    <h2>Danh sách người dùng</h2>

    <div >
        <a href="index.php?action=user-add" class="btn">➕ Thêm người dùng</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th >Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($users)): foreach ($users as $u): ?>
            <tr>
                <td><?= (int)$u['id_user'] ?></td>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td>
                    <a href="index.php?action=user-edit&id=<?= (int)$u['id_user'] ?>">Sửa</a> |
                    <a href="index.php?action=user-delete&id=<?= (int)$u['id_user'] ?>" onclick="return confirm('Xóa người dùng này?')">Xóa</a>
                </td>
            </tr>
        <?php endforeach; else: ?>
            <tr><td colspan="4" >Chưa có người dùng</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>

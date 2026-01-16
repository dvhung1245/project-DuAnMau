<?php
require_once __DIR__ . '/../configs/env.php';

// Kết nối DB
try {
    $db = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";port=" . DB_PORT . ";charset=utf8",
        DB_USERNAME,
        DB_PASSWORD,
        DB_OPTIONS
    );
} catch (PDOException $e) {
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}

// Controllers
require_once PATH_CONTROLLER . 'HomeController.php';
require_once PATH_CONTROLLER . 'ClientController.php';
require_once PATH_CONTROLLER . 'AdminAuthController.php';
require_once PATH_CONTROLLER . 'ProductController.php';
require_once PATH_CONTROLLER . 'UserController.php';
require_once PATH_CONTROLLER . 'BrandController.php';
require_once PATH_CONTROLLER . 'CartController.php';
require_once PATH_CONTROLLER . 'SearchProductController.php';

// Lấy action từ URL
$action = $_GET['action'] ?? '/';

match ($action) {
    // ------------------- Client -------------------
    '/'                 => (new HomeController)->index(),
    'login'             => (new ClientController)->showLogin(),
    'login-process'     => (new ClientController)->loginProcess(),
    'register'          => (new ClientController)->showRegister(),
    'register-process'  => (new ClientController)->registerProcess(),
    'logout'            => (new ClientController)->logout(),

    // ------------------- Giỏ hàng -------------------
    'cart'        => (new CartController($db))->index(),
    'cart-add'    => (new CartController($db))->add($_GET['id'] ?? null),
    'cart-remove' => (new CartController($db))->remove($_GET['id'] ?? null),
    'cart-clear'  => (new CartController($db))->clear(),

    // ------------------- Tìm kiếm -------------------
    'search'      => (new SearchProductController($db))->search(),

    // ------------------- Quản lý sản phẩm -------------------
    'product-list'          => (new ProductController($db))->index(),
    'product-add'           => (new ProductController($db))->addForm(),
    'product-add-process'   => (new ProductController($db))->addProcess(),
    'product-edit'          => (new ProductController($db))->editForm($_GET['id'] ?? null),
    'product-edit-process'  => (new ProductController($db))->editProcess(),
    'product-delete'        => (new ProductController($db))->delete($_GET['id'] ?? null),

    // ------------------- Quản lý người dùng -------------------
    'user-list'         => (new UserController())->index(),
    'user-add'          => (new UserController())->addForm(),
    'user-add-process'  => (new UserController())->addProcess(),
    'user-edit'         => (new UserController())->editForm($_GET['id'] ?? null),
    'user-edit-process' => (new UserController())->editProcess(),
    'user-delete'       => (new UserController())->delete($_GET['id'] ?? null),

    // ------------------- Quản lý danh mục -------------------
    'brand-list'         => (new BrandController($db))->index(),
    'brand-add'          => (new BrandController($db))->addForm(),
    'brand-add-process'  => (new BrandController($db))->addProcess(),
    'brand-edit'         => (new BrandController($db))->editForm(),
    'brand-edit-process' => (new BrandController($db))->editProcess(),
    'brand-delete'       => (new BrandController($db))->delete(),

    // ------------------- Admin Auth -------------------
    'admin_login'             => (new AdminAuthController($db))->showLogin(),
    'admin_register'          => (new AdminAuthController($db))->showRegister(),
    'admin_login-process'     => (new AdminAuthController($db))->loginProcess(),
    'admin_register-process'  => (new AdminAuthController($db))->registerProcess(),
    'admin_logout'            => (new AdminAuthController($db))->logout(),
    'admin_dashboard'         => include PATH_VIEW . 'admin/layout/dashbroad.php',

    // ------------------- Chi tiết sản phẩm -------------------
    'product-detail' => (new ProductDetailController($db))->detail($_GET['id'] ?? null),

    // ------------------- 404 -------------------
    default => exit('Trang không tồn tại hoặc action sai.'),
};

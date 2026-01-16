<?php
require_once PATH_MODEL . 'UserModel.php';

class ClientController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    // Hiển thị trang đăng nhập
    public function showLogin() {
        require_once PATH_VIEW . 'client/login.php';
    }

    // Hiển thị trang đăng ký
    public function showRegister() {
        require_once PATH_VIEW . 'client/register.php';
    }

    // Xử lý đăng ký
    public function registerProcess() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $email    = trim($_POST['email'] ?? '');

            if ($this->userModel->register($username, $password, $email)) {
                header('Location: ' . BASE_URL . 'index.php?action=login&success=1');
                exit;
            } else {
                echo "Đăng ký thất bại!";
            }
        }
    }

    // Xử lý đăng nhập
    public function loginProcess() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            $user = $this->userModel->login($email, $password);
            if ($user) {
                $_SESSION['user'] = $user;
                header('Location: ' . BASE_URL . 'index.php');
                exit;
            } else {
                echo "Sai tài khoản hoặc mật khẩu!";
            }
        }
    }

    // ✅ Xử lý đăng xuất
    public function logout() {
        session_unset(); // Xóa tất cả biến session
        session_destroy(); // Hủy session
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

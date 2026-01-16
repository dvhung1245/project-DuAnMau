<?php
require_once __DIR__ . '/../models/AdminAuthModel.php';

class AdminAuthController {
    private $db;
    private $adminModel;

    public function __construct($db) {
        $this->db = $db;
        $this->adminModel = new AdminModel($db);
    }

    public function showLogin() {
        include PATH_VIEW . 'adminauth/login.php';
    }

    public function loginProcess() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $stmt = $this->db->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = $admin;
            $_SESSION['admin_name'] = $admin['name']; // ✅ Lưu tên admin
            header("Location: index.php?action=admin_dashboard");
            exit;
        } else {
            $error = "Sai email hoặc mật khẩu";
            include PATH_VIEW . 'adminauth/login.php';
        }
    }

    public function showRegister() {
        include PATH_VIEW . 'adminauth/register.php';
    }

    public function registerProcess() {
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm'] ?? '');

        if ($password !== $confirm) {
            $error = "Mật khẩu nhập lại không khớp";
            include PATH_VIEW . 'adminauth/register.php';
            return;
        }

        if ($this->adminModel->getByEmail($email)) {
            $error = "Email đã tồn tại";
            include PATH_VIEW . 'adminauth/register.php';
            return;
        }

        $this->adminModel->add($name, $email, $password);
        header('Location: index.php?action=admin_login');
    }

    public function logout() {
        unset($_SESSION['admin']);
        unset($_SESSION['admin_name']); // ✅ Xóa tên admin
        header('Location: index.php?action=admin_login');
        exit;
    }
}

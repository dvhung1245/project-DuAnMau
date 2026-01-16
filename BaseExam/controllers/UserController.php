<?php
// controllers/UserController.php
require_once PATH_MODEL . 'AdminUserModel.php';

class UserController
{
    private AdminUserModel $userModel;

    public function __construct()
    {
        $this->userModel = new AdminUserModel();
    }

    // Danh sách
    public function index(): void
    {
        $users = $this->userModel->all();
        require PATH_VIEW . 'admin/user/list.php';
    }

    // Form thêm
    public function addForm(): void
    {
        require PATH_VIEW . 'admin/user/add.php';
    }

    // Xử lý thêm
    public function addProcess(): void
    {
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $email === '' || $password === '') {
            header("Location: index.php?action=user-add&err=empty"); exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $this->userModel->create($username, $email, $hash);

        header("Location: index.php?action=user-list"); exit;
    }

    // Form sửa
    public function editForm($id): void
    {
        if (!$id) { http_response_code(400); exit('Thiếu ID'); }
        $user = $this->userModel->find((int)$id);
        if (!$user) { http_response_code(404); exit('Không tìm thấy người dùng'); }
        require PATH_VIEW . 'admin/user/edit.php';
    }

    // Xử lý sửa
    public function editProcess(): void
    {
        $id       = (int)($_POST['id'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($id <= 0 || $username === '' || $email === '') {
            http_response_code(400); exit('Thiếu dữ liệu');
        }

        $hash = $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : null;
        $this->userModel->updateOne($id, $username, $email, $hash);

        header("Location: index.php?action=user-list"); exit;
    }

    // Xóa
    public function delete($id): void
    {
        if (!$id) { http_response_code(400); exit('Thiếu ID'); }
        $this->userModel->delete((int)$id);
        header("Location: index.php?action=user-list"); exit;
    }
}

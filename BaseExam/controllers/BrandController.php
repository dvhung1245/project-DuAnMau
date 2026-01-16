<?php
require_once PATH_MODEL . 'AdminBrandModel.php';

class BrandController {
    private $brandModel;

    public function __construct($db) {
        $this->brandModel = new AdminBrandModel($db);
    }

    public function index() {
        $brands = $this->brandModel->all();
        require PATH_VIEW . 'admin/brand/list.php';
    }

    public function addForm() {
        require PATH_VIEW . 'admin/brand/add.php';
    }

    public function addProcess() {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            die("Tên danh mục không được để trống");
        }
        $this->brandModel->create($name);
        header("Location: index.php?action=brand-list");
    }

    public function editForm() {
        $id = (int)($_GET['id'] ?? 0);
        $brand = $this->brandModel->find($id);
        if (!$brand) {
            die("Danh mục không tồn tại");
        }
        require PATH_VIEW . 'admin/brand/edit.php';
    }

    public function editProcess() {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            die("Tên danh mục không được để trống");
        }
        $this->brandModel->update($id, $name);
        header("Location: index.php?action=brand-list");
    }

    public function delete() {
        $id = (int)($_GET['id'] ?? 0);
        $this->brandModel->delete($id);
        header("Location: index.php?action=brand-list");
    }
}

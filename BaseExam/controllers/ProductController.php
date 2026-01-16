<?php
require_once 'models/ProductModel.php';
require_once 'models/BrandModel.php';

class ProductController {
    private $productModel;
    private $brandModel;
    private string $uploadDir = 'assets/uploads/img/'; // << thư mục chứa ảnh

    public function __construct($db) {
        $this->productModel = new ProductModel($db);
        $this->brandModel   = new BrandModel($db);

        if (!is_dir($this->uploadDir)) {
            @mkdir($this->uploadDir, 0777, true);
        }
    }

    // Danh sách sản phẩm
    public function index() {
        $products = $this->productModel->getAll(); // đã JOIN brand -> brand_name
        include 'views/admin/product/list.php';
    }

    // Form thêm sản phẩm
    public function addForm() {
        $brands = $this->brandModel->getAll(); // SELECT bra_id, name
        include 'views/admin/product/add.php';
    }

    // Xử lý thêm sản phẩm
    public function addProcess() {
        $name   = $_POST['name']  ?? '';
        $price  = $_POST['price'] ?? 0;
        $stock  = $_POST['stock'] ?? 0;
        $bra_id = $_POST['bra_id'] ?? null;

        // Lưu file ảnh (chỉ lưu tên file vào DB)
        $img_cover = '';
        if (!empty($_FILES['img_cover']['name'])) {
            $ext = pathinfo($_FILES['img_cover']['name'], PATHINFO_EXTENSION);
            $img_cover = time() . '.' . $ext;
            move_uploaded_file($_FILES['img_cover']['tmp_name'], $this->uploadDir . $img_cover);
        }

        $this->productModel->add($name, $price, $img_cover, $bra_id, $stock);
        header('Location: index.php?action=product-list');
        exit;
    }

    // Form sửa sản phẩm
    public function editForm($id) {
        if (empty($id)) { require_once PATH_VIEW . 'errors/404.php'; return; }
        $product = $this->productModel->getById($id);
        if (!$product) { require_once PATH_VIEW . 'errors/404.php'; return; }
        $brands  = $this->brandModel->getAll();
        include 'views/admin/product/edit.php';
    }

    // Xử lý sửa sản phẩm
    public function editProcess() {
        $pro_id = $_POST['pro_id'] ?? null;
        if (empty($pro_id)) { require_once PATH_VIEW . 'errors/404.php'; return; }

        $name   = $_POST['name']  ?? '';
        $price  = $_POST['price'] ?? 0;
        $stock  = $_POST['stock'] ?? 0;
        $bra_id = $_POST['bra_id'] ?? null;

        // Ảnh mới?
        if (!empty($_FILES['img_cover']['name'])) {
            // xóa ảnh cũ nếu có
            if (!empty($_POST['old_img_cover']) && file_exists($this->uploadDir . $_POST['old_img_cover'])) {
                @unlink($this->uploadDir . $_POST['old_img_cover']);
            }
            $ext = pathinfo($_FILES['img_cover']['name'], PATHINFO_EXTENSION);
            $img_cover = time() . '.' . $ext;
            move_uploaded_file($_FILES['img_cover']['tmp_name'], $this->uploadDir . $img_cover);
        } else {
            $img_cover = $_POST['old_img_cover'] ?? '';
        }

        $this->productModel->update($pro_id, $name, $price, $img_cover, $bra_id, $stock);
        header('Location: index.php?action=product-list');
        exit;
    }

    // Xóa sản phẩm
    public function delete($id) {
        if (empty($id)) { require_once PATH_VIEW . 'errors/404.php'; return; }
        $product = $this->productModel->getById($id);
        if (!empty($product['img_cover']) && file_exists($this->uploadDir . $product['img_cover'])) {
            @unlink($this->uploadDir . $product['img_cover']);
        }
        $this->productModel->delete($id);
        header('Location: index.php?action=product-list');
        exit;
    }
}

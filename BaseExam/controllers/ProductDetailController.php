<?php
require_once PATH_MODEL . 'ProductDetailModel.php';

class ProductDetailController {
    private $model;

    public function __construct($db) {
        $this->model = new ProductDetailModel($db);
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function detail($id) {
        if (!$id) {
            exit("Thiếu ID sản phẩm");
        }
        $product = $this->model->getById($id);
        if (!$product) {
            exit("Sản phẩm không tồn tại");
        }
        // Biến $product được view sử dụng trực tiếp
        require_once PATH_VIEW . 'layouts/chitietsp/detail.php';
    }
}

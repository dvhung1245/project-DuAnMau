<?php
class ProductModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Lấy tất cả sản phẩm + tên thương hiệu
    public function getAll() {
        $sql = "SELECT p.*, b.name AS brand_name 
                FROM products p
                LEFT JOIN brands b ON p.bra_id = b.bra_id
                ORDER BY p.pro_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy sản phẩm theo ID
    public function getById($id) {
        $sql = "SELECT p.*, b.name AS brand_name 
                FROM products p
                LEFT JOIN brands b ON p.bra_id = b.bra_id
                WHERE p.pro_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([(int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm sản phẩm
    public function add($name, $price, $img_cover, $bra_id, $stock) {
        $price = (float)$price;
        $stock = (int)$stock;
        $bra_id = !empty($bra_id) ? (int)$bra_id : null;

        $sql = "INSERT INTO products (name, price, img_cover, bra_id, stock) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$name, $price, $img_cover, $bra_id, $stock]);
    }

    // Cập nhật sản phẩm
    public function update($pro_id, $name, $price, $img_cover, $bra_id, $stock) {
        $price = (float)$price;
        $stock = (int)$stock;
        $bra_id = !empty($bra_id) ? (int)$bra_id : null;

        $sql = "UPDATE products 
                SET name = ?, price = ?, img_cover = ?, bra_id = ?, stock = ? 
                WHERE pro_id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$name, $price, $img_cover, $bra_id, $stock, (int)$pro_id]);
    }

    // Xóa sản phẩm
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE pro_id = ?");
        return $stmt->execute([(int)$id]);
    }
    public function findById($id) {
    $sql = "SELECT p.*, b.name AS brand_name 
            FROM products p
            LEFT JOIN brands b ON p.bra_id = b.bra_id
            WHERE p.pro_id = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

}

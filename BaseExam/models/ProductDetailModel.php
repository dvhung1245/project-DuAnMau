<?php
class ProductDetailModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getById($id) {
        $sql = "SELECT p.*, b.name AS brand_name
                FROM products p
                LEFT JOIN brands b ON p.bra_id = b.bra_id
                WHERE p.pro_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

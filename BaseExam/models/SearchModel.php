<?php
class SearchModel {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function search(string $keyword): array {
        $sql = "SELECT pro_id, name, price, img_cover
                FROM products
                WHERE name LIKE :kw";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':kw' => "%{$keyword}%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

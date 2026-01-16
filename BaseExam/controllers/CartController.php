<?php
class CartController {
    private $db;

    public function __construct($db) {
        $this->db = $db;

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    // Trang giỏ hàng
    public function index() {
        $cart = $_SESSION['cart']; // truyền cho view dùng
        include PATH_VIEW . 'cart/view.php';
    }

    // Thêm vào giỏ
    public function add($id) {  
        if (!$id) {
            header("Location: index.php?action=cart");
            exit;
        }

        // Lấy sản phẩm từ DB
        $stmt = $this->db->prepare("SELECT pro_id, name, price, img_cover FROM products WHERE pro_id = ? LIMIT 1");
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            header("Location: index.php?action=cart");
            exit;
        }

        $key = (string)$product['pro_id'];

        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity']++;
        } else {
            $_SESSION['cart'][$key] = [
                'id'       => $product['pro_id'],
                'name'     => $product['name'],
                'price'    => (int)$product['price'],
                'image'    => 'assets/uploads/img/' . $product['img_cover'],
                'quantity' => 1,
            ];
        }

        header("Location: index.php?action=cart");
        exit;
    }

    // Xóa 1 sản phẩm khỏi giỏ
    public function remove($id) {
        if ($id !== null && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header("Location: index.php?action=cart");
        exit;
    }

    // Xóa toàn bộ giỏ
    public function clear() {
        $_SESSION['cart'] = [];
        header("Location: index.php?action=cart");
        exit;
    }
}

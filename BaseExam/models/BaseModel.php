<?php

class BaseModel
{
    protected $conn;

    public function __construct()
    {
        // Thay đổi các thông số này cho phù hợp với cấu hình của bạn
        $host = 'localhost';
        $dbname = 'dam3'; // Tên database của bạn
        $username = 'root';
        $password = '';       // Mật khẩu của bạn, thường là rỗng với Laragon

        try {
            $this->conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Lỗi kết nối cơ sở dữ liệu: " . $e->getMessage());
        }
    }
}
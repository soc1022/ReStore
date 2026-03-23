<?php
class Database {
    private $host = "127.0.0.1"; // Sử dụng IP thay vì localhost để ổn định hơn trên Mac
    private $db_name = "myshop"; // Tên database bạn đã tạo
    private $username = "root";
    private $password = "thanhlong09"; 
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            // Chuỗi kết nối PDO sạch sẽ
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
<?php
require_once 'PhamThanhLong/config/database.php';
require_once 'PhamThanhLong/models/ProductModel.php';

class ApiController {
    private $productModel;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    // Hàm trả về JSON để Modal hiển thị sản phẩm
    public function orderItems($id = null) {
        header('Content-Type: application/json');
        if (!$id) {
            echo json_encode([]);
            exit;
        }
        $items = $this->productModel->getOrderItems($id);
        echo json_encode($items);
        exit;
    }
}
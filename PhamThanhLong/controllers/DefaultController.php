<?php
class DefaultController {
    public function index() {
        // Thay vì chỉ echo chữ, hãy include giao diện danh sách sản phẩm hoặc trang chủ
        header('Location: /PHAMTHANHLONG2280601786/product');
        exit;
    }
}
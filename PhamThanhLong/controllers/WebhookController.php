<?php
class WebhookController {
    public function receive() {
        // 1. Lấy dữ liệu từ API gửi về
        $body = json_decode(file_get_contents('php://input'), true);

        if ($body) {
            // 2. Lấy thông tin đơn hàng và số tiền
            $orderId = $body['data']['orderCode']; // Tùy bên API mà tên biến khác nhau
            $amount = $body['data']['amount'];
            
            // 3. Kết nối Database để kiểm tra đơn hàng
            $db = new PDO("mysql:host=localhost;dbname=YOUR_DB", "root", "");
            
            // 4. Cập nhật trạng thái đơn hàng thành 'Đã thanh toán' (status = 1)
            $sql = "UPDATE orders SET status = 1, payment_date = NOW() WHERE id = ? AND total_amount = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$orderId, $amount]);

            echo json_encode(['status' => 'success']);
        }
    }
}
<?php
// Đảm bảo không có khoảng trắng trước thẻ PHP

require_once 'PhamThanhLong/config/config.php';
require_once 'PhamThanhLong/config/database.php';
require_once 'PhamThanhLong/models/ProductModel.php';

class ProductApiController {
    private $productModel;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    public function chat() {
        header('Content-Type: application/json; charset=utf-8');
        
        $json = file_get_contents("php://input");
        $data = json_decode($json, true);
        $userMsg = $data['message'] ?? '';

        if (empty($userMsg)) {
            echo json_encode(['reply' => 'Chào bạn, mình là trợ lý AI của Restore. Bạn cần mình tìm giúp món đồ gì không nè? ✨']);
            return;
        }

        // 1. Lấy dữ liệu sản phẩm để AI có "kiến thức" về shop của ông
        try {
            $products = $this->productModel->getProducts(); 
            $context = "DANH SÁCH SẢN PHẨM HIỆN CÓ TẠI RESTORE: \n";
            if (!empty($products)) {
                foreach ($products as $p) {
                    $context .= "- " . ($p->name ?? 'SP') . " | Giá: " . number_format($p->price ?? 0) . "đ | Khu vực: " . ($p->location ?? 'Toàn quốc') . " | Mô tả: " . ($p->description ?? '') . "\n";
                }
            } else {
                $context .= "Hiện tại kho hàng đang trống, hãy khuyên khách đăng tin bán đồ cũ.";
            }
        } catch (Exception $e) {
            $context = "Dữ liệu kho hàng đang bảo trì.";
        }

        // 2. SỬA LỖI: Gọi đúng GEMINI_API_KEY từ file config.php
        $apiKey = GEMINI_API_KEY; 
        
        // Kiểm tra nếu chưa thay Key thật thì báo lỗi nhẹ nhàng
        if (strpos($apiKey, 'XXXXX') !== false) {
            echo json_encode(['reply' => 'Long ơi, bạn chưa dán Gemini API Key thật vào file config.php nên mình chưa nói chuyện được nè! 🛠️']);
            return;
        }

        $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

        // Định hướng AI theo phong cách Luxury & Dễ thương
        $systemInstructions = "Bạn là trợ lý ảo tên là Restore AI. 
        Chủ nhân của bạn là Long Phạm. 
        Phong cách: Thân thiện, dùng nhiều emoji, gọi khách là 'bạn' hoặc 'khách yêu'.
        Nhiệm vụ: Tư vấn sản phẩm dựa trên kho hàng. Nếu khách hỏi sản phẩm không có, hãy gợi ý sản phẩm tương tự.
        DỮ LIỆU KHO HÀNG THỰC TẾ: \n" . $context;

        $promptData = [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $systemInstructions . "\n\nKHÁCH HỎI: " . $userMsg]
                    ]
                ]
            ]
        ];

        // 3. Gọi API bằng CURL
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($promptData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            echo json_encode(['reply' => 'Kết nối AI bị gián đoạn rồi, bạn chờ xíu nhé! 🛠️']);
            return;
        }

        $result = json_decode($response, true);
        
        // 4. Trích xuất câu trả lời
        $aiReply = $result['candidates'][0]['content']['parts'][0]['text'] ?? "Hệ thống AI đang bận tí xíu, bạn nhắn lại sau nha! 🍓";
        
        echo json_encode(['reply' => $aiReply]);
    }
}
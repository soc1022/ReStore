<?php
require_once 'PhamThanhLong/helpers/SessionHelper.php';
// Import file Database để sử dụng cấu hình kết nối chuẩn
require_once 'PhamThanhLong/models/Database.php'; 

class ChatController {
    private $db;

    public function __construct() {
        // Sử dụng kết nối từ class Database giống như AccountController để tránh lỗi "Connection refused"
        try {
            $this->db = (new Database())->getConnection();
        } catch (Exception $e) {
            die("Lỗi kết nối database: " . $e->getMessage());
        }
    }
    
    // Hiển thị danh sách các người đã từng nhắn tin
    public function index() {
        SessionHelper::start();
        if (!SessionHelper::isLoggedIn()) {
            header("Location: /PHAMTHANHLONG2280601786/account/login");
            exit();
        }

        $userId = $_SESSION['user_id'] ?? $_SESSION['id'];

        // Đã đổi tên bảng 'users' thành 'account' cho khớp với Database của bạn
        $stmt = $this->db->prepare("
            SELECT DISTINCT 
                u.id, u.fullname, u.username,
                (SELECT message_content FROM messages 
                 WHERE (sender_id = u.id AND receiver_id = :myId) 
                    OR (sender_id = :myId AND receiver_id = u.id) 
                 ORDER BY created_at DESC LIMIT 1) as last_msg,
                (SELECT created_at FROM messages 
                 WHERE (sender_id = u.id AND receiver_id = :myId) 
                    OR (sender_id = :myId AND receiver_id = u.id) 
                 ORDER BY created_at DESC LIMIT 1) as time
            FROM account u
            JOIN messages m ON (u.id = m.sender_id OR u.id = m.receiver_id)
            WHERE (m.sender_id = :myId OR m.receiver_id = :myId) AND u.id != :myId
            ORDER BY time DESC
        ");
        $stmt->execute(['myId' => $userId]);
        $conversations = $stmt->fetchAll(PDO::FETCH_OBJ);

        require_once 'PhamThanhLong/views/chat/index.php';
    }

    // Mở phòng chat cụ thể và lấy lịch sử tin nhắn
    public function conversation($receiverId) {
        SessionHelper::start();
        if (!SessionHelper::isLoggedIn()) {
            header("Location: /PHAMTHANHLONG2280601786/account/login");
            exit();
        }

        $senderId = $_SESSION['user_id'] ?? $_SESSION['id'];
        
        if ($senderId == $receiverId) {
            header("Location: /PHAMTHANHLONG2280601786/product");
            exit();
        }

        // Lấy thông tin người nhận từ bảng 'account'
        $stmtUser = $this->db->prepare("SELECT id, fullname FROM account WHERE id = ?");
        $stmtUser->execute([$receiverId]);
        $receiver = $stmtUser->fetch(PDO::FETCH_OBJ);

        // Lấy toàn bộ lịch sử tin nhắn giữa 2 người
        $stmtMsg = $this->db->prepare("
            SELECT * FROM messages 
            WHERE (sender_id = :sid AND receiver_id = :rid) 
               OR (sender_id = :rid AND receiver_id = :sid)
            ORDER BY created_at ASC
        ");
        $stmtMsg->execute(['sid' => $senderId, 'rid' => $receiverId]);
        $messages = $stmtMsg->fetchAll(PDO::FETCH_OBJ);

        require_once 'PhamThanhLong/views/chat/conversation.php';
    }

    // Gửi tin nhắn và lưu vào Database
    public function sendMessage() {
        SessionHelper::start();
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && SessionHelper::isLoggedIn()) {
            $senderId = $_SESSION['user_id'] ?? $_SESSION['id'];
            $receiverId = $_POST['receiver_id'];
            $message = trim(htmlspecialchars($_POST['message'] ?? ''));

            if (!empty($message) && $receiverId) {
                $stmt = $this->db->prepare("INSERT INTO messages (sender_id, receiver_id, message_content) VALUES (?, ?, ?)");
                $stmt->execute([$senderId, $receiverId, $message]);
                
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }
        }
        header("Location: /PHAMTHANHLONG2280601786/product");
    }
}
<?php
class SessionHelper {
    public static function start() {
        if (session_status() == PHP_SESSION_NONE) {
            // Cấu hình cookie an toàn cơ bản
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            
            // Dùng tên session mặc định để tránh xung đột
            session_start();
        }
    }

    public static function isLoggedIn() {
        self::start();
        return isset($_SESSION['user_id']); // Kiểm tra theo user_id chuẩn hơn username
    }

    public static function getUserId() {
        self::start();
        // Ưu tiên lấy user_id, fallback sang id nếu code cũ còn dùng
        return $_SESSION['user_id'] ?? $_SESSION['id'] ?? null;
    }

    public static function isAdmin() {
        self::start();
        if (!isset($_SESSION['role'])) return false;
        
        $role = $_SESSION['role'];
        // Kiểm tra chặt chẽ các trường hợp admin
        return ($role === 'admin' || $role === 1 || $role === '1');
    }

    // Lấy thông tin user hiện tại (trả về mảng)
    public static function getUser() {
        self::start();
        if (!self::isLoggedIn()) return null;
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'fullname' => $_SESSION['fullname'],
            'avatar' => $_SESSION['avatar'] ?? '',
            'role' => $_SESSION['role']
        ];
    }

    public static function regenerate() {
        self::start();
        session_regenerate_id(true);
    }

    // Kiểm tra nếu bị khóa thì đá văng ngay
    public static function checkStatus($userStatus) {
        if ($userStatus === 'blocked' || $userStatus === 'banned') {
            self::logout();
            // Lấy BASE_URL động hoặc cứng tùy config
            $base = defined('BASE_URL') ? BASE_URL : '/PHAMTHANHLONG2280601786';
            header("Location: $base/account/login?msg=blocked");
            exit;
        }
    }

    public static function logout() {
        self::start();
        // Xóa toàn bộ biến session
        $_SESSION = [];
        
        // Hủy cookie session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Hủy session trên server
        session_destroy();
    }
}
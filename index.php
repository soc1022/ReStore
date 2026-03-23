<?php
/**
 * FRONT-CONTROLLER: PHẠM THANH LONG - RESTORE LUXURY
 * Phiên bản: Auto-Detect (Tự động nhận diện thư mục và điều hướng)
 * Fix lỗi: Nút bấm bị kẹt do sai đường dẫn gốc.
 */

// 1. Cấu hình hiển thị lỗi
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. Khởi tạo Session & Database
require_once 'PhamThanhLong/helpers/SessionHelper.php';
SessionHelper::start();
require_once 'PhamThanhLong/config/database.php';

// 3. TỰ ĐỘNG XỬ LÝ URL (QUAN TRỌNG - FIX LỖI ĐƯỜNG DẪN)
// Lấy đường dẫn thư mục hiện tại (VD: /PHAMTHANHLONG2280601786)
// Hàm dirname($_SERVER['SCRIPT_NAME']) sẽ tự động lấy đúng tên thư mục chứa file này
$basePath = dirname($_SERVER['SCRIPT_NAME']);

// Chuẩn hóa dấu gạch chéo cho Windows (Chuyển \ thành /)
$basePath = str_replace('\\', '/', $basePath);

// Lấy URL người dùng đang truy cập
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Loại bỏ phần thư mục gốc ra khỏi URL để lấy phần định tuyến
// VD: /PHAMTHANHLONG.../account/profile -> /account/profile
if (strpos($requestUri, $basePath) === 0) {
    $path = substr($requestUri, strlen($basePath));
} else {
    $path = $requestUri;
}

$path = trim($path, '/'); // Loại bỏ dấu / ở đầu và cuối
$url = ($path !== '') ? explode('/', $path) : [];

// 4. ĐỊNH TUYẾN (ROUTING)

// Mặc định: ProductController -> index
$c_name = !empty($url[0]) ? $url[0] : 'product';
$action = !empty($url[1]) ? $url[1] : 'index';
// Lấy tham số (ID) nếu có
$params = (count($url) > 2) ? array_slice($url, 2) : [];

// Tạo tên Controller chuẩn (Viết hoa chữ cái đầu)
// VD: account -> AccountController
$controllerName = ucfirst(strtolower($c_name)) . 'Controller';
$controllerFile = "PhamThanhLong/controllers/{$controllerName}.php";

// 5. KIỂM TRA VÀ GỌI HÀM
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    if (class_exists($controllerName)) {
        $controller = new $controllerName();
        
        if (method_exists($controller, $action)) {
            // Gọi hàm và truyền tham số (nếu có)
            call_user_func_array([$controller, $action], $params);
        } else {
            // Nếu hàm không tồn tại (VD: /account/ham_linh_tinh) -> Về trang chủ
            header("Location: " . $basePath . "/product");
            exit;
        }
    } else {
        // Có file nhưng sai tên Class -> Về trang chủ
        header("Location: " . $basePath . "/product");
        exit;
    }
} else {
    // Nếu Controller không tồn tại (VD: /abc/xyz) -> Về trang chủ
    // Tránh lỗi vòng lặp nếu đang ở trang chủ rồi
    if ($c_name !== 'product') {
        header("Location: " . $basePath . "/product");
        exit;
    }
    
    // Fallback cuối cùng: Gọi trang chủ thủ công nếu không tìm thấy gì
    require_once "PhamThanhLong/controllers/ProductController.php";
    $app = new ProductController();
    $app->index();
}
?>
<?php
require_once('app/config/database.php');
require_once('app/models/CategoryModel.php');
// Thêm helper nếu cần kiểm tra quyền
require_once('PhamThanhLong/helpers/SessionHelper.php');

class CategoryApiController {
    private $categoryModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    /**
     * Lấy danh sách danh mục sản phẩm (Dùng cho API)
     * Endpoint: /api/category
     */
    public function index() {
        // Thiết lập Header trả về JSON và cho phép truy cập (CORS)
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *'); 

        try {
            $categories = $this->categoryModel->getCategories();
            
            if ($categories) {
                // Trả về danh sách danh mục thành công
                echo json_encode([
                    'status' => 'success',
                    'data' => $categories
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'status' => 'empty',
                    'message' => 'Không có danh mục nào',
                    'data' => []
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Lỗi hệ thống: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Lấy chi tiết một danh mục theo ID
     */
    public function show($id) {
        header('Content-Type: application/json');
        $category = $this->categoryModel->getCategoryById($id);
        
        if ($category) {
            echo json_encode($category);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Danh mục không tồn tại']);
        }
    }
}
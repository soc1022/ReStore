<?php
/**
 * AdminController - Quản trị hệ thống Sàn TMĐT RESTORE
 * Chức năng: Dashboard, Duyệt tin, Quản lý tài khoản, Cấm mua hàng
 */

require_once 'PhamThanhLong/config/database.php';
require_once 'PhamThanhLong/models/ProductModel.php';
require_once 'PhamThanhLong/models/AccountModel.php';
require_once 'PhamThanhLong/helpers/SessionHelper.php';

class AdminController {
    private $productModel;
    private $accountModel;
    private $db;

    public function __construct() {
        SessionHelper::start();

        // 1. Kiểm tra quyền Admin
        if (!SessionHelper::isLoggedIn() || !SessionHelper::isAdmin()) {
            header('Location: /PHAMTHANHLONG2280601786/account/login?error=unauthorized');
            exit;
        }

        try {
            $database = new Database();
            $this->db = $database->getConnection();
            $this->productModel = new ProductModel($this->db);
            $this->accountModel = new AccountModel($this->db);
        } catch (Exception $e) {
            die("Lỗi kết nối DB: " . $e->getMessage());
        }
    }

    // ==================================================
    // 1. DASHBOARD & THỐNG KÊ
    // ==================================================
    public function dashboard() {
        // Lấy dữ liệu thống kê cơ bản
        $orders = $this->productModel->getAllOrdersWithSellerPhone(); // Sử dụng hàm mới nhất từ ProductModel
        
        // Tính toán số liệu
        $newOrders = 0; $holdingMoney = 0; $totalRevenue = 0;
        if (!empty($orders)) {
            foreach ($orders as $o) {
                if ($o->status == 'pending') $newOrders++;
                if ($o->status != 'completed' && $o->status != 'cancelled') $holdingMoney += ($o->seller_receive + $o->platform_fee);
                if ($o->status == 'completed') $totalRevenue += $o->platform_fee;
            }
        }

        // Lấy dữ liệu biểu đồ
        $revenueData = ['day' => $this->productModel->getRevenueByDay()];
        
        // Lấy danh sách user mới để hiển thị widget
        $recentUsers = $this->accountModel->getRecentUsers(5);

        include 'PhamThanhLong/views/admin/dashboard.php';
    }

    // ==================================================
    // 2. QUẢN LÝ TÀI KHOẢN (XÓA VI PHẠM)
    // ==================================================
    
    // Hiển thị danh sách thành viên
    public function users() {
        $users = $this->accountModel->getAllUsers(); // Cần thêm hàm này trong AccountModel
        include 'PhamThanhLong/views/admin/users.php'; // Bạn cần tạo view này
    }

    // Xóa tài khoản vi phạm
    public function deleteUser($id) {
        if ($id) {
            // Không cho phép tự xóa chính mình
            if ($id == $_SESSION['user_id']) {
                echo "<script>alert('Không thể tự xóa tài khoản Admin đang đăng nhập!'); window.location.href='/PHAMTHANHLONG2280601786/admin/users';</script>";
                return;
            }

            if ($this->accountModel->deleteUser($id)) {
                header('Location: /PHAMTHANHLONG2280601786/admin/users?msg=user_deleted');
            } else {
                header('Location: /PHAMTHANHLONG2280601786/admin/users?msg=error');
            }
        }
    }

    // ==================================================
    // 3. DUYỆT BÀI ĐĂNG (SẢN PHẨM)
    // ==================================================
    
    // Hiển thị danh sách sản phẩm (để duyệt hoặc xóa)
    public function products() {
        $products = $this->productModel->getProducts(); // Lấy tất cả sản phẩm
        include 'PhamThanhLong/views/admin/products.php'; // Bạn cần tạo view này
    }

    // Duyệt sản phẩm (Nếu bạn có cột status cho product, vd: 0=chờ duyệt, 1=hiện)
    public function approveProduct($id) {
        // Giả sử cột is_vip hoặc status dùng để duyệt
        // Ở đây ví dụ là xóa bài vi phạm, còn duyệt thì thường là set status = 1
        // Nếu muốn xóa bài vi phạm:
        $this->deleteProduct($id);
    }

    // Xóa bài đăng vi phạm
    public function deleteProduct($id) {
        if ($this->productModel->deleteProduct($id)) { // Cần thêm hàm này trong ProductModel
             header('Location: /PHAMTHANHLONG2280601786/admin/products?msg=product_deleted');
        } else {
             header('Location: /PHAMTHANHLONG2280601786/admin/products?msg=error');
        }
    }

    // ==================================================
    // 4. XỬ LÝ ĐƠN HÀNG (TRỌNG TÀI)
    // ==================================================
    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
            $order_id = (int)$_POST['order_id'];
            $status = htmlspecialchars(trim($_POST['status']));
            
            $this->productModel->updateOrderStatus($order_id, $status);
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }
    }
}
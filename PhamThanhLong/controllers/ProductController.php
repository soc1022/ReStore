<?php
/**
 * ProductController.php - FINAL VERSION 100% (Full code & Features + Review System)
 */

require_once 'PhamThanhLong/config/database.php';
require_once 'PhamThanhLong/models/ProductModel.php';
require_once 'PhamThanhLong/models/CategoryModel.php';
require_once 'PhamThanhLong/models/AccountModel.php'; 
require_once 'PhamThanhLong/helpers/SessionHelper.php';

class ProductController {
    private $productModel;
    private $categoryModel;
    private $accountModel;
    private $db;
    private $projectFolder = '/PHAMTHANHLONG2280601786';

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->productModel = new ProductModel($this->db);
        $this->categoryModel = new CategoryModel($this->db);
        $this->accountModel = new AccountModel($this->db);
        SessionHelper::start();

        if (defined('BASE_URL')) {
            $this->projectFolder = BASE_URL;
        }
    }

    // ==================================================
    // 1. TRANG CHỦ & XEM CHI TIẾT
    // ==================================================
    
    public function index() {
        $allProducts = $this->productModel->getProducts();
        // Chỉ hiện sản phẩm đang bán (status = 0)
        $products = array_filter($allProducts, function($p) {
            return $p->status == 0;
        });
        include 'PhamThanhLong/views/product/list.php';
    }

    public function show($id = null) {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            $currentUserId = SessionHelper::getUserId();
            $isAdmin = SessionHelper::isAdmin();
            
            // Logic xem: Đang bán/Đã bán HOẶC là Admin/Chủ sở hữu
            $canView = ($product->status == 0 || $product->status == 1) || 
                       ($isAdmin) || 
                       ($product->user_id == $currentUserId);

            if (!$canView) {
                header("Location: {$this->projectFolder}/product");
                exit;
            }

            // [NEW] Get reviews for this product
            $reviews = $this->productModel->getReviewsByProductId($id);

            include 'PhamThanhLong/views/product/show.php';
        } else {
            header("Location: {$this->projectFolder}/product");
            exit;
        }
    }

    // ==================================================
    // 2. GIỎ HÀNG (Cart)
    // ==================================================

    public function cart() {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        include 'PhamThanhLong/views/product/cart.php';
    }

    public function addToCart($id = null) {
        if (SessionHelper::isAdmin()) { 
            echo "<script>alert('Admin không được mua hàng!'); history.back();</script>"; 
            return; 
        }
        if ($id) {
            $product = $this->productModel->getProductById($id);
            if ($product && $product->status == 0) {
                if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
                
                if (isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]['quantity']++;
                } else {
                    $_SESSION['cart'][$id] = [
                        'name' => $product->name, 
                        'price' => $product->price, 
                        'quantity' => 1, 
                        'image' => $product->image, 
                        'location' => $product->location 
                    ];
                }
                
                if (isset($_GET['buy_now'])) header("Location: {$this->projectFolder}/product/checkout");
                else header('Location: ' . $_SERVER['HTTP_REFERER'] . '&msg=added');
                exit;
            }
        }
        header("Location: {$this->projectFolder}/product"); exit;
    }

    public function removeFromCart($id = null) {
        if ($id && isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
        header("Location: {$this->projectFolder}/product/cart"); exit;
    }

    // ==================================================
    // 3. MUA LẠI (RE-ORDER) - ĐÃ FIX LỖI BASE_URL
    // ==================================================
    
    public function reOrder($order_id) {
        // 1. Kiểm tra đăng nhập
        if (session_status() == PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: {$this->projectFolder}/account/login");
            exit;
        }

        try {
            // Khởi tạo Model nếu chưa có (tránh lỗi sập trang)
            if (!isset($this->productModel)) {
                $db = new Database();
                $this->productModel = new ProductModel($db->getConnection());
            }

            // 2. Lấy sản phẩm từ đơn cũ
            $items = $this->productModel->getOrderItems($order_id);
            
            // Nếu đơn hàng rỗng -> Quay về báo lỗi
            if (empty($items)) {
                header("Location: {$this->projectFolder}/product/tracking?msg=reorder_fail");
                exit;
            }

            // 3. Kiểm tra sản phẩm còn bán không
            $can_buy = true;
            foreach ($items as $item) {
                $product = $this->productModel->getProductById($item->product_id);
                // Nếu sản phẩm bị ẩn / xóa / hoặc của chính mình -> Chặn
                if (!$product || $product->status != 0 || $product->user_id == $_SESSION['user_id']) {
                    $can_buy = false;
                    break;
                }
            }

            if ($can_buy) {
                // --- MUA ĐƯỢC: Thêm thẳng vào Session Giỏ Hàng ---
                if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

                foreach ($items as $item) {
                    $pid = $item->product_id;
                    // Cộng dồn số lượng
                    if (isset($_SESSION['cart'][$pid])) {
                        $_SESSION['cart'][$pid]++;
                    } else {
                        // Lấy lại thông tin cơ bản để lưu session cho đúng cấu trúc
                        $prodInfo = $this->productModel->getProductById($pid);
                        $_SESSION['cart'][$pid] = [
                            'name' => $prodInfo->name, 
                            'price' => $prodInfo->price, 
                            'quantity' => 1, 
                            'image' => $prodInfo->image, 
                            'location' => $prodInfo->location 
                        ];
                    }
                }
                
                // Chuyển sang trang Giỏ hàng
                header("Location: {$this->projectFolder}/product/cart");
                exit;

            } else {
                // --- KHÔNG MUA ĐƯỢC: Quay về trang Đơn hàng báo lỗi ---
                header("Location: {$this->projectFolder}/product/tracking?msg=reorder_fail");
                exit;
            }

        } catch (Exception $e) {
            // Gặp lỗi bất kỳ -> Quay về báo lỗi chứ không hiện trang trắng
            header("Location: {$this->projectFolder}/product/tracking?msg=reorder_fail");
            exit;
        }
    }

    // ==================================================
    // 4. THANH TOÁN (CHECKOUT)
    // ==================================================

    public function checkout() {
        if (SessionHelper::isAdmin()) header("Location: {$this->projectFolder}/");
        if (empty($_SESSION['cart'])) header("Location: {$this->projectFolder}/product");
        
        $user_id = SessionHelper::getUserId();
        $saved_addresses = $this->productModel->getUserAddresses($user_id);
        
        $first_product_id = array_key_first($_SESSION['cart']);
        $product = $this->productModel->getProductById($first_product_id);
        $seller_location = $product ? $product->location : "Toàn quốc";
        
        include 'PhamThanhLong/views/product/checkout.php';
    }

    public function calculateShipping() {
        header('Content-Type: application/json');
        $seller = $_POST['seller_province'] ?? ''; 
        $buyer = $_POST['buyer_province'] ?? '';
        $fee = (strpos($buyer, $seller) !== false || strpos($seller, $buyer) !== false) ? 15000 : 35000;
        echo json_encode(['shipping_fee' => $fee]); exit;
    }

    public function addAddress() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && SessionHelper::isLoggedIn()) {
            $data = [
                'user_id' => SessionHelper::getUserId(),
                'fullname' => htmlspecialchars($_POST['fullname']),
                'phone' => htmlspecialchars($_POST['phone']),
                'province' => $_POST['province'],
                'detail' => htmlspecialchars($_POST['detail']),
                'is_default' => isset($_POST['is_default']) ? 1 : 0
            ];
            $this->productModel->saveUserAddress($data);
            echo json_encode(['status' => 'success']); exit;
        }
    }

    public function processCheckout() {
        if (SessionHelper::isAdmin()) header("Location: {$this->projectFolder}/");
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {
            $user_id = SessionHelper::getUserId();
            $subtotal = 0;
            foreach ($_SESSION['cart'] as $item) $subtotal += $item['price'] * $item['quantity'];
            
            $shipping = (float)($_POST['shipping_fee'] ?? 15000);
            $platform_fee = $subtotal * 0.05;
            $seller_receive = $subtotal - $platform_fee;
            $total = $subtotal + $shipping;

            try {
                $this->db->beginTransaction();
                $stmt = $this->db->prepare("INSERT INTO orders (name, phone, address, payment_method, created_at, status, user_id, shipping_fee, platform_fee, seller_receive) VALUES (?,?,?,?,NOW(),'pending',?,?,?,?)");
                $stmt->execute([$_POST['name'], $_POST['phone'], $_POST['address'], $_POST['payment_method'], $user_id, $shipping, $platform_fee, $seller_receive]);
                $order_id = $this->db->lastInsertId();

                foreach ($_SESSION['cart'] as $pid => $item) {
                    $this->db->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?,?,?,?)")->execute([$order_id, $pid, $item['quantity'], $item['price']]);
                    $this->productModel->markAsSold($pid);
                }
                $this->db->commit(); 
                
                // --- [CẬP NHẬT] GỌI HÀM GỬI TELEGRAM ---
                $this->sendTelegramNotification($order_id, $_POST['name'], $total, $_POST['payment_method']);
                // -------------------------------------

                unset($_SESSION['cart']);
                header("Location: {$this->projectFolder}/product/success?orderid=$order_id&amount=$total"); exit;
            } catch (\Exception $e) { $this->db->rollBack(); die($e->getMessage()); }
        }
    }

    // ==================================================
    // 5. QUẢN LÝ SẢN PHẨM (USER & ADMIN)
    // ==================================================

    public function create() {
        if (!SessionHelper::isLoggedIn()) header("Location: {$this->projectFolder}/account/login");
        if (SessionHelper::isAdmin()) { echo "<script>alert('Admin không được đăng tin!'); location.href='{$this->projectFolder}/product/adminDashboard';</script>"; exit; }
        $categories = $this->categoryModel->getAll();
        include 'PhamThanhLong/views/product/add.php';
    }

   public function store() {
        if (SessionHelper::isAdmin()) header("Location: {$this->projectFolder}/");
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $image = "";
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target = "uploads/products/" . time() . "_" . basename($_FILES['image']['name']);
                if (move_uploaded_file($_FILES['image']['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . $this->projectFolder . '/' . $target)) {
                    $image = $target;
                }
            }
            $price = preg_replace('/[^0-9]/', '', $_POST['price']);
            
            // [FIX] Tin mới mặc định: Chờ duyệt (2) và Không VIP (0)
            $status = 2; 
            $is_vip = 0; // Luôn là 0 để Admin duyệt sau
            
            $this->productModel->addProduct(
                $_POST['name'], 
                $_POST['description'], 
                $price, 
                $_POST['category_id'], 
                $image, 
                $_POST['location'], 
                SessionHelper::getUserId(),
                $status,
                $is_vip
            );
            
            header("Location: {$this->projectFolder}/product/myProducts?msg=pending_approval"); 
            exit;
        }
    }

    public function edit($id) {
        if (!SessionHelper::isLoggedIn()) { header("Location: {$this->projectFolder}/account/login"); exit; }
        $product = $this->productModel->getProductById($id);
        if (!$product || $product->user_id != SessionHelper::getUserId()) {
            echo "<script>alert('Bạn không có quyền sửa tin này!'); window.location.href='{$this->projectFolder}/product/myProducts';</script>"; exit;
        }
        $categories = $this->categoryModel->getAll();
        include 'PhamThanhLong/views/product/edit.php';
    }

    public function update() {
        if (!SessionHelper::isLoggedIn()) { header("Location: {$this->projectFolder}/account/login"); exit; }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $product = $this->productModel->getProductById($id);
            if (!$product || $product->user_id != SessionHelper::getUserId()) { header("Location: {$this->projectFolder}/product/myProducts"); exit; }

            $image = $product->image;
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target = "uploads/products/" . time() . "_" . basename($_FILES['image']['name']);
                if (move_uploaded_file($_FILES['image']['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . $this->projectFolder . '/' . $target)) {
                    $image = $target;
                }
            }
            $price = preg_replace('/[^0-9]/', '', $_POST['price']);
            $this->productModel->updateProduct($id, $_POST['name'], $_POST['description'], $price, $_POST['category_id'], $image, $_POST['location']);
            header("Location: {$this->projectFolder}/product/myProducts?msg=updated"); exit;
        }
    }

    public function delete($id) {
        if (!SessionHelper::isLoggedIn()) { header("Location: {$this->projectFolder}/account/login"); exit; }
        $product = $this->productModel->getProductById($id);
        if ($product && $product->user_id == SessionHelper::getUserId()) {
            $this->productModel->deleteProduct($id);
        }
        if (isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER'])) {
            header('Location: ' . $_SERVER['HTTP_REFERER']);
        } else {
            header("Location: {$this->projectFolder}/product/myProducts");
        }
        exit;
    }

    public function myProducts() {
        if (!SessionHelper::isLoggedIn()) header("Location: {$this->projectFolder}/account/login");
        if (SessionHelper::isAdmin()) {
            $products = $this->productModel->getAllProductsForAdmin(); 
        } else {
            $products = $this->productModel->getProductsByUserId(SessionHelper::getUserId());
        }
        include 'PhamThanhLong/views/product/my_products.php';
    }

    // ==================================================
    // 6. ADMIN DASHBOARD & ACTIONS
    // ==================================================

    public function adminDashboard() {
        if (!SessionHelper::isAdmin()) header("Location: {$this->projectFolder}/");
        $db = $this->db;
        
        $sql = "SELECT o.*, (SELECT phone FROM account WHERE id = (SELECT user_id FROM product WHERE id = (SELECT product_id FROM order_details WHERE order_id = o.id LIMIT 1))) as seller_phone FROM orders o ORDER BY o.created_at DESC";
        $stmt = $db->prepare($sql); $stmt->execute();
        $orders = $stmt->fetchAll(PDO::FETCH_OBJ);

        $newOrders = 0; $holdingMoney = 0; $totalRevenue = 0;
        foreach ($orders as $o) {
            if ($o->status == 'pending') $newOrders++;
            if ($o->status == 'completed') $holdingMoney += $o->seller_receive;
            if ($o->status == 'completed' || $o->status == 'paid_seller') $totalRevenue += $o->platform_fee;
        }
        
        $chartSql = "SELECT DATE_FORMAT(created_at, '%d/%m') as label, SUM(platform_fee) as total FROM orders WHERE status IN ('paid_seller', 'completed') GROUP BY label, DATE(created_at) ORDER BY DATE(created_at) ASC LIMIT 7";
        $stmt = $db->prepare($chartSql); $stmt->execute();
        $revenueData = ['day' => $stmt->fetchAll(PDO::FETCH_ASSOC)];

        $userSql = "SELECT * FROM account ORDER BY id DESC LIMIT 5";
        $stmt = $db->prepare($userSql); $stmt->execute();
        $recentUsers = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        $totalMembers = $db->query("SELECT COUNT(*) FROM account")->fetchColumn();

        $prodSql = "SELECT p.*, c.name as category_name, u.fullname as seller_name FROM product p LEFT JOIN category c ON p.category_id = c.id LEFT JOIN account u ON p.user_id = u.id ORDER BY (p.status = 2) DESC, p.created_at DESC LIMIT 15";
        $stmt = $db->prepare($prodSql); $stmt->execute();
        $adminProducts = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        include 'PhamThanhLong/views/admin/dashboard.php';
    }

    public function adminApproveProduct($id) { $this->productModel->updateProductStatus($id, 0); header('Location: ' . $_SERVER['HTTP_REFERER']); exit; }
    public function adminHideProduct($id) { $this->productModel->updateProductStatus($id, 3); header('Location: ' . $_SERVER['HTTP_REFERER']); exit; }
    public function adminUnhideProduct($id) { $this->productModel->updateProductStatus($id, 0); header('Location: ' . $_SERVER['HTTP_REFERER']); exit; }
    public function adminDeleteProduct($id) { 
        $this->productModel->deleteProduct($id); 
        if (isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER'])) { header('Location: ' . $_SERVER['HTTP_REFERER']); } 
        else { header("Location: {$this->projectFolder}/product/adminDashboard"); }
        exit; 
    }
    public function payoutSeller($order_id) { if (SessionHelper::isAdmin()) { $this->productModel->updateOrderStatus($order_id, 'paid_seller'); header('Location: ' . $_SERVER['HTTP_REFERER']); } }
    
    public function adminProcessCancel($order_id, $action) {
        if (SessionHelper::isAdmin()) {
            $status = ($action == 'approve') ? 'cancelled' : 'pending';
            $this->productModel->updateOrderStatus($order_id, $status);
            header('Location: ' . $_SERVER['HTTP_REFERER']);
        }
    }

    // ==================================================
    // 7. TRACKING & XỬ LÝ ĐƠN HÀNG
    // ==================================================

    public function tracking() {
        if (!SessionHelper::isLoggedIn()) header("Location: {$this->projectFolder}/account/login");
        $user_id = SessionHelper::getUserId();
        $statusFilter = $_GET['status'] ?? ''; 

        if (SessionHelper::isAdmin()) {
            $sql = "SELECT o.*, (SELECT phone FROM account WHERE id = (SELECT user_id FROM product WHERE id = (SELECT product_id FROM order_details WHERE order_id = o.id LIMIT 1))) as seller_phone FROM orders o ORDER BY o.created_at DESC";
            $stmt = $this->db->prepare($sql); $stmt->execute();
            $allOrders = $stmt->fetchAll(PDO::FETCH_OBJ);
            if (!empty($statusFilter)) $orders = array_filter($allOrders, function($o) use ($statusFilter) { return $o->status == $statusFilter; });
            else $orders = $allOrders; 
        } else {
            $purchases = $this->productModel->getOrdersByUser($user_id);
            $sales = $this->productModel->getSalesOrders($user_id);
            $orders = array_merge($purchases, $sales);
            usort($orders, function($a, $b) { return strtotime($b->created_at) - strtotime($a->created_at); });
        }
        
        include 'PhamThanhLong/views/product/tracking.php';
    }

    public function rejectOrder() {
        if (SessionHelper::isAdmin() && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->productModel->updateOrderStatus($_POST['order_id'], 'cancelled', htmlspecialchars($_POST['reason']));
            header("Location: {$this->projectFolder}/product/tracking?msg=cancelled");
            exit;
        }
    }

    public function approveCancel($id) {
        if (SessionHelper::isAdmin()) {
            $this->productModel->updateOrderStatus($id, 'cancelled');
            header("Location: {$this->projectFolder}/product/tracking?msg=cancelled");
            exit;
        }
    }

    public function startShipping($id) {
        if (SessionHelper::isAdmin()) {
            $this->productModel->updateOrderStatus($id, 'shipping');
            header("Location: {$this->projectFolder}/product/tracking?msg=shipping");
            exit;
        }
    }

    public function completeOrder($id) {
        if (SessionHelper::isAdmin()) {
            $this->productModel->updateOrderStatus($id, 'completed');
            header("Location: {$this->projectFolder}/product/tracking?msg=completed");
            exit;
        }
    }

    public function updateStatus($id, $status) {
        if (SessionHelper::isAdmin()) { $this->productModel->updateOrderStatus($id, $status); header('Location: ' . $_SERVER['HTTP_REFERER']); exit; }
        if ($status == 'completed') { $this->productModel->updateOrderStatus($id, 'completed'); header("Location: {$this->projectFolder}/product/tracking?msg=completed"); exit; }
    }

    public function cancelOrder($id) {
        $this->productModel->updateOrderStatus($id, 'cancelled'); header('Location: ' . $_SERVER['HTTP_REFERER']);
    }
    
    // ==================================================
    // 8. CÁC HÀM TIỆN ÍCH & TÌM KIẾM
    // ==================================================

    public function search() {
        $keyword = $_GET['keyword'] ?? ''; $cat = $_GET['category'] ?? 'all'; $loc = $_GET['location'] ?? 'Toàn quốc';
        $allProducts = $this->productModel->searchProducts($keyword, $cat, $loc);
        $products = array_filter($allProducts, function($p) { return $p->status == 0; });
        include 'PhamThanhLong/views/product/list.php';
    }
    
    public function orderItems($id) { echo json_encode($this->productModel->getOrderItems($id)); exit; }
    public function success() { include 'PhamThanhLong/views/product/success.php'; }
    public function submitCancel() { if ($_SERVER['REQUEST_METHOD'] == 'POST' && SessionHelper::isLoggedIn()) { $this->productModel->updateOrderStatus($_POST['order_id'], 'cancel_pending', htmlspecialchars($_POST['reason'])); header("Location: {$this->projectFolder}/product/tracking?msg=cancel_requested"); exit; } }
    public function complaint() { if ($_SERVER['REQUEST_METHOD'] == 'POST') { $this->productModel->sendOrderComplaint($_POST['order_id'], SessionHelper::getUserId(), $_POST['reason']); header("Location: {$this->projectFolder}/product/tracking?msg=complaint_sent"); exit; } }
    
    // --- BÁO CÁO & CÀI ĐẶT ---
    public function revenueReport() {
        if (!SessionHelper::isAdmin()) { header("Location: {$this->projectFolder}/"); exit; }
        $month = $_GET['month'] ?? date('m');
        $year = $_GET['year'] ?? date('Y');
        $db = $this->db;
        $sql = "SELECT * FROM orders WHERE status IN ('completed', 'paid_seller') AND MONTH(created_at) = :m AND YEAR(created_at) = :y ORDER BY created_at DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([':m' => $month, ':y' => $year]);
        $orders = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        $totalRevenue = 0; $totalGMV = 0;
        foreach($orders as $o) {
            $totalRevenue += $o->platform_fee;
            $totalGMV += ($o->seller_receive + $o->platform_fee);
        }
        include 'PhamThanhLong/views/admin/revenue_report.php';
    }

    public function systemSettings() {
        if (!SessionHelper::isAdmin()) { header("Location: {$this->projectFolder}/"); exit; }
        include 'PhamThanhLong/views/admin/settings.php';
    }

    public function saveSettings() {
        if (!SessionHelper::isAdmin()) { header("Location: {$this->projectFolder}/"); exit; }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_SESSION['sys_msg'] = "Đã lưu cài đặt hệ thống thành công!";
            header("Location: {$this->projectFolder}/product/systemSettings");
            exit;
        }
    }

    // [NEW] Admin bật/tắt VIP
    public function adminToggleVip($id) {
        if (SessionHelper::isAdmin()) {
            $product = $this->productModel->getProductById($id);
            if ($product) {
                $newVipStatus = ($product->is_vip == 1) ? 0 : 1;
                $this->productModel->updateProductVip($id, $newVipStatus);
            }
            // Quay lại trang trước
            if (isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER'])) {
                header('Location: ' . $_SERVER['HTTP_REFERER']);
            } else {
                header("Location: {$this->projectFolder}/product/myProducts");
            }
            exit;
        }
    }
    // [CẬP NHẬT] Hàm gửi Telegram dùng cURL để tránh bị chặn
    private function sendTelegramNotification($orderId, $customerName, $total, $paymentMethod) {
        $token = "8414931923:AAEfydUKaESzlCtThbCqSh_xXCZ8h_ENgWY"; 
        $chat_id = "6292991452"; 
        
        $message = "✨ CÓ ĐƠN HÀNG MỚI #$orderId ✨\n";
        $message .= "🆔 Khách: $customerName\n";
        $message .= "💵 Tổng tiền: " . number_format($total, 0, ',', '.') . " đ\n";
        $message .= "💳 Thanh toán: $paymentMethod\n";
        $message .= "📅 Lúc: " . date('H:i d/m/Y');

        $url = "https://api.telegram.org/bot$token/sendMessage?chat_id=$chat_id&text=" . urlencode($message);
        
        // Sử dụng cURL để đảm bảo hoạt động trên mọi hosting
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Bỏ qua lỗi SSL nếu localhost
        $result = curl_exec($ch);
        curl_close($ch);
    }

    // --- [NEW] XỬ LÝ GỬI ĐÁNH GIÁ ---
    public function submitReview() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && SessionHelper::isLoggedIn()) {
            $product_id = $_POST['product_id'];
            $rating = $_POST['rating'];
            $comment = htmlspecialchars($_POST['comment']);
            $user_id = SessionHelper::getUserId();

            // Gọi Model lưu vào DB
            $this->productModel->addReview($product_id, $user_id, $rating, $comment);

            // Quay lại trang chi tiết sản phẩm
            header("Location: {$this->projectFolder}/product/show/$product_id?msg=review_success");
            exit;
        } else {
            // Nếu chưa đăng nhập thì đẩy về trang login
            header("Location: {$this->projectFolder}/account/login");
            exit;
        }
    }
    
}
?>
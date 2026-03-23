<?php
/**
 * AccountController - Phiên bản FULL TÍNH NĂNG (Đã Fix & Tối ưu)
 * Tích hợp: Login, Register, Profile, Admin Lock/Unlock, Manage Users
 */

require_once 'PhamThanhLong/config/database.php';
require_once 'PhamThanhLong/models/AccountModel.php';
require_once 'PhamThanhLong/models/ProductModel.php'; 
require_once 'PhamThanhLong/helpers/SessionHelper.php';

class AccountController {
    private $db;
    private $accountModel;
    private $productModel;

    // Đường dẫn dự án
    private $projectFolder = '/PHAMTHANHLONG2280601786';

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        
        if (!$this->db) { die("Lỗi kết nối CSDL."); }

        $this->accountModel = new AccountModel($this->db);
        $this->productModel = new ProductModel($this->db);
        SessionHelper::start();

        if (defined('BASE_URL')) {
            $this->projectFolder = BASE_URL;
        }

        // CHECK BLOCK: Bảo mật - Nếu user bị khóa thì đá ra ngoài
        if (SessionHelper::isLoggedIn()) {
            $user = $this->accountModel->getUserById(SessionHelper::getUserId());
            if ($user && isset($user->status) && ($user->status === 'blocked' || $user->status === 'banned')) {
                SessionHelper::logout();
                header("Location: {$this->projectFolder}/account/login?msg=blocked");
                exit;
            }
        }
    }

    // ==================================================
    // 1. ĐĂNG NHẬP & ĐĂNG KÝ
    // ==================================================
    public function checklogin() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim(htmlspecialchars($_POST['username']));
            $password = $_POST['password'];
            $user = $this->accountModel->getAccountByUsername($username);
            
            if ($user && password_verify($password, $user->password)) {
                if (isset($user->status) && ($user->status === 'blocked' || $user->status === 'banned')) {
                    $error = "Tài khoản của bạn đã bị KHÓA do vi phạm chính sách!";
                    include 'PhamThanhLong/views/account/login.php';
                    return;
                }

                $_SESSION['user_id'] = $user->id;
                $_SESSION['id'] = $user->id; 
                $_SESSION['username'] = $user->username;
                $_SESSION['role'] = $user->role;
                $_SESSION['fullname'] = $user->fullname; 
                $_SESSION['avatar'] = $user->avatar;
                
                if ($user->role === 'admin') {
                    header("Location: {$this->projectFolder}/product/adminDashboard");
                } else {
                    header("Location: {$this->projectFolder}/product");
                }
                exit;
            } else {
                $error = "Sai tên đăng nhập hoặc mật khẩu!";
                include 'PhamThanhLong/views/account/login.php';
            }
        }
    }

    public function login() { include 'PhamThanhLong/views/account/login.php'; }
    public function register() { include 'PhamThanhLong/views/account/register.php'; }

    public function saveregister() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = htmlspecialchars($_POST['username']);
            $fullname = htmlspecialchars($_POST['fullname']);
            $password = $_POST['password']; 
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';

            if ($this->accountModel->save($username, $fullname, $password, $email, $phone)) {
                header("Location: {$this->projectFolder}/account/login?msg=registered");
                exit;
            } else { echo "Lỗi đăng ký!"; }
        }
    }

    public function logout() { include 'PhamThanhLong/views/account/logout_confirm.php'; }

    public function logout_final() {
        SessionHelper::logout();
        header("Location: {$this->projectFolder}/product?msg=logged_out");
        exit;
    }

    // ==================================================
    // 2. QUẢN LÝ HỒ SƠ (PROFILE)
    // ==================================================
    
    public function profile() {
        if (!SessionHelper::isLoggedIn()) { header("Location: {$this->projectFolder}/account/login"); exit; }

        $user = $this->accountModel->getUserById(SessionHelper::getUserId());

        if ($user) {
            include 'PhamThanhLong/views/account/profile.php';
        } else {
            $this->logout_final();
        }
    }

    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && SessionHelper::isLoggedIn()) {
            $user_id = SessionHelper::getUserId();
            
            $avatar = $_POST['old_avatar'] ?? '';
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                $targetDir = "uploads/avatars/";
                $serverRoot = $_SERVER['DOCUMENT_ROOT'] . $this->projectFolder . '/';
                $uploadPath = $serverRoot . $targetDir;

                if (!file_exists($uploadPath)) { mkdir($uploadPath, 0777, true); }

                $extension = pathinfo($_FILES["avatar"]["name"], PATHINFO_EXTENSION);
                $newName = "avt_" . $user_id . "_" . time() . "." . $extension;
                
                if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $uploadPath . $newName)) {
                    $avatar = $targetDir . $newName;
                }
            }

            $fullname = htmlspecialchars($_POST['fullname']);
            $email = htmlspecialchars($_POST['email']);
            $phone = htmlspecialchars($_POST['phone']);
            $province = $_POST['province'] ?? '';
            $district = $_POST['district'] ?? '';
            $ward = $_POST['ward'] ?? '';
            $detail = htmlspecialchars($_POST['detail_address'] ?? '');
            $bank_name = $_POST['bank_name'] ?? '';
            $bank_card = str_replace(' ', '', $_POST['bank_card_number'] ?? '');
            $bank_owner = strtoupper($_POST['bank_owner'] ?? '');

            if (method_exists($this->accountModel, 'updateFullProfile')) {
                $this->accountModel->updateFullProfile(
                    $user_id, $fullname, $email, $phone, 
                    $province, $district, $ward, $detail, 
                    $bank_name, $bank_card, $bank_owner, $avatar
                );
            } else {
                $this->accountModel->updateProfile($user_id, $fullname, $email, $phone, $avatar);
            }
            
            $_SESSION['fullname'] = $fullname;
            $_SESSION['avatar'] = $avatar;
            
            header("Location: {$this->projectFolder}/account/profile?status=success");
            exit;
        }
    }

    public function changePassword() {
        if (!SessionHelper::isLoggedIn()) { header("Location: {$this->projectFolder}/account/login"); exit; }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $current_pass = $_POST['current_password'];
            $new_pass = $_POST['new_password'];
            $confirm_pass = $_POST['confirm_password'];

            if ($new_pass !== $confirm_pass) {
                header("Location: {$this->projectFolder}/account/profile?status=error&msg=pass_mismatch");
                exit;
            }

            $user = $this->accountModel->getUserById(SessionHelper::getUserId());
            if (password_verify($current_pass, $user->password)) {
                $this->accountModel->changePassword(SessionHelper::getUserId(), $new_pass);
                header("Location: {$this->projectFolder}/account/profile?status=success&msg=pass_changed");
            } else {
                header("Location: {$this->projectFolder}/account/profile?status=error&msg=wrong_pass");
            }
            exit;
        }
    }

    // ==================================================
    // 3. ADMIN ACTIONS (QUẢN LÝ USER)
    // ==================================================
    
    // Trang quản lý danh sách thành viên
    public function manageUsers() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        
        if (!SessionHelper::isAdmin()) { header('Location: ' . $this->projectFolder); exit; }
        
        // --- SỬA LỖI SQL: Dùng ORDER BY id DESC ---
        $db = (new Database())->getConnection();
        $stmt = $db->prepare("SELECT * FROM account ORDER BY id DESC");
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        // Đảm bảo $users luôn là mảng để tránh lỗi view
        if (!$users) { $users = []; }

        include 'PhamThanhLong/views/account/manage_users.php';
    }

    // Khóa tài khoản
    public function lockUser($id = null) {
        if (SessionHelper::isAdmin() && $id) {
            $this->accountModel->updateStatus($id, 'banned');
            header("Location: " . $_SERVER['HTTP_REFERER']); 
            exit;
        } else {
            header("Location: " . $this->projectFolder);
            exit;
        }
    }

    // Mở khóa tài khoản
    public function unlockUser($id = null) {
        if (SessionHelper::isAdmin() && $id) {
            $this->accountModel->updateStatus($id, 'active');
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit;
        } else {
            header("Location: " . $this->projectFolder);
            exit;
        }
    }

    // Xóa user (Admin Only)
    public function deleteUser($id) {
        if (!SessionHelper::isAdmin()) { header("Location: {$this->projectFolder}/"); exit; }
        if ($id) {
            $this->accountModel->deleteUser($id);
            header("Location: " . $this->projectFolder . "/product/adminDashboard");
            exit;
        }
    }
}
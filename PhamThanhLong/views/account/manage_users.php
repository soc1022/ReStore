<?php include 'PhamThanhLong/views/shares/header.php'; ?>

<style>
    /* CSS đồng bộ Dark Premium cho Modal Khóa */
    #lockAccountOverlay {
        display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        z-index: 999999;
        background-color: rgba(0, 0, 0, 0.85); 
        backdrop-filter: blur(10px);
        justify-content: center; align-items: center;
        animation: fadeIn 0.2s ease-out;
    }
    .lock-box {
        background: #1e1e1e; padding: 30px; border-radius: 25px;
        width: 90%; max-width: 380px; text-align: center;
        box-shadow: 0 20px 50px rgba(0,0,0,0.5); border: 1px solid #333;
        transform: scale(0.9); animation: popUp 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }
    @keyframes popUp { to { transform: scale(1); } }
    .lock-warning-badge { 
        display: inline-block; padding: 5px 15px; border-radius: 50px; 
        color: #fff; font-weight: 800; font-size: 0.75rem; 
        margin-bottom: 15px; text-transform: uppercase;
        background: #dc3545; box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
    }
</style>

<div class="container py-5">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-danger"><i class="fas fa-users-cog me-2"></i>QUẢN LÝ TÀI KHOẢN</h5>
            <span class="badge bg-secondary"><?= isset($users) ? count($users) : 0 ?> thành viên</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Thành viên</th>
                        <th>Email / Liên hệ</th>
                        <th>Vai trò</th>
                        <th>Ngày tham gia</th>
                        <th class="text-end pe-4">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <?php 
                                        $safeName = htmlspecialchars($u->fullname ?? 'Unknown');
                                        $safeUser = htmlspecialchars($u->username ?? 'N/A');
                                        $avatarUrl = "https://ui-avatars.com/api/?name=" . urlencode($safeName) . "&background=random&color=fff";
                                        if (!empty($u->avatar) && file_exists($u->avatar)) {
                                            $avatarUrl = BASE_URL . '/' . ltrim($u->avatar, '/');
                                        } elseif (!empty($u->avatar) && strpos($u->avatar, 'http') === 0) {
                                            $avatarUrl = $u->avatar;
                                        }
                                    ?>
                                    <img src="<?= $avatarUrl ?>" class="rounded-circle me-3 border" width="40" height="40" style="object-fit: cover;">
                                    <div>
                                        <div class="fw-bold text-dark"><?= $safeName ?></div>
                                        <small class="text-muted">@<?= $safeUser ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="text-secondary"><?= htmlspecialchars($u->email ?? 'Chưa cập nhật') ?></span></td>
                            <td>
                                <?php if(isset($u->role) && $u->role == 'admin'): ?>
                                    <span class="badge bg-danger"><i class="fas fa-user-shield me-1"></i> ADMIN</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-dark border">Member</span>
                                <?php endif; ?>
                            </td>
                            <td><?= !empty($u->created_at) ? date('d/m/Y', strtotime($u->created_at)) : '<span class="text-muted small">N/A</span>' ?></td>
                            <td class="text-end pe-4">
                                <?php if(isset($u->role) && $u->role != 'admin'): ?>
                                    <?php $isBanned = (isset($u->status) && ($u->status == 'banned' || $u->status == 'blocked')); ?>
                                    
                                    <?php if($isBanned): ?>
                                        <a href="<?= BASE_URL ?>/account/unlockUser/<?= $u->id ?>" class="btn btn-sm btn-success fw-bold shadow-sm rounded-pill px-3">
                                            <i class="fas fa-unlock-alt me-1"></i> Mở khóa
                                        </a>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-sm btn-outline-danger fw-bold rounded-pill px-3" 
                                                onclick="showLockModal('<?= $safeUser ?>', '<?= BASE_URL ?>/account/lockUser/<?= $u->id ?>')">
                                            <i class="fas fa-ban me-1"></i> Khóa
                                        </button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <small class="text-muted fst-italic">Hệ thống</small>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Chưa có thành viên nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="lockAccountOverlay">
    <div class="lock-box">
        <div class="mb-3">
            <i class="fas fa-user-slash fa-3x" style="color: #dc3545; filter: drop-shadow(0 0 10px rgba(220,53,69,0.3));"></i>
        </div>
        
        <div class="lock-warning-badge">
            <i class="fas fa-exclamation-triangle me-1"></i> Cảnh báo hệ thống
        </div>

        <h5 class="fw-bold mb-2 text-white">Khóa tài khoản?</h5>
        <p class="text-muted small mb-4 px-2">Tài khoản <strong class="text-white" id="lockTargetUser"></strong> sẽ bị chặn quyền đăng nhập vào hệ thống.</p>

        <div class="d-flex flex-column gap-2">
            <a href="#" id="confirmLockBtn" class="btn btn-danger py-2 fw-bold" style="border-radius: 12px;">Xác nhận khóa</a>
            <button onclick="closeLockModal()" class="btn btn-link text-muted text-decoration-none small fw-600">Hủy bỏ</button>
        </div>
    </div>
</div>

<script>
    function showLockModal(username, lockUrl) {
        document.getElementById('lockTargetUser').innerText = '@' + username;
        document.getElementById('confirmLockBtn').href = lockUrl;
        document.getElementById('lockAccountOverlay').style.display = 'flex';
    }

    function closeLockModal() {
        document.getElementById('lockAccountOverlay').style.display = 'none';
    }

    // Đóng khi click ngoài vùng modal
    window.onclick = function(event) {
        let overlay = document.getElementById('lockAccountOverlay');
        if (event.target == overlay) closeLockModal();
    }
</script>

<?php include 'PhamThanhLong/views/shares/footer.php'; ?>
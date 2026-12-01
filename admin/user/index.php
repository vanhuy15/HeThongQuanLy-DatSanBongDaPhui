<?php
require_once dirname(__DIR__) . '/bootstrap.php';
include '../header_admin.php';

// Thống kê người dùng qua Model User (Chuẩn MVC)
$user_stats = \Models\User::getCustomerStats();
$total_users = $user_stats['total'];
$avg_reputation = $user_stats['avg_reputation'];
$banned_users = $user_stats['banned'];

// Lấy danh sách khách hàng qua Model
$customers_list = \Models\User::getAllCustomers();
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <div>
        <h1 class="page-title">Quản lý Khách hàng</h1>
        <p class="page-subtitle">Quản lý tài khoản, phân quyền và điểm uy tín của khách hàng.</p>
    </div>
</div>

<!-- DATA TABLE CARD -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">Danh sách Khách hàng</h3>
        <span class="table-card-count">Tổng cộng: <strong><?php echo $total_users; ?></strong> tài khoản</span>
    </div>

    <div class="admin-table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>KHÁCH HÀNG</th>
                    <th>VAI TRÒ</th>
                    <th>ĐIỂM UY TÍN</th>
                    <th>TRẠNG THÁI</th>
                    <th class="col-center">THAO TÁC</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($customers_list)) : ?>
                    <?php foreach ($customers_list as $row) : 
                        $first_char = mb_substr(trim($row['ho_ten']), 0, 1, 'UTF-8');
                        $uy_tin = (int)($row['diem_uy_tin'] ?? 100);
                        $rep_level_class = ($uy_tin >= 80) ? 'rep-level-high' : (($uy_tin >= 60) ? 'rep-level-mid' : (($uy_tin >= 40) ? 'rep-level-warn' : 'rep-level-low'));
                        $avatar_file = !empty($row['avatar']) ? $row['avatar'] : '';
                        $has_avatar = !empty($avatar_file) && (file_exists(dirname(__DIR__, 2) . '/' . ltrim($avatar_file, '/')) || filter_var($avatar_file, FILTER_VALIDATE_URL));
                        $avatar_src = $has_avatar ? (filter_var($avatar_file, FILTER_VALIDATE_URL) ? $avatar_file : '/quanlysanbong/' . ltrim($avatar_file, '/')) : '';
                    ?>
                    <tr>
                        <!-- Khách hàng -->
                        <td>
                            <div class="user-cell">
                                <?php if ($has_avatar): ?>
                                    <img src="<?php echo htmlspecialchars($avatar_src); ?>" alt="<?php echo htmlspecialchars($row['ho_ten']); ?>" class="avatar-letter user-avatar-img" data-hide-on-error="1">
                                    <div class="avatar-letter avatar-teal is-hidden">
                                        <?php echo htmlspecialchars(mb_strtoupper($first_char, 'UTF-8')); ?>
                                    </div>
                                <?php else: ?>
                                    <div class="avatar-letter avatar-teal">
                                        <?php echo htmlspecialchars(mb_strtoupper($first_char, 'UTF-8')); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="user-cell-info">
                                    <span class="user-cell-name"><?php echo htmlspecialchars($row['ho_ten']); ?></span>
                                    <span class="user-cell-sub"><?php echo htmlspecialchars($row['email'] ?: $row['sdt']); ?></span>
                                </div>
                            </div>
                        </td>

                        <!-- Vai trò -->
                        <td>
                            <span class="role-chip">
                                Khách hàng
                            </span>
                        </td>

                        <!-- Điểm uy tín (Progress Bar) -->
                        <td class="rep-col-td">
                            <div class="rep-bar-row <?php echo $rep_level_class; ?>">
                                <div class="rep-bar-track">
                                    <div class="rep-bar-fill" data-width-pct="<?php echo max(0, min(100, $uy_tin)); ?>"></div>
                                </div>
                                <span class="rep-bar-score">
                                    <?php echo $uy_tin; ?>
                                </span>
                            </div>
                            <?php if (!empty($row['so_lan_bung_san']) && (int)$row['so_lan_bung_san'] > 0 && $uy_tin < 80): ?>
                                <span class="bung-count-note">
                                    Bùng <?php echo $row['so_lan_bung_san']; ?> lần
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Trạng thái -->
                        <td>
                            <?php if ($row['trang_thai'] == 'active' || is_null($row['trang_thai'])) : ?>
                                <span class="badge badge-xacnhan"><span class="badge-dot"></span> Hoạt động</span>
                            <?php elseif ($row['trang_thai'] == 'banned') : ?>
                                <span class="badge badge-huy"><span class="badge-dot"></span> Đã khóa</span>
                            <?php else : ?>
                                <span class="badge badge-hoantien"><span class="badge-dot"></span> Vô hiệu hóa</span>
                            <?php endif; ?>
                        </td>

                        <!-- Thao tác -->
                        <td class="col-center">
                            <div class="action-buttons-group is-centered">
                                <a href="sua.php?id=<?php echo $row['nguoi_dung_id']; ?>" class="btn-action-icon btn-edit" title="Chỉnh sửa thông tin">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <button type="button" class="btn-action-icon btn-rep-history" title="Xem lịch sử tín dụng" data-open-rep-history data-user-id="<?php echo (int)$row['nguoi_dung_id']; ?>">
                                    <i class="fas fa-history"></i>
                                </button>

                                <button type="button" class="btn-action-icon btn-rep-adjust" title="Quản lý điểm uy tín" data-open-adj-rep data-user-id="<?php echo (int)$row['nguoi_dung_id']; ?>" data-user-name="<?php echo htmlspecialchars($row['ho_ten']); ?>" data-user-score="<?php echo $uy_tin; ?>">
                                    <i class="fas fa-sliders-h"></i>
                                </button>

                                <?php if ($row['trang_thai'] == 'banned') : ?>
                                    <form method="POST" action="capnhat_trangthai.php" class="inline-action-form" data-confirm-native="Mở khóa tài khoản này?">
                                        <?php echo function_exists('csrf_field') ? csrf_field() : ''; ?>
                                        <input type="hidden" name="id" value="<?php echo $row['nguoi_dung_id']; ?>">
                                        <input type="hidden" name="status" value="active">
                                        <button type="submit" class="btn-action-icon btn-accept" title="Mở khóa tài khoản">
                                            <i class="fas fa-unlock"></i>
                                        </button>
                                    </form>
                                <?php else : ?>
                                    <form method="POST" action="capnhat_trangthai.php" class="inline-action-form" data-confirm-native="Khóa tài khoản này?">
                                        <?php echo function_exists('csrf_field') ? csrf_field() : ''; ?>
                                        <input type="hidden" name="id" value="<?php echo $row['nguoi_dung_id']; ?>">
                                        <input type="hidden" name="status" value="banned">
                                        <button type="submit" class="btn-action-icon btn-cancel" title="Khóa tài khoản">
                                            <i class="fas fa-lock"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" class="admin-empty-td is-compact">
                            Chưa có tài khoản khách hàng nào trong hệ thống.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Đồng bộ tự động các trận bóng đã kết thúc
syncCompletedMatchesReputation($conn);
?>
<!-- MODAL XEM LỊCH SỬ TÍN DỤNG -->
<div id="reputationHistoryModal" class="admin-modal-backdrop">
    <div class="admin-modal-panel is-lg">
        <div class="admin-modal-head is-lg">
            <h3>
                Lịch sử điểm tín dụng
            </h3>
            <button type="button" data-close-rep-modal class="admin-modal-close">&times;</button>
        </div>
        <div id="reputationModalBody" class="rep-modal-body-pad">
            <div class="rep-loading-box">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Đang tải dữ liệu lịch sử tín dụng...</p>
            </div>
        </div>
        <div class="admin-modal-foot">
            <button type="button" class="btn-outline-modern admin-modal-btn-sm" data-close-rep-modal>Đóng</button>
        </div>
    </div>
</div>

<!-- MODAL ĐIỀU CHỈNH ĐIỂM UY TÍN -->
<div id="adjustReputationModal" class="admin-modal-backdrop">
    <div class="admin-modal-panel is-sm">
        <div class="admin-modal-head">
            <h3>
                <i class="fas fa-sliders-h"></i> Quản lý điểm uy tín
            </h3>
            <button type="button" data-close-adj-rep class="admin-modal-close">&times;</button>
        </div>
        <form id="adjustReputationForm">
            <input type="hidden" name="user_id" id="adjustUserId" value="">
            <input type="hidden" name="csrf_token" id="adjustCsrfToken" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
            <div class="adj-modal-body">
                <!-- Khách hàng & Điểm hiện tại -->
                <div class="adj-user-card">
                    <div>
                        <div class="adj-label-xs">KHÁCH HÀNG</div>
                        <div id="adjustUserName" class="adj-user-name">-</div>
                    </div>
                    <div class="adj-score-align">
                        <div class="adj-label-xs">ĐIỂM HIỆN TẠI</div>
                        <div id="adjustCurrentScore" class="adj-current-score">-</div>
                    </div>
                </div>

                <!-- Khôi phục nhanh 100đ -->
                <div class="adj-quick-reset-box">
                    <div>
                        <div class="adj-quick-title">Khôi phục nhanh 100đ</div>
                        <div class="adj-quick-desc">Reset về 100 điểm & xóa số lần bùng sân</div>
                    </div>
                    <button type="button" id="btnQuickResetRep" class="btn-quick-reset-rep">
                        <i class="fas fa-undo"></i> Reset 100đ
                    </button>
                </div>

                <!-- Tùy chỉnh điểm -->
                <div class="adj-field">
                    <label for="adjustNewScore" class="adj-field-label">Điểm mới tùy chỉnh (0 - 100):</label>
                    <input type="number" id="adjustNewScore" name="new_score" min="0" max="100" required class="adj-input-score">
                </div>
                <div class="adj-field">
                    <label for="adjustReason" class="adj-field-label">Lý do điều chỉnh (Ghi nhật ký kiểm toán):</label>
                    <textarea id="adjustReason" name="reason" rows="3" placeholder="Ví dụ: Khách đã thanh toán bù tiền cọc hoặc được ân xá" required class="adj-textarea-reason"></textarea>
                </div>
            </div>
            <div class="adj-modal-footer">
                <button type="button" class="btn-outline-modern adj-btn-cancel" data-close-adj-rep>Hủy</button>
                <button type="submit" id="btnSubmitAdjustRep" class="adj-btn-submit">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

<?php include '../footer_admin.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/menu.php'; ?>

<?php
    $userAvatar = !empty($user['avatar']) ? $user['avatar'] : 'images/avatar/default_avatar.svg';
    $score = (int)($user['diem_uy_tin'] ?? 100);
    $penalty_count = (int)($user['so_lan_bung_san'] ?? 0);
    
    if ($score >= 80) {
        $tier_name = "Uy Tín Xuất Sắc";
        $tier_class = "tier-excellent";
        $tier_desc = "Được phép đặt sân bằng Tiền mặt và Chuyển khoản.";
    } elseif ($score >= 60) {
        $tier_name = "Uy Tín Tiêu Chuẩn";
        $tier_class = "tier-standard";
        $tier_desc = "Tài khoản tốt. Thi đấu đúng giờ để nâng hạng.";
    } elseif ($score >= 40) {
        $tier_name = "Cảnh Báo Uy Tín";
        $tier_class = "tier-warning";
        $tier_desc = "Khóa thanh toán Tiền mặt. Bắt buộc Chuyển khoản.";
    } else {
        $tier_name = "Hạn Chế Đặt Sân";
        $tier_class = "tier-restricted";
        $tier_desc = "Điểm uy tín dưới 40đ. Quyền đặt sân tạm dừng, vui lòng liên hệ Admin để được điều chỉnh điểm uy tín.";
    }
    $rep_score_level = ($score >= 80) ? 'is-high' : (($score >= 60) ? 'is-mid' : 'is-low');
?>

<div class="profile-page-wrapper">
    
    <!-- User Profile Header Banner -->
    <div class="profile-banner">
        <!-- Interactive Avatar Container -->
        <div class="avatar-upload-wrapper" id="avatarUploadContainer" title="Nhấp để thay đổi ảnh đại diện">
            <img src="<?php echo htmlspecialchars($userAvatar); ?>" alt="Avatar" id="userProfileAvatarImg" class="user-main-avatar" data-fallback-src="images/avatar/default_avatar.svg">
            <div class="avatar-overlay">
                <i class="fas fa-camera"></i>
                <span>Đổi ảnh</span>
            </div>
            <div class="avatar-spinner" id="avatarSpinner">
                <i class="fas fa-spinner fa-spin"></i>
            </div>
            <input type="file" id="avatarFileInput" accept="image/png, image/jpeg, image/jpg, image/webp" class="is-hidden">
        </div>

        <div class="profile-info">
            <h1><?php echo htmlspecialchars($user['ho_ten']); ?></h1>
            <p>
                <span>@<?php echo htmlspecialchars($user['ten_dang_nhap']); ?></span>
                <span>•</span>
                <span><?php echo htmlspecialchars($user['sdt'] ?? ''); ?></span>
                <span>•</span>
                <span><?php echo htmlspecialchars($user['email'] ?? ''); ?></span>
            </p>
        </div>
    </div>

    <!-- Alert Messages (AJAX & Server) -->
    <div id="ajaxAlertContainer"></div>

    <!-- 4 Quick Stats Bar -->
    <div class="profile-stats-grid">
        <div class="profile-stat-box">
            <span class="stat-label">Điểm uy tín</span>
            <span class="stat-value <?php echo $tier_class; ?>"><?php echo $score; ?>/100</span>
        </div>
        <div class="profile-stat-box">
            <span class="stat-label">Tổng lượt đặt</span>
            <span class="stat-value"><?php echo (int)($user_stats['total_bookings'] ?? 0); ?></span>
        </div>
        <div class="profile-stat-box">
            <span class="stat-label">Trận hoàn thành</span>
            <span class="stat-value stat-completed"><?php echo (int)($user_stats['completed_bookings'] ?? 0); ?></span>
        </div>
        <div class="profile-stat-box">
            <span class="stat-label">Đơn đã hủy</span>
            <span class="stat-value stat-cancelled"><?php echo (int)($user_stats['cancelled_bookings'] ?? 0); ?></span>
        </div>
    </div>

    <!-- Reputation Score Tier Card -->
    <div class="tier-card <?php echo $tier_class; ?>">
        <div class="tier-header">
            <div>
                <h3 class="tier-title">
                    Hạng: <?php echo $tier_name; ?>
                </h3>
                <p class="tier-desc">
                    <?php echo $tier_desc; ?>
                </p>
            </div>
            
            <div class="tier-score-container tier-score-col">
                <?php if ($penalty_count > 0 && $score < 80): ?>
                    <div class="tier-penalty has-mb">
                        Từng bùng sân: <?php echo $penalty_count; ?> lần
                    </div>
                <?php endif; ?>

                <button type="button" id="openUserRepModalBtn" class="btn-rep-history">
                    Lịch sử điểm
                </button>
            </div>
        </div>
        <!-- Progress Bar -->
        <div class="tier-progress-bg">
            <div class="tier-progress-bar" data-width-pct="<?php echo max(5, $score); ?>"></div>
        </div>
    </div>

    <!-- Main Content: Two Distinct Form Cards -->
    <div class="profile-forms-grid">
        
        <!-- CARD 1: Cập nhật thông tin cá nhân -->
        <div class="profile-card-box">
            <div class="profile-card-header">
                <h2>Thông tin cá nhân</h2>
                <p>Cập nhật họ tên, số điện thoại và email nhận hóa đơn</p>
            </div>

            <?php if(!empty($info_success)): ?>
                <div class="success-box mb-1rem">
                    <?php echo htmlspecialchars($info_success); ?>
                </div>
            <?php endif; ?>

            <?php if(!empty($info_error)): ?>
                <div class="error mb-1rem">
                    <?php echo htmlspecialchars($info_error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php?controller=User&action=profile" id="infoForm">
                <?php echo function_exists("csrf_field") ? csrf_field() : ""; ?>
                <input type="hidden" name="update_profile_info" value="1">

                <div class="form-group">
                    <label>Tên đăng nhập</label>
                    <input type="text" value="<?php echo htmlspecialchars($user['ten_dang_nhap']); ?>" disabled>
                    <small class="form-help-note">Tên đăng nhập cố định không thể thay đổi</small>
                </div>

                <div class="form-group">
                    <label>Họ và tên <span class="required-mark">*</span></label>
                    <input type="text" name="ho_ten" value="<?php echo htmlspecialchars($user['ho_ten']); ?>" required placeholder="Ví dụ: Hoàng Văn Huy">
                </div>

                <div class="form-group">
                    <label>Số điện thoại <span class="required-mark">*</span></label>
                    <input type="text" name="sdt" id="sdtInput" value="<?php echo htmlspecialchars($user['sdt'] ?? ''); ?>" required pattern="[0-9]{10}" placeholder="Nhập 10 chữ số">
                </div>

                <div class="form-group">
                    <label>Email liên hệ & hóa đơn <span class="required-mark">*</span></label>
                    <input type="email" name="email" id="emailInput" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required placeholder="Ví dụ: name@gmail.com">
                </div>

                <div class="profile-form-footer">
                    <button type="submit" class="btn-save">
                        Lưu thông tin cá nhân
                    </button>
                </div>
            </form>
        </div>

        <!-- CARD 2: Bảo mật & Đổi mật khẩu -->
        <div class="profile-card-box">
            <div class="profile-card-header">
                <h2>Đổi mật khẩu</h2>
                <p>Bảo vệ tài khoản bằng mật khẩu mạnh ít nhất 6 ký tự</p>
            </div>

            <?php if(!empty($password_success)): ?>
                <div class="success-box mb-1rem">
                    <?php echo htmlspecialchars($password_success); ?>
                </div>
            <?php endif; ?>

            <?php if(!empty($password_error)): ?>
                <div class="error mb-1rem">
                    <?php echo htmlspecialchars($password_error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php?controller=User&action=profile" id="passwordForm">
                <?php echo function_exists("csrf_field") ? csrf_field() : ""; ?>
                <input type="hidden" name="change_password" value="1">

                <div class="form-group">
                    <label>Mật khẩu hiện tại <span class="required-mark">*</span></label>
                    <div class="password-input-wrap">
                        <input type="password" name="mk_cu" id="mk_cu" required placeholder="Nhập mật khẩu đang dùng" class="input-with-toggle">
                        <button type="button" data-toggle-pass="mk_cu" class="btn-toggle-pass-inline" aria-label="Hiện mật khẩu" tabindex="-1">
                            <i class="far fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Mật khẩu mới <span class="required-mark">*</span></label>
                    <div class="password-input-wrap">
                        <input type="password" name="mk_moi" id="mk_moi" required placeholder="Tối thiểu 6 ký tự" class="input-with-toggle">
                        <button type="button" data-toggle-pass="mk_moi" class="btn-toggle-pass-inline" aria-label="Hiện mật khẩu" tabindex="-1">
                            <i class="far fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Xác nhận mật khẩu mới <span class="required-mark">*</span></label>
                    <div class="password-input-wrap">
                        <input type="password" name="mk_xac_nhan" id="mk_xac_nhan" required placeholder="Nhập lại mật khẩu mới" class="input-with-toggle">
                        <button type="button" data-toggle-pass="mk_xac_nhan" class="btn-toggle-pass-inline" aria-label="Hiện mật khẩu" tabindex="-1">
                            <i class="far fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="profile-form-footer">
                    <button type="submit" class="btn-save">
                        Cập nhật mật khẩu
                    </button>
                </div>
            </form>
        </div>

    </div>

    <!-- MODAL XEM LỊCH SỬ TÍN DỤNG USER -->
    <div id="userReputationModal" class="rep-modal-overlay">
        <div class="rep-modal-box">
            
            <!-- HEADER -->
            <div class="rep-modal-header">
                <h3>
                    Lịch Sử Điểm Tín Dụng
                </h3>
                <button type="button" data-close-rep-modal class="rep-modal-close">&times;</button>
            </div>
            
            <!-- BODY -->
            <div class="rep-modal-body">
                <!-- TOP USER INFO -->
                <div class="rep-user-summary">
                    <div>
                        <h4><?php echo htmlspecialchars($user['ho_ten']); ?></h4>
                        <span class="rep-user-contact"><?php echo htmlspecialchars($user['email'] ?: $user['sdt']); ?></span>
                    </div>
                    <div class="rep-score-box">
                        <div class="rep-score-align">
                            <span class="rep-score-label">Điểm hiện tại</span>
                            <strong class="rep-score-val <?php echo $rep_score_level; ?>">
                                <?php echo $score; ?>/100
                            </strong>
                        </div>
                    </div>
                </div>

                <!-- LOG TABLE -->
                <?php if (isset($reputation_history) && $reputation_history->num_rows > 0): ?>
                    <?php $total_user_logs = $reputation_history->num_rows; ?>
                    <div class="rep-table-wrap">
                        <table class="rep-table">
                            <thead>
                                <tr>
                                    <th class="col-time">THỜI GIAN</th>
                                    <th class="col-delta">BIẾN ĐỘNG</th>
                                    <th class="col-after">ĐIỂM SAU CÙNG</th>
                                    <th class="col-note">NỘI DUNG CHI TIẾT</th>
                                </tr>
                            </thead>
                            <tbody id="userRepLogTableBody">
                                <?php 
                                $reputation_history->data_seek(0);
                                $u_idx = 0;
                                while($rh = $reputation_history->fetch_assoc()): 
                                    $u_idx++;
                                    $pts = (int)$rh['so_diem'];
                                    if ($pts > 0) {
                                        $badge_cls = "is-pos";
                                        $badge_txt = "+" . $pts . " đ";
                                    } elseif ($pts < 0) {
                                        $badge_cls = "is-neg";
                                        $badge_txt = $pts . " đ";
                                    } else {
                                        $badge_cls = "is-zero";
                                        $badge_txt = "0 đ";
                                    }
                                ?>
                                <tr class="user-rep-row" data-index="<?php echo $u_idx; ?>">
                                    <td class="rep-cell-time">
                                       <?php echo date('d/m/Y H:i', strtotime($rh['ngay_tao'])); ?>
                                    </td>
                                    <td class="rep-cell-delta">
                                        <span class="rep-delta-badge <?php echo $badge_cls; ?>"><?php echo $badge_txt; ?></span>
                                    </td>
                                    <td class="rep-cell-after">
                                        <?php echo $rh['diem_sau_cung']; ?>/100
                                    </td>
                                    <td class="rep-cell-note">
                                        <?php echo htmlspecialchars($rh['ghi_chu']); ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINATION CONTROLS -->
                    <div class="rep-pagination-bar">
                        <span id="userRepPaginationInfo" class="rep-pagination-info">
                            Hiển thị 1 - 5 / <?php echo $total_user_logs; ?> bản ghi
                        </span>
                        <div id="userRepPaginationBtns" class="rep-pagination-btns"></div>
                    </div>
                <?php else: ?>
                    <p class="rep-empty-note">Chưa có dữ liệu biến động điểm nào.</p>
                <?php endif; ?>
            </div>

            <!-- FOOTER -->
            <div class="rep-modal-footer">
                <button type="button" data-close-rep-modal class="rep-btn-close">Đóng</button>
            </div>
        </div>
    </div>

</div>

<script src="assets/js/profile.js?v=1.0.2"></script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

<?php
/**
 * View Thanh toán đặt sân (Pure PHP MVC)
 *
 * @var array $dat_san
 * @var int $dat_san_id
 * @var array|null $existing_payment
 * @var int|null $remaining_seconds
 * @var string|null $error
 * @var bool|null $is_cash_locked
 * @var string|null $bank_id
 * @var string|null $bank_name
 * @var string|null $stk
 * @var string|null $chu_tk
 * @var string|null $noidung_ck
 * @var int|null $so_tien_ck
 * @var string|null $qr_url
 */

// Fallback an toàn cho static analyzer và view rendering
$dat_san = $dat_san ?? [];
$dat_san_id = $dat_san_id ?? (int)($_GET['dat_san_id'] ?? 0);
$existing_payment = $existing_payment ?? null;
$remaining_seconds = $remaining_seconds ?? 0;
$error = $error ?? null;
$is_cash_locked = $is_cash_locked ?? false;
$bank_id = $bank_id ?? (getenv('VIETQR_BANK_ID') ?: "MB");
$bank_name = $bank_name ?? (getenv('VIETQR_BANK_NAME') ?: "MB Bank");
$stk = $stk ?? (getenv('VIETQR_ACCOUNT_NO') ?: "000000000000");
$chu_tk = $chu_tk ?? (getenv('VIETQR_ACCOUNT_NAME') ?: "SAN BONG PITCH");
$noidung_ck = $noidung_ck ?? ("DATSAN " . $dat_san_id);
$so_tien_ck = $so_tien_ck ?? (int)($dat_san['gia_tien'] ?? 0);

if (empty($qr_url) && class_exists('\Services\VietQR')) {
    $qr_url = \Services\VietQR::generateUrl($dat_san_id, $so_tien_ck, $bank_id, $stk, $chu_tk, 'qr_only.svg');
} else {
    $qr_url = $qr_url ?? '';
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/menu.php';
?>

<div class="thanhtoan-container thanhtoan-horizontal">
    <div class="thanhtoan-header">
        <h2>Thanh toán đặt sân</h2>
        <div class="pitch-name-badge">
            <?php echo (stripos($dat_san['ten_san'] ?? '', 'sân') === 0) ? htmlspecialchars($dat_san['ten_san']) : 'Sân ' . htmlspecialchars($dat_san['ten_san'] ?? ''); ?>
            <?php if (!empty($dat_san['ten_san_con'])): ?>
                • Sân con <?php echo htmlspecialchars($dat_san['ten_san_con']); ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($dat_san['trang_thai'] === 'Đã hủy'): ?>
        <div class="payment-expired-card is-cancelled">
            <h3>Đơn đặt sân đã bị hủy</h3>
            <p>Đơn đặt sân #<?php echo $dat_san_id; ?> đã quá thời gian giữ chỗ 10 phút chưa hoàn tất thanh toán.</p>
        </div>
    <?php else: ?>
        <!-- 10-Minute Countdown Banner -->
        <?php if (!empty($error)): ?>
            <div class="error payment-error-alert">
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <?php if (!$existing_payment): ?>
            <?php
            $user_diem_uy_tin = (int)($dat_san['diem_uy_tin'] ?? 100);
            $is_cash_locked = ($user_diem_uy_tin < 60);
            ?>
            <form method="POST" id="formThanhToan" class="thanhtoan-layout-grid" data-booking-id="<?php echo (int)$dat_san_id; ?>">
                <?php echo function_exists("csrf_field") ? csrf_field() : ""; ?>

                <!-- CỘT TRÁI: THÔNG TIN ĐƠN, ĐẾM NGƯỢC & PHƯƠNG THỨC -->
                <div class="payment-left-col">
                    <div class="payment-countdown">
                        <i class="fas fa-clock payment-countdown-icon"></i>
                        <span>Thời gian giữ chỗ còn lại: <strong id="countdownTimer" data-remaining-seconds="<?php echo max(0, (int)($remaining_seconds ?? 0)); ?>" data-cash-locked="<?php echo (!empty($is_cash_locked) && $is_cash_locked) ? '1' : '0'; ?>">--:--</strong></span>
                    </div>

                    <div class="thongtin-datsan">
                        <div class="booking-info-row">
                            <span class="info-label">Ngày đá:</span>
                            <span class="info-value"><?php echo date("d/m/Y", strtotime($dat_san['ngay_dat'])); ?></span>
                        </div>
                        <div class="booking-info-row">
                            <span class="info-label">Khung giờ:</span>
                            <span class="info-value"><?php echo date("H:i", strtotime($dat_san['gio_bat_dau'])) . " - " . date("H:i", strtotime($dat_san['gio_ket_thuc'])); ?></span>
                        </div>
                        <div class="booking-info-row">
                            <span class="info-label">Loại sân:</span>
                            <span class="info-value"><?php echo ($dat_san['loai_san_dat'] === 'san_7') ? 'Sân 7 người (Ghép)' : 'Sân 5 người'; ?></span>
                        </div>
                        <div class="booking-info-row price-row">
                            <span class="info-label">Tổng thanh toán:</span>
                            <span class="price-highlight"><?php echo number_format($dat_san['gia_tien']); ?> VNĐ</span>
                        </div>
                    </div>

                    <div class="payment-selection-box">
                        <h3 class="payment-method-title">Chọn hình thức thanh toán:</h3>
                        <div class="payment-methods">
                            <?php if ($is_cash_locked): ?>
                                <div class="payment-card locked" id="cardTienMat" data-payment-method="tien_mat" title="Khóa do điểm uy tín dưới 60">
                                    <input type="radio" name="phuong_thuc" id="radioTienMat" value="tien_mat" disabled class="payment-radio-hidden">
                                    <div class="payment-card-content">
                                        <i class="fas fa-ban payment-card-icon"></i>
                                        <strong class="payment-card-title">Tiền mặt</strong>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="payment-card" id="cardTienMat" data-payment-method="tien_mat">
                                    <input type="radio" name="phuong_thuc" id="radioTienMat" value="tien_mat" class="payment-radio-hidden">
                                    <div class="payment-card-content">
                                        <i class="fas fa-money-bill-wave payment-card-icon"></i>
                                        <strong class="payment-card-title">Tiền mặt</strong>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="payment-card" id="cardChuyenKhoan" data-payment-method="chuyen_khoan">
                                <input type="radio" name="phuong_thuc" id="radioChuyenKhoan" value="chuyen_khoan" class="payment-radio-hidden">
                                <div class="payment-card-content">
                                    <i class="fas fa-qrcode payment-card-icon"></i>
                                    <strong class="payment-card-title">Chuyển khoản</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Nút xác nhận tiền mặt (chỉ hiện khi chọn tiền mặt, căn giữa) -->
                    <div id="submitBtnWrapper" class="payment-submit-wrapper is-hidden">
                        <button type="submit" id="btnSubmitPayment" class="btn-submit btn-confirm-cash">
                            <span id="submitBtnText">Xác nhận đặt sân</span>
                        </button>
                    </div>
                </div>

                <!-- CỘT PHẢI: KHUNG VIETQR & THÔNG TIN CHUYỂN KHOẢN HOẶC HƯỚNG DẪN -->
                <div class="payment-right-col">
                    <!-- Trạng thái khi chưa chọn phương thức -->
                    <div id="emptyGuideBox" class="unselected-guide-box">
                        <div class="guide-hand-icon">👉</div>
                        <h4>Vui lòng chọn hình thức thanh toán</h4>
                        <p>Hãy nhấp chọn <strong>Tiền mặt</strong> hoặc <strong>Chuyển khoản</strong> ở cột bên cạnh để tiếp tục.</p>
                    </div>

                    <!-- Khung VietQR khi chọn QR -->
                    <div id="chuyenKhoanBox" class="is-hidden">
                        <?php
                        if (empty($qr_url) && class_exists('\Services\VietQR')) {
                            $qr_url = \Services\VietQR::generateUrl($dat_san_id, $so_tien_ck, $bank_id, $stk, $chu_tk, 'qr_only.svg');
                        }
                        ?>
                        <div class="qr-container-horizontal">
                            <div class="qr-frame-wrapper">
                                <div class="qr-frame">
                                    <img src="<?php echo $qr_url; ?>" alt="Mã QR Chuyển khoản" class="qr-image" loading="eager" crossorigin="anonymous" draggable="true" title="Quét mã VietQR thanh toán tự động">
                                </div>
                            </div>

                            <!-- Thông tin chuyển khoản chi tiết nếu khách không quét được QR -->
                            <div class="qr-detail-box">
                                <div class="qr-detail-row">
                                    <span class="lbl">Ngân hàng:</span>
                                    <strong class="val"><?php echo htmlspecialchars($bank_name); ?></strong>
                                </div>
                                <div class="qr-detail-row">
                                    <span class="lbl">Số tài khoản:</span>
                                    <div class="qr-val-with-action">
                                        <strong id="stkText" class="val val-stk"><?php echo htmlspecialchars($stk); ?></strong>
                                        <button type="button" class="qr-copy-btn" data-copy-target="stkText" title="Sao chép số tài khoản">
                                            <i class="far fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="qr-detail-row">
                                    <span class="lbl">Chủ tài khoản:</span>
                                    <strong class="val val-uppercase"><?php echo htmlspecialchars($chu_tk); ?></strong>
                                </div>
                                <div class="qr-detail-row">
                                    <span class="lbl">Số tiền:</span>
                                    <strong class="val val-amount"><?php echo number_format($so_tien_ck); ?> VNĐ</strong>
                                </div>
                                <div class="qr-detail-row highlight-noidung">
                                    <span class="lbl">Nội dung CK:</span>
                                    <div class="qr-val-with-action">
                                        <strong id="noiDungText" class="val val-noidung"><?php echo htmlspecialchars($noidung_ck); ?></strong>
                                        <button type="button" class="qr-copy-btn" data-copy-target="noiDungText" title="Sao chép nội dung chuyển khoản">
                                            <i class="far fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Box hướng dẫn thanh toán khi chọn Tiền mặt -->
                    <div id="cashGuideBox" class="cash-guide-panel is-hidden">
                        <div class="cash-icon-circle">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h4>Thanh toán tiền mặt</h4>
                        <p>Thanh toán trực tiếp tại quầy tiếp tân khi nhận sân hoặc sau trận đấu.</p>
                        <div class="cash-warning-note">
                            <strong>Lưu ý:</strong> Có mặt trước giờ đá 10 phút. Bùng sân sẽ bị trừ 25 điểm uy tín và khóa tài khoản theo quy định.
                        </div>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <div class="payment-success-card payment-success-card--standalone">
                <div class="payment-success-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h3 class="payment-success-title">
                    <?php if ($existing_payment['phuong_thuc'] == 'chuyen_khoan'): ?>
                        THANH TOÁN THÀNH CÔNG!
                    <?php else: ?>
                        GIỮ CHỖ SÂN THÀNH CÔNG!
                    <?php endif; ?>
                </h3>
                <p class="payment-success-method">
                    Phương thức:
                    <strong>
                        <?php
                        if ($existing_payment['phuong_thuc'] == 'chuyen_khoan') echo 'Chuyển khoản (Đã xác nhận)';
                        else echo 'Tiền mặt';
                        ?>
                    </strong>
                </p>
                <p class="payment-success-note">
                    Thông tin đơn đặt sân và hóa đơn đã được cập nhật vào tài khoản của bạn.
                </p>
                <div class="payment-success-actions">
                    <a href="index.php?controller=User&action=history" class="btn-action-primary btn-action-sm-gap">
                        <i class="fas fa-history"></i> Lịch sử đặt sân
                    </a>
                    <a href="index.php" class="btn-action-outline btn-action-sm-gap">
                        <i class="fas fa-home"></i> Về trang chủ
                    </a>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<script src="assets/js/payment.js?v=1.0.4"></script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
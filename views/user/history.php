<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/menu.php'; ?>

<div class="history-container">
    <div class="history-header-bar">
        <div>
            <h2>Lịch sử đặt sân</h2>
            <div class="history-filter-tabs">
                <?php 
                    $base_url = "index.php?controller=User&action=history";
                    if(!empty($tu_ngay)) $base_url .= "&tu_ngay=".urlencode($tu_ngay);
                    if(!empty($den_ngay)) $base_url .= "&den_ngay=".urlencode($den_ngay);
                    $current_tt = $trang_thai ?? '';
                ?>
                <a href="<?php echo $base_url; ?>" class="history-tab tab-all <?php echo ($current_tt === '') ? 'is-active' : ''; ?>">Tất cả</a>
                <a href="<?php echo $base_url . "&trang_thai=Chờ thanh toán"; ?>" class="history-tab tab-pending-pay <?php echo ($current_tt === 'Chờ thanh toán') ? 'is-active' : ''; ?>">Chờ thanh toán</a>
                <a href="<?php echo $base_url . "&trang_thai=Chờ xác nhận"; ?>" class="history-tab tab-pending-confirm <?php echo ($current_tt === 'Chờ xác nhận') ? 'is-active' : ''; ?>">Chờ duyệt</a>
                <a href="<?php echo $base_url . "&trang_thai=Đã xác nhận"; ?>" class="history-tab tab-confirmed <?php echo ($current_tt === 'Đã xác nhận') ? 'is-active' : ''; ?>">Đã xác nhận</a>
                <a href="<?php echo $base_url . "&trang_thai=Chờ hoàn tiền"; ?>" class="history-tab tab-pending-refund <?php echo ($current_tt === 'Chờ hoàn tiền') ? 'is-active' : ''; ?>">Chờ hoàn tiền</a>
                <a href="<?php echo $base_url . "&trang_thai=Đã hoàn tiền"; ?>" class="history-tab tab-refunded <?php echo ($current_tt === 'Đã hoàn tiền') ? 'is-active' : ''; ?>">Đã hoàn tiền</a>
                <a href="<?php echo $base_url . "&trang_thai=Đã hủy"; ?>" class="history-tab tab-cancelled <?php echo ($current_tt === 'Đã hủy') ? 'is-active' : ''; ?>">Đã hủy</a>
            </div>
        </div>
        
        <form action="index.php" method="GET" class="history-filter-form">
            <input type="hidden" name="controller" value="User">
            <input type="hidden" name="action" value="history">
            <?php if(!empty($current_tt)): ?>
                <input type="hidden" name="trang_thai" value="<?php echo htmlspecialchars($current_tt); ?>">
            <?php endif; ?>
            
            <div class="history-date-group">
                <label>Từ:</label>
                <input type="date" name="tu_ngay" id="tu_ngay" value="<?php echo htmlspecialchars($tu_ngay); ?>" min="2025-01-01">
            </div>
            
            <div class="history-date-group">
                <label>Đến:</label>
                <input type="date" name="den_ngay" id="den_ngay" value="<?php echo htmlspecialchars($den_ngay); ?>" min="2025-01-01">
            </div>
            
            <button type="submit" class="history-filter-btn">Lọc</button>
            <?php if(!empty($tu_ngay) || !empty($den_ngay)): ?>
                <a href="index.php?controller=User&action=history<?php echo !empty($current_tt) ? '&trang_thai='.urlencode($current_tt) : ''; ?>" class="history-clear-filter">Xóa lọc</a>
            <?php endif; ?>
        </form>
    </div>
    
    <div class="history-table-wrap">
        <table class="history-table lichsu-table">
            <thead>
                <tr>
                    <th>Ngày đặt</th>
                    <th>Thông tin sân</th>
                    <th>Khung giờ</th>
                    <th>Tổng tiền</th>
                    <th class="col-center">Trạng thái</th>
                    <th class="col-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($history) > 0): ?>
                    <?php foreach($history as $row): 
                        $gia_don = ($row['loai_san_dat'] === 'san_7' && !empty($row['gia_tien_san_7'])) ? $row['gia_tien_san_7'] : $row['gia_tien'];
                        $match_start_time = strtotime($row['ngay_dat'] . ' ' . $row['gio_bat_dau']);
                        $match_end_time = strtotime($row['ngay_dat'] . ' ' . $row['gio_ket_thuc']);
                        $is_match_started = ($match_start_time <= time());
                        $is_match_finished = ($match_end_time <= time());
                    ?>
                    <tr>
                        <td class="history-date-cell"><?php echo date('d/m/Y', strtotime($row['ngay_dat'])); ?></td>
                        <td>
                            <strong class="history-pitch-name"><?php echo htmlspecialchars($row['ten_san']); ?></strong>
                            <br><span class="history-subpitch">Sân con: <strong><?php echo htmlspecialchars($row['ten_san_con']); ?></strong></span>
                            <?php if ($row['loai_san_dat'] === 'san_7'): ?>
                                <span class="history-san7-tag">Sân 7</span>
                            <?php endif; ?>
                        </td>
                        <td class="history-slot-cell"><?php echo date('H:i', strtotime($row['gio_bat_dau'])) . ' - ' . date('H:i', strtotime($row['gio_ket_thuc'])); ?></td>
                        <td>
                            <span class="history-price-val"><?php echo number_format($gia_don); ?> đ</span>
                        </td>
                        <td class="history-cell-middle">
                            <div class="history-status-stack">
                                <?php 
                                if ($row['trang_thai'] == 'Chờ thanh toán') {
                                    $remaining_hold = \Models\DatSan::getRemainingHoldTime($row['ngay_tao'], 600);
                                    $rem_min = floor($remaining_hold / 60);
                                    $rem_sec = $remaining_hold % 60;
                                    $time_str = sprintf("%02d:%02d", $rem_min, $rem_sec);
                                    echo '<span class="status-badge status-cho-thanhtoan">Chờ thanh toán</span>';
                                    echo '<small class="history-countdown" data-seconds="' . $remaining_hold . '" data-id="' . $row['dat_san_id'] . '"><i class="far fa-clock"></i> Còn <span class="countdown-timer">' . $time_str . '</span></small>';
                                } elseif ($row['trang_thai'] == 'Chờ xác nhận') {
                                    if ($is_match_started) {
                                        echo '<span class="status-badge status-quahan" title="Đã quá giờ thi đấu mà quản trị viên chưa duyệt">Quá hạn duyệt</span>';
                                    } else {
                                        echo '<span class="status-badge status-cho">Chờ duyệt</span>';
                                    }
                                } elseif ($row['trang_thai'] == 'Đã xác nhận') {
                                    if ($is_match_finished) {
                                        echo '<span class="status-badge status-hoanthanh">Hoàn thành</span>';
                                    } else {
                                        echo '<span class="status-badge status-xacnhan">Đã xác nhận</span>';
                                    }
                                } elseif ($row['trang_thai'] == 'Chờ hoàn tiền') {
                                    echo '<span class="status-badge status-chohoantien">Chờ hoàn tiền</span>';
                                } elseif ($row['trang_thai'] == 'Đã hoàn tiền') {
                                    echo '<span class="status-badge status-dahoantien">Đã hoàn tiền</span>';
                                } elseif (in_array($row['trang_thai'], ['Đã hủy', 'Hủy'])) {
                                    echo '<span class="status-badge status-huy">Đã hủy</span>';
                                } else {
                                    echo '<span class="status-badge status-huy">' . htmlspecialchars($row['trang_thai']) . '</span>';
                                }
                                ?>
                            </div>
                        </td>
                        <td class="history-cell-middle">
                            <?php if ($row['trang_thai'] == 'Chờ thanh toán'): ?>
                                <div class="history-action-stack">
                                    <a href="index.php?controller=Payment&action=index&dat_san_id=<?php echo $row['dat_san_id']; ?>" class="action-btn action-btn-wide action-pay" title="Thanh toán ngay">
                                        <i class="fas fa-credit-card"></i> Thanh toán
                                    </a>
                                    <button type="button" data-action="cancel-booking" data-booking-id="<?php echo (int)$row['dat_san_id']; ?>" class="action-btn action-btn-wide action-cancel" title="Hủy đơn này">
                                        <i class="fas fa-times"></i> Hủy
                                    </button>
                                </div>
                            <?php elseif ($row['trang_thai'] == 'Chờ xác nhận'): ?>
                                <?php if ($row['phuong_thuc'] === 'chuyen_khoan'): ?>
                                    <button type="button" data-action="open-refund" data-booking-id="<?php echo (int)$row['dat_san_id']; ?>" data-pitch-name="<?php echo htmlspecialchars($row['ten_san']); ?>" data-amount="<?php echo (int)$gia_don; ?>" class="action-btn action-refund" title="Hủy yêu cầu và nhận lại tiền chuyển khoản">
                                        <i class="fas fa-undo-alt"></i> Hủy & Hoàn tiền
                                    </button>
                                <?php else: ?>
                                    <button type="button" data-action="cancel-booking" data-booking-id="<?php echo (int)$row['dat_san_id']; ?>" class="action-btn action-cancel" title="Hủy yêu cầu đặt sân">
                                        <i class="fas fa-times"></i> Hủy
                                    </button>
                                <?php endif; ?>
                            <?php elseif ($row['trang_thai'] == 'Đã xác nhận'): ?>
                                <?php if ($is_match_finished): ?>
                                    <?php if (!empty($row['danh_gia_id'])): ?>
                                        <button type="button" data-action="open-view-review" data-pitch-name="<?php echo htmlspecialchars($row['ten_san']); ?>" data-stars="<?php echo (int)$row['so_sao']; ?>" data-comment="<?php echo htmlspecialchars($row['noi_dung'] ?? ''); ?>" class="action-btn action-view-review" title="Xem lại đánh giá của bạn">
                                            <i class="fas fa-eye"></i> Xem đánh giá
                                        </button>
                                    <?php else: ?>
                                        <button type="button" data-action="open-review" data-booking-id="<?php echo (int)$row['dat_san_id']; ?>" data-pitch-id="<?php echo (int)$row['san_id']; ?>" data-pitch-name="<?php echo htmlspecialchars($row['ten_san']); ?>" class="action-btn action-review" title="Viết nhận xét đánh giá (+2 điểm uy tín)">
                                            <i class="fas fa-star"></i> Đánh giá
                                        </button>
                                    <?php endif; ?>
                                <?php elseif ($is_match_started): ?>
                                    <span class="action-badge-info">
                                        <i class="fas fa-futbol"></i> Đang đá
                                    </span>
                                <?php else: ?>
                                    <?php if ($row['phuong_thuc'] === 'chuyen_khoan'): ?>
                                        <button type="button" data-action="open-refund" data-booking-id="<?php echo (int)$row['dat_san_id']; ?>" data-pitch-name="<?php echo htmlspecialchars($row['ten_san']); ?>" data-amount="<?php echo (int)$gia_don; ?>" class="action-btn action-refund" title="Hủy sân và nhận lại tiền">
                                            <i class="fas fa-undo-alt"></i> Hủy & Hoàn tiền
                                        </button>
                                    <?php else: ?>
                                        <button type="button" data-action="cancel-booking" data-booking-id="<?php echo (int)$row['dat_san_id']; ?>" class="action-btn action-cancel" title="Hủy sân trước giờ đá">
                                            <i class="fas fa-times"></i> Hủy
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php elseif ($row['trang_thai'] == 'Chờ hoàn tiền'): ?>
                                <?php 
                                    $rf_info = json_decode($row['thong_tin_hoan_tien'] ?? '{}', true);
                                    $needs_bank_info = (empty($rf_info['stk']) || $rf_info['stk'] === 'Chưa cung cấp');
                                ?>
                                <?php if ($needs_bank_info): ?>
                                    <button type="button" data-action="open-refund" data-booking-id="<?php echo (int)$row['dat_san_id']; ?>" data-pitch-name="<?php echo htmlspecialchars($row['ten_san']); ?>" data-amount="<?php echo (int)$gia_don; ?>" class="action-btn action-bank" title="Bổ sung STK ngân hàng để nhận tiền hoàn">
                                        <i class="fas fa-university"></i> STK hoàn
                                    </button>
                                <?php else: ?>
                                    <span class="history-note-refunding">
                                        <i class="fas fa-clock"></i> Chờ hoàn
                                    </span>
                                <?php endif; ?>
                            <?php elseif ($row['trang_thai'] == 'Đã hoàn tiền'): ?>
                                <span class="history-note-refunded">
                                    <i class="fas fa-check-circle"></i> Đã hoàn
                                </span>
                            <?php elseif (in_array($row['trang_thai'], ['Đã hủy', 'Hủy'])): ?>
                                <span class="history-dash">—</span>
                            <?php else: ?>
                                <span class="history-dash">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="empty-msg">Bạn chưa có lịch sử đặt sân nào trong khoảng thời gian này.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div> <!-- End history-container -->

    <?php if ($total_pages > 1): ?>
    <div class="pagination history-pagination">
        <?php 
            $query_params = "controller=User&action=history";
            if (!empty($tu_ngay)) $query_params .= "&tu_ngay=" . urlencode($tu_ngay);
            if (!empty($den_ngay)) $query_params .= "&den_ngay=" . urlencode($den_ngay);
            if (!empty($current_tt)) $query_params .= "&trang_thai=" . urlencode($current_tt);
        ?>
        <?php 
            $pagination_range = function_exists('get_pagination_range') ? get_pagination_range($page, $total_pages, 1) : range(1, $total_pages);
        ?>
        <?php if ($page > 1): ?>
            <a href="index.php?<?php echo $query_params; ?>&page=<?php echo $page - 1; ?>" title="Trang trước" class="history-pagi-arrow"><i class="fas fa-chevron-left"></i></a>
        <?php endif; ?>

        <?php foreach ($pagination_range as $p): ?>
            <?php if ($p === '...'): ?>
                <span class="history-pagi-ellipsis">...</span>
            <?php else: ?>
                <a href="index.php?<?php echo $query_params; ?>&page=<?php echo $p; ?>" class="history-pagi-num <?php echo ($page == $p) ? 'is-active' : ''; ?>">
                    <?php echo $p; ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($page < $total_pages): ?>
            <a href="index.php?<?php echo $query_params; ?>&page=<?php echo $page + 1; ?>" title="Trang sau" class="history-pagi-arrow"><i class="fas fa-chevron-right"></i></a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

<!-- Modal Đánh Giá Sân -->
<div id="reviewModal" class="history-modal-overlay">
    <div class="history-modal-card">
        <button type="button" data-close-modal="reviewModal" class="history-modal-close-abs">&times;</button>
        
        <h3 class="history-modal-title"><i class="fas fa-star"></i> Đánh giá chất lượng sân</h3>
        <p class="history-modal-subtitle" id="modalPitchName">Sân bóng đá</p>

        <form id="reviewForm">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <input type="hidden" name="dat_san_id" id="modalDatSanId">
            <input type="hidden" name="san_id" id="modalSanId">
            <input type="hidden" name="so_sao" id="modalSoSao" value="5">

            <!-- Star Picker -->
            <div class="history-star-picker-wrap">
                <label class="history-star-picker-label">Bạn chấm sân này mấy sao?</label>
                <div id="starContainer" class="history-star-container">
                    <i class="fas fa-star star-item" data-val="1"></i>
                    <i class="fas fa-star star-item" data-val="2"></i>
                    <i class="fas fa-star star-item" data-val="3"></i>
                    <i class="fas fa-star star-item" data-val="4"></i>
                    <i class="fas fa-star star-item" data-val="5"></i>
                </div>
                <div id="starLabel" class="history-star-status">5/5 - Tuyệt vời</div>
            </div>

            <!-- Content Area -->
            <div class="history-review-field">
                <label>Nhận xét chi tiết (mặt cỏ, ánh sáng, dịch vụ...):</label>
                <textarea name="noi_dung" id="modalNoiDung" rows="3" placeholder="Chia sẻ cảm nhận chân thực của bạn về trận đấu tại đây..." class="history-review-textarea"></textarea>
            </div>

            <div class="history-modal-actions">
                <button type="button" data-close-modal="reviewModal" class="history-btn-secondary">Hủy</button>
                <button type="submit" id="submitReviewBtn" class="history-btn-primary">Gửi Đánh Giá</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Yêu cầu hoàn tiền -->
<div id="refundModal" class="history-modal-overlay refund-backdrop">
    <div class="history-modal-card is-refund">
        <div class="refund-modal-header">
            <h3>
                <i class="fas fa-undo"></i> Yêu Cầu Hủy Sân &amp; Hoàn Tiền
            </h3>
            <button type="button" data-close-modal="refundModal" class="history-modal-close-inline">&times;</button>
        </div>

        <form id="refundForm">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <input type="hidden" name="dat_san_id" id="refund_dat_san_id" value="">

            <div class="refund-summary-box">
                <p class="refund-summary-row has-mb">Sân bóng: <strong id="refund_ten_san" class="refund-summary-pitch"></strong></p>
                <p class="refund-summary-row">Số tiền hoàn dự kiến: <strong id="refund_so_tien" class="refund-summary-amount"></strong></p>
            </div>

            <div class="refund-field">
                <label>Ngân hàng nhận tiền (*)</label>
                <select name="ngan_hang" required class="refund-input">
                    <option value="">-- Chọn ngân hàng --</option>
                    <option value="MB">MB Bank (Quân Đội)</option>
                    <option value="VCB">Vietcombank</option>
                    <option value="TCB">Techcombank</option>
                    <option value="BIDV">BIDV</option>
                    <option value="VBA">Agribank</option>
                    <option value="VPB">VPBank</option>
                    <option value="ACB">ACB</option>
                    <option value="TPB">TPBank</option>
                    <option value="STB">Sacombank</option>
                    <option value="CTG">VietinBank</option>
                    <option value="VIB">VIB</option>
                    <option value="SHB">SHB</option>
                </select>
            </div>

            <div class="refund-field">
                <label>Số tài khoản (*)</label>
                <input type="text" name="stk" placeholder="Nhập số tài khoản nhận tiền..." required class="refund-input is-mono">
            </div>

            <div class="refund-field">
                <label>Tên chủ tài khoản (In hoa không dấu) (*)</label>
                <input type="text" name="ten_chu_tk" placeholder="VD: NGUYEN VAN A" required class="refund-input is-upper">
            </div>

            <div class="refund-field is-last">
                <label>Lý do hủy sân</label>
                <textarea name="ly_do" rows="2" placeholder="VD: Bận việc đột xuất, đổi lịch..." class="refund-input is-sm"></textarea>
            </div>

            <div class="refund-modal-actions">
                <button type="button" data-close-modal="refundModal" class="refund-btn-cancel">Hủy bỏ</button>
                <button type="submit" id="submitRefundBtn" class="refund-btn-submit">
                    <i class="fas fa-paper-plane"></i> Gửi Yêu Cầu Hoàn Tiền
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Xem Đánh Giá Của Bạn (Read-Only) -->
<div id="viewReviewModal" class="history-modal-overlay">
    <div class="history-modal-card is-view-review">
        <button type="button" data-close-modal="viewReviewModal" class="history-modal-close-abs">&times;</button>
        
        <h3 class="history-modal-title is-view">
            <i class="fas fa-star"></i> Đánh giá của bạn
        </h3>
        <p class="history-modal-subtitle is-compact" id="viewModalPitchName">Sân bóng đá</p>

        <div class="view-review-stars-box">
            <div id="viewStarContainer" class="view-review-stars"></div>
            <div id="viewStarLabel" class="view-review-label"></div>
        </div>

        <div class="view-review-comment-wrap">
            <label class="view-review-comment-label">Cảm nhận của bạn:</label>
            <div id="viewCommentBox" class="view-review-comment-box"></div>
        </div>

        <div class="view-review-footer">
            <button type="button" data-close-modal="viewReviewModal" class="action-btn view-review-close-btn">Đóng</button>
        </div>
    </div>
</div>

<script src="assets/js/history.js?v=1.0.3"></script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

<?php
require_once dirname(__DIR__) . '/bootstrap.php';

// Tự động hủy và giải phóng các đơn giữ chỗ quá 10 phút chưa thanh toán
\Models\DatSan::autoCancelExpiredHolds(10);

include '../header_admin.php';

// --- 1. BỘ LỌC NGÀY VÀ TRẠNG THÁI ---
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'tat_ca';
$date_filter = isset($_GET['date_filter']) ? trim($_GET['date_filter']) : '';
$min_date = '2025-01-01';

if (!empty($date_filter) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_filter)) {
    if ($date_filter < $min_date) {
        $date_filter = $min_date;
    }
}

$where_clauses = ["ds.deleted_at IS NULL", "ds.trang_thai != 'Chờ thanh toán'"];
$count_clauses = ["deleted_at IS NULL", "trang_thai != 'Chờ thanh toán'"];
$params_date = [];
$types_date = "";

if (!empty($date_filter) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_filter)) {
    $where_clauses[] = "ds.ngay_dat = ?";
    $count_clauses[] = "ngay_dat = ?";
    $params_date[] = $date_filter;
    $types_date .= "s";
}

// Đếm số lượng tập trung (1 truy vấn tối ưu thay cho 6 truy vấn rời rạc)
$count_where_sql = "WHERE " . implode(" AND ", $count_clauses);
$sql_counts = "
    SELECT 
        COUNT(*) AS total_all,
        COALESCE(SUM(trang_thai = 'Chờ xác nhận'), 0) AS total_cho,
        COALESCE(SUM(trang_thai = 'Đã xác nhận'), 0) AS total_xacnhan,
        COALESCE(SUM(trang_thai = 'Chờ hoàn tiền'), 0) AS total_cho_hoan,
        COALESCE(SUM(trang_thai = 'Đã hoàn tiền'), 0) AS total_da_hoan,
        COALESCE(SUM(trang_thai IN ('Hủy', 'Đã hủy')), 0) AS total_huy
    FROM dat_san $count_where_sql
";
$stmt_c = $conn->prepare($sql_counts);
if (!empty($params_date)) {
    $stmt_c->bind_param($types_date, ...$params_date);
}
$stmt_c->execute();
$counts_row = $stmt_c->get_result()->fetch_assoc();
$stmt_c->close();

$count_all = (int)($counts_row['total_all'] ?? 0);
$count_cho = (int)($counts_row['total_cho'] ?? 0);
$count_xacnhan = (int)($counts_row['total_xacnhan'] ?? 0);
$count_cho_hoan = (int)($counts_row['total_cho_hoan'] ?? 0);
$count_da_hoan = (int)($counts_row['total_da_hoan'] ?? 0);
$count_huy = (int)($counts_row['total_huy'] ?? 0);

switch ($status_filter) {
    case 'cho-xac-nhan': $where_clauses[] = "ds.trang_thai = 'Chờ xác nhận'"; break;
    case 'da-xac-nhan': $where_clauses[] = "ds.trang_thai = 'Đã xác nhận'"; break;
    case 'cho-hoan-tien': $where_clauses[] = "ds.trang_thai = 'Chờ hoàn tiền'"; break;
    case 'da-hoan-tien': $where_clauses[] = "ds.trang_thai = 'Đã hoàn tiền'"; break;
    case 'huy': $where_clauses[] = "ds.trang_thai IN ('Hủy', 'Đã hủy')"; break;
    default: break;
}

$where_sql = "WHERE " . implode(" AND ", $where_clauses);

// --- 2. LOGIC PHÂN TRANG ---
$so_luong_moi_trang = 10;
$trang_hien_tai = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($trang_hien_tai < 1) $trang_hien_tai = 1;

$sql_count_filter = "SELECT COUNT(*) FROM dat_san ds $where_sql";
$stmt_cf = $conn->prepare($sql_count_filter);
if (!empty($params_date)) {
    $stmt_cf->bind_param($types_date, ...$params_date);
}
$stmt_cf->execute();
$total_records = (int)($stmt_cf->get_result()->fetch_row()[0] ?? 0);
$stmt_cf->close();

$tong_so_trang = ceil($total_records / $so_luong_moi_trang);
if ($trang_hien_tai > $tong_so_trang && $tong_so_trang > 0) $trang_hien_tai = $tong_so_trang;
$offset = ($trang_hien_tai - 1) * $so_luong_moi_trang;

// --- 3. TRUY VẤN VỚI PREPARED STATEMENT ---
$sql = "SELECT ds.*, nd.ho_ten, nd.sdt, nd.so_lan_bung_san, nd.diem_uy_tin, kg.gio_bat_dau, kg.gio_ket_thuc, kg.gia_tien, kg.gia_tien_san_7, sb.ten_san, tt.trang_thai as tt_trang_thai, tt.phuong_thuc
        FROM dat_san ds
        JOIN nguoi_dung nd ON ds.nguoi_dung_id = nd.nguoi_dung_id
        JOIN khung_gio kg ON ds.khung_gio_id = kg.khung_gio_id
        JOIN san_bong sb ON kg.san_id = sb.san_id
        LEFT JOIN thanh_toan tt ON ds.dat_san_id = tt.dat_san_id
        $where_sql
        ORDER BY ds.ngay_dat DESC, ds.dat_san_id DESC
        LIMIT ? OFFSET ?";

$params_main = $params_date;
$types_main = $types_date . "ii";
$params_main[] = $so_luong_moi_trang;
$params_main[] = $offset;

$stmt = $conn->prepare($sql);
$stmt->bind_param($types_main, ...$params_main);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <div>
        <h1 class="page-title">Quản lý Đặt sân</h1>
        <p class="page-subtitle">Kiểm soát và xử lý các yêu cầu đặt sân, trạng thái thanh toán.</p>
    </div>
    
    <div class="page-actions">
        <form method="GET" action="index.php" class="table-toolbar-filter">
            <input type="hidden" name="status" value="<?php echo htmlspecialchars($status_filter); ?>">
            <div class="filter-date-wrap">
                <input type="date" name="date_filter" value="<?php echo htmlspecialchars($date_filter); ?>" min="<?php echo $min_date; ?>" 
                       class="filter-date-input">
            </div>
            <button type="submit" class="btn-primary-modern btn-filter-compact">
                Lọc
            </button>
            <?php if (!empty($date_filter)): ?>
                <a href="index.php?status=<?php echo htmlspecialchars($status_filter); ?>" class="btn-outline-modern btn-filter-clear" title="Xóa lọc ngày">
                    <i class="fas fa-times"></i>
                </a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- MAIN TABLE CARD -->
<div class="table-card">
    
    <!-- TABS FILTER BAR -->
    <div class="filter-tabs-bar">
        <?php 
            $base_q = "date_filter=" . urlencode($date_filter);
        ?>
        <a href="index.php?status=tat_ca<?php echo !empty($date_filter) ? '&'.$base_q : ''; ?>" class="tab-link <?php echo $status_filter=='tat_ca'?'active':''; ?>">
            Tất cả <span class="tab-counter"><?php echo $count_all; ?></span>
        </a>
        <a href="index.php?status=cho-xac-nhan<?php echo !empty($date_filter) ? '&'.$base_q : ''; ?>" class="tab-link <?php echo $status_filter=='cho-xac-nhan'?'active':''; ?>">
            Chờ duyệt <span class="tab-counter"><?php echo $count_cho; ?></span>
        </a>
        <a href="index.php?status=da-xac-nhan<?php echo !empty($date_filter) ? '&'.$base_q : ''; ?>" class="tab-link <?php echo $status_filter=='da-xac-nhan'?'active':''; ?>">
            Đã xác nhận <span class="tab-counter"><?php echo $count_xacnhan; ?></span>
        </a>
        <a href="index.php?status=cho-hoan-tien<?php echo !empty($date_filter) ? '&'.$base_q : ''; ?>" class="tab-link <?php echo $status_filter=='cho-hoan-tien'?'active':''; ?>">
            Chờ hoàn tiền <span class="tab-counter"><?php echo $count_cho_hoan; ?></span>
        </a>
        <a href="index.php?status=da-hoan-tien<?php echo !empty($date_filter) ? '&'.$base_q : ''; ?>" class="tab-link <?php echo $status_filter=='da-hoan-tien'?'active':''; ?>">
            Đã hoàn tiền <span class="tab-counter"><?php echo $count_da_hoan; ?></span>
        </a>
        <a href="index.php?status=huy<?php echo !empty($date_filter) ? '&'.$base_q : ''; ?>" class="tab-link <?php echo $status_filter=='huy'?'active':''; ?>">
            Đã hủy <span class="tab-counter"><?php echo $count_huy; ?></span>
        </a>
    </div>

    <!-- BULK ACTIONS FLOATING BAR -->
    <div id="bulkActionBar" class="bulk-action-bar">
        <div class="bulk-bar-left">
            <span class="bulk-bar-label">Đã chọn: <strong id="bulkSelectedCount" class="bulk-selected-count">0</strong> đơn</span>
            <span id="bulkNoActionHint" class="bulk-no-action-hint">
                <i class="fas fa-info-circle"></i> Đơn Chờ hoàn tiền cần quét QR hoàn tiền từng đơn riêng lẻ.
            </span>
        </div>
        <div class="bulk-bar-actions">
            <button type="button" id="btnBulkApprove" data-bulk-action="xacnhan_all" class="btn-bulk btn-bulk-approve">
                Duyệt (0 đơn chờ)
            </button>
            <button type="button" id="btnBulkCancel" data-bulk-action="huy_all" class="btn-bulk btn-bulk-cancel">
                Hủy / Chuyển hoàn (0 đơn)
            </button>
            <button type="button" id="btnBulkDelete" data-bulk-action="xoa_all" class="btn-bulk btn-bulk-delete">
                <i class="fas fa-trash-alt"></i> Xóa đơn cũ (0)
            </button>
        </div>
    </div>

    <!-- FORM SUBMIT HÀNG LOẠT (ẨN) -->
    <form id="bulkActionForm" method="POST" action="capnhat.php" class="is-hidden">
        <?php echo function_exists('csrf_field') ? csrf_field() : ''; ?>
        <input type="hidden" name="bulk_action" id="bulkActionInput" value="">
        <input type="hidden" name="status_return" value="<?php echo htmlspecialchars($status_filter); ?>">
        <div id="bulkIdsContainer"></div>
    </form>

    <!-- TABLE DATA -->
    <div class="admin-table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th class="th-w-38">
                        <input type="checkbox" id="selectAllBookings" title="Chọn tất cả">
                    </th>
                    <th>MÃ ĐƠN</th>
                    <th>KHÁCH HÀNG</th>
                    <th>SÂN CON</th>
                    <th>GIỜ ĐÁ</th>
                    <th>SỐ TIỀN</th>
                    <th>TRẠNG THÁI</th>
                    <th class="col-center">THAO TÁC</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): 
                        $first_char = mb_substr(trim($row['ho_ten']), 0, 1, 'UTF-8');
                        $gia_hien_thi = ($row['loai_san_dat'] === 'san_7' && !empty($row['gia_tien_san_7'])) ? $row['gia_tien_san_7'] : $row['gia_tien'];
                        
                        $end_match_time = strtotime($row['ngay_dat'] . ' ' . $row['gio_ket_thuc']);
                        $is_match_past = ($end_match_time < time());
                    ?>
                    <tr>
                        <!-- Checkbox chọn đơn -->
                        <td class="cell-center-middle">
                            <input type="checkbox" name="booking_ids[]"
                                   value="<?php echo $row['dat_san_id']; ?>"
                                   data-status="<?php echo htmlspecialchars($row['trang_thai']); ?>"
                                   data-payment="<?php echo htmlspecialchars($row['phuong_thuc'] ?? 'tien_mat'); ?>"
                                   class="booking-item-check">
                        </td>

                        <!-- Mã Đơn -->
                        <td>
                            <strong class="booking-code-strong">#PM-<?php echo $row['dat_san_id']; ?></strong>
                            <div class="booking-sub-date">
                                <?php echo date("d/m/Y", strtotime($row['ngay_dat'])); ?>
                            </div>
                        </td>
                        
                        <!-- Khách hàng -->
                        <td>
                            <div class="user-cell">
                                <div class="avatar-letter avatar-blue">
                                    <?php echo htmlspecialchars(mb_strtoupper($first_char, 'UTF-8')); ?>
                                </div>
                                <div class="user-cell-info">
                                    <span class="user-cell-name"><?php echo htmlspecialchars($row['ho_ten']); ?></span>
                                    <span class="user-cell-sub"><?php echo htmlspecialchars($row['sdt']); ?></span>
                                </div>
                            </div>
                        </td>

                        <!-- Thông tin sân con -->
                        <td>
                            <strong class="booking-pitch-strong"><?php echo htmlspecialchars($row['ten_san']); ?></strong>
                            <?php if(!empty($row['ten_san_con'])): ?>
                                <br><span class="pitch-sub-badge">Sân: <?php echo htmlspecialchars($row['ten_san_con']); ?></span>
                            <?php endif; ?>
                            <?php if ($row['loai_san_dat'] === 'san_7'): ?>
                                <span class="san7-pill">Sân 7</span>
                            <?php endif; ?>
                        </td>

                        <!-- Giờ đá -->
                        <td>
                            <div class="booking-slot-time">
                                <?php echo date("H:i", strtotime($row['gio_bat_dau'])) . ' - ' . date("H:i", strtotime($row['gio_ket_thuc'])); ?>
                            </div>
                            <span class="booking-slot-date">
                                <?php echo date("d/m/Y", strtotime($row['ngay_dat'])); ?>
                            </span>
                        </td>

                        <!-- Số tiền & Phương thức -->
                        <td>
                            <div class="text-amount-bold"><?php echo number_format($gia_hien_thi); ?> đ</div>
                            <?php if($row['phuong_thuc'] == 'chuyen_khoan'): ?>
                                <span class="pay-tag pay-tag-qr">VietQR</span>
                            <?php else: ?>
                                <span class="pay-tag pay-tag-cash">Tiền mặt</span>
                            <?php endif; ?>
                        </td>

                        <!-- Trạng thái -->
                        <td>
                            <?php 
                            if ($row['trang_thai'] == 'Chờ xác nhận') {
                                if ($is_match_past) {
                                    echo '<span class="badge badge-huy" title="Đã qua giờ thi đấu mà chưa duyệt"><span class="badge-dot"></span> Quá hạn duyệt</span>';
                                } else {
                                    echo '<span class="badge badge-cho"><span class="badge-dot"></span> Chờ duyệt</span>';
                                }
                            } elseif ($row['trang_thai'] == 'Đã xác nhận') {
                                if ($is_match_past) {
                                    if ($row['phuong_thuc'] == 'tien_mat' && $row['tt_trang_thai'] != 'da_thanh_toan') {
                                        echo '<span class="badge badge-cho"><span class="badge-dot"></span> Chờ thu tiền</span>';
                                    } else {
                                        echo '<span class="badge badge-xacnhan"><span class="badge-dot"></span> Hoàn thành</span>';
                                    }
                                } else {
                                    echo '<span class="badge badge-xacnhan"><span class="badge-dot"></span> Đã xác nhận</span>';
                                }
                            } elseif ($row['trang_thai'] == 'Chờ hoàn tiền') {
                                echo '<span class="badge badge-hoantien"><span class="badge-dot"></span> Chờ hoàn tiền</span>';
                            } elseif ($row['trang_thai'] == 'Đã hoàn tiền') {
                                echo '<span class="badge badge-dahoan"><span class="badge-dot"></span> Đã hoàn tiền</span>';
                            } else {
                                $is_expired_hold = ($row['thong_tin_hoan_tien'] === 'expired_hold_10m' || (empty($row['phuong_thuc']) && empty($row['tt_trang_thai'])));
                                echo '<span class="badge badge-huy"><span class="badge-dot"></span> ' . htmlspecialchars($row['trang_thai']) . '</span>';
                                if ($is_expired_hold) {
                                    echo '<span class="expired-hold-note">(Hết hạn 10p)</span>';
                                }
                            }
                            ?>
                        </td>
                        
                        <!-- Thao tác -->
                        <td class="col-center">
                            <div class="action-buttons-group is-centered">
                                <?php if($row['trang_thai'] == 'Chờ xác nhận'): ?>
                                    <?php if ($is_match_past): ?>
                                        <a href="capnhat.php?id=<?php echo $row['dat_san_id']; ?>&action=huy&status_return=<?php echo $status_filter; ?>" class="btn-action-icon btn-cancel" title="Hủy đơn quá hạn duyệt" data-confirm-native="Hủy đơn đã quá giờ thi đấu này?">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="capnhat.php?id=<?php echo $row['dat_san_id']; ?>&action=xacnhan&status_return=<?php echo $status_filter; ?>" class="btn-action-icon btn-accept" title="Duyệt đơn này">
                                            <i class="fas fa-check"></i>
                                        </a>
                                        <a href="capnhat.php?id=<?php echo $row['dat_san_id']; ?>&action=huy&status_return=<?php echo $status_filter; ?>" class="btn-action-icon btn-cancel" title="Hủy đơn" data-confirm-native="Hủy đơn đặt sân này?">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php endif; ?>
                                
                                <?php elseif($row['trang_thai'] == 'Đã xác nhận'): ?>
                                    <?php if ($row['phuong_thuc'] == 'tien_mat'): ?>
                                        <?php if (!$is_match_past): ?>
                                            <a href="capnhat.php?id=<?php echo $row['dat_san_id']; ?>&action=huy&status_return=<?php echo $status_filter; ?>" class="btn-action-icon btn-cancel" title="Hủy sân trước giờ đá" data-confirm-native="Hủy lịch đặt sân này?">
                                                <i class="fas fa-ban"></i>
                                            </a>
                                        <?php else: ?>
                                            <?php if ($row['tt_trang_thai'] == 'da_thanh_toan'): ?>
                                                <span class="cash-collected-badge">
                                                    Đã thu
                                                </span>
                                            <?php else: ?>
                                                <a href="capnhat.php?id=<?php echo $row['dat_san_id']; ?>&action=thutien_mat&status_return=<?php echo $status_filter; ?>" class="btn-action-icon btn-accept" title="Thu tiền mặt">
                                                    <i class="fas fa-hand-holding-usd"></i>
                                                </a>
                                                <a href="capnhat.php?id=<?php echo $row['dat_san_id']; ?>&action=khach_bung_san&status_return=<?php echo $status_filter; ?>" class="btn-action-icon btn-cancel" title="Báo bùng sân" data-confirm-native="Báo cáo khách hàng bùng sân? Sẽ trừ điểm uy tín.">
                                                    <i class="fas fa-user-slash"></i>
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <?php if (!$is_match_past): ?>
                                            <a href="capnhat.php?id=<?php echo $row['dat_san_id']; ?>&action=huy&status_return=<?php echo $status_filter; ?>" class="btn-action-icon btn-cancel" title="Hủy đơn đã chốt" data-confirm-native="Hủy đơn đã chốt? (Nếu khách đã CK cần hoàn tiền qua mục Hoàn Tiền)">
                                                <i class="fas fa-ban"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="match-done-note">Đã đá xong</span>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                <?php elseif($row['trang_thai'] == 'Chờ hoàn tiền'): ?>
                                    <?php 
                                        $rf_info = json_decode($row['thong_tin_hoan_tien'] ?? '{}', true);
                                        $rf_bank = $rf_info['ngan_hang'] ?? 'MB';
                                        $rf_stk = $rf_info['stk'] ?? '';
                                        $rf_name = $rf_info['ten_chu_tk'] ?? $row['ho_ten'];
                                        $rf_amt = (int)$gia_hien_thi;
                                        $has_bank_info = (!empty($rf_stk) && $rf_stk !== 'Chưa cung cấp');
                                    ?>
                                    <?php if ($has_bank_info): ?>
                                        <button type="button" class="btn-action-icon btn-refund" data-open-refund-qr data-booking-id="<?php echo (int)$row['dat_san_id']; ?>" data-bank="<?php echo htmlspecialchars($rf_bank); ?>" data-stk="<?php echo htmlspecialchars($rf_stk); ?>" data-name="<?php echo htmlspecialchars($rf_name); ?>" data-amount="<?php echo $rf_amt; ?>" data-status-return="<?php echo htmlspecialchars($status_filter); ?>" title="Quét mã VietQR hoàn tiền cho khách">
                                            <i class="fas fa-qrcode"></i>
                                        </button>
                                    <?php else: ?>
                                        <a href="tel:<?php echo htmlspecialchars($row['sdt']); ?>" class="btn-action-icon btn-refund btn-refund-warn" title="Quá hạn duyệt: Bấm gọi khách lấy STK hoàn tiền (SĐT: <?php echo htmlspecialchars($row['sdt']); ?>)">
                                            <i class="fas fa-phone-alt"></i>
                                        </a>
                                    <?php endif; ?>

                                <?php elseif($row['trang_thai'] == 'Đã hoàn tiền'): ?>
                                    <span class="refunded-note">Đã hoàn</span>
                                <?php else: ?>
                                    <form method="POST" action="xoa.php" class="inline-action-form" data-confirm-native="Xóa vĩnh viễn đơn này?">
                                        <?php echo function_exists('csrf_field') ? csrf_field() : ''; ?>
                                        <input type="hidden" name="id" value="<?php echo $row['dat_san_id']; ?>">
                                        <input type="hidden" name="status_return" value="<?php echo htmlspecialchars($status_filter); ?>">
                                        <button type="submit" class="btn-action-icon btn-cancel btn-icon-reset" title="Xóa lịch sử">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="admin-empty-td">
                            <i class="far fa-folder-open admin-empty-icon"></i>
                            <p class="admin-empty-text">Không có đơn đặt sân nào phù hợp với bộ lọc</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <?php if ($tong_so_trang > 1) : ?>
        <div class="admin-table-footer">
            <div class="admin-pagination-info">
                Hiển thị <strong><?php echo min(($offset + 1), $total_records); ?> - <?php echo min(($offset + $so_luong_moi_trang), $total_records); ?></strong> trong số <strong><?php echo $total_records; ?></strong> đơn
            </div>
            
            <div class="admin-pagination-box no-mt">
                <?php 
                    $page_params = "status=" . urlencode($status_filter) . (!empty($date_filter) ? '&date_filter='.urlencode($date_filter) : '');
                    $pagination_range = function_exists('get_pagination_range') ? get_pagination_range($trang_hien_tai, $tong_so_trang, 1) : range(1, $tong_so_trang);
                ?>
                <?php if ($trang_hien_tai > 1): ?>
                    <a href="index.php?<?php echo $page_params; ?>&page=<?php echo $trang_hien_tai - 1; ?>" class="admin-page-btn" title="Trang trước">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <?php foreach ($pagination_range as $p): ?>
                    <?php if ($p === '...'): ?>
                        <span class="admin-page-ellipsis">...</span>
                    <?php else: ?>
                        <a href="index.php?<?php echo $page_params; ?>&page=<?php echo $p; ?>" 
                           class="admin-page-btn <?php echo ($p == $trang_hien_tai) ? 'active' : ''; ?>">
                            <?php echo $p; ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>

                <?php if ($trang_hien_tai < $tong_so_trang): ?>
                    <a href="index.php?<?php echo $page_params; ?>&page=<?php echo $trang_hien_tai + 1; ?>" class="admin-page-btn" title="Trang sau">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Admin Quét QR Hoàn tiền -->
<div id="adminRefundModal" class="admin-modal-backdrop is-dark">
    <div class="refund-qr-box">
        <div class="refund-qr-head">
            <h3>
                Quét mã VietQR hoàn tiền cho khách
            </h3>
            <button type="button" data-close-refund-qr class="refund-qr-close">&times;</button>
        </div>

        <div class="refund-qr-preview">
            <img id="admin_qr_img" src="" alt="Mã VietQR hoàn tiền" class="refund-qr-img">
            <p class="refund-qr-hint">Mở ứng dụng Ngân hàng để quét mã chuyển tiền hoàn</p>
        </div>

        <div class="refund-qr-details">
            <div><strong>Ngân hàng:</strong> <span id="admin_qr_bank" class="refund-qr-bank"></span></div>
            <div><strong>Số tài khoản:</strong> <span id="admin_qr_stk" class="refund-qr-stk"></span></div>
            <div><strong>Chủ tài khoản:</strong> <span id="admin_qr_name" class="refund-qr-name"></span></div>
            <div><strong>Số tiền hoàn:</strong> <span id="admin_qr_amt" class="refund-qr-amt"></span></div>
        </div>

        <div class="refund-qr-actions">
            <button type="button" data-close-refund-qr class="refund-qr-cancel">Đóng</button>
            <a id="admin_confirm_refund_link" href="#" class="btn-primary-modern refund-qr-confirm" data-confirm-native="Xác nhận bạn ĐÃ chuyển tiền hoàn thành công cho khách? Đơn sẽ chuyển sang Đã Hủy.">
                Đã chuyển tiền xong
            </a>
        </div>
    </div>
</div>

<?php 
$stmt->close();
include '../footer_admin.php'; 
?>
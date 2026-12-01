<?php
require_once dirname(__DIR__) . '/bootstrap.php';
include '../header_admin.php';

// 1. LẤY THAM SỐ
$min_date = '2025-01-01';
$filter_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
if ($filter_date < $min_date) {
    $filter_date = $min_date;
}
$pay_method = isset($_GET['method']) ? $_GET['method'] : 'all';
$date_display = date("d/m/Y", strtotime($filter_date));

// 2. CẤU HÌNH PHÂN TRANG
$so_dong_moi_trang = 15; 
$trang_hien_tai = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;

// 3. XÂY DỰNG ĐIỀU KIỆN WHERE
$where_sql = "WHERE DATE(ds.ngay_dat) = ?";
$param_types = "s";            
$params = [$filter_date];      

if ($pay_method != 'all') {
    $where_sql .= " AND tt.phuong_thuc = ?";
    $param_types .= "s";
    $params[] = $pay_method;
}

// 4. ĐẾM TỔNG SỐ BẢN GHI
$sql_count = "SELECT COUNT(*) as total
              FROM thanh_toan tt
              JOIN dat_san ds ON tt.dat_san_id = ds.dat_san_id
              $where_sql";

$stmt_count = $conn->prepare($sql_count);
$stmt_count->bind_param($param_types, ...$params);
$stmt_count->execute();
$total_records = $stmt_count->get_result()->fetch_assoc()['total'];
$stmt_count->close();

$tong_so_trang = ceil($total_records / $so_dong_moi_trang);
if ($trang_hien_tai > $tong_so_trang && $tong_so_trang > 0) {
    $trang_hien_tai = $tong_so_trang;
}
$offset = ($trang_hien_tai - 1) * $so_dong_moi_trang;

// 5. TRUY VẤN DỮ LIỆU HIỂN THỊ (LẤY ĐÚNG GIÁ SÂN 7)
$sql = "SELECT tt.thanh_toan_id, nd.ho_ten, sb.ten_san, ds.ten_san_con, ds.loai_san_dat, kg.gia_tien, kg.gia_tien_san_7, tt.phuong_thuc, tt.trang_thai, ds.ngay_dat, ds.dat_san_id, ds.trang_thai as ds_trang_thai
        FROM thanh_toan tt
        JOIN dat_san ds ON tt.dat_san_id = ds.dat_san_id
        JOIN nguoi_dung nd ON ds.nguoi_dung_id = nd.nguoi_dung_id
        JOIN khung_gio kg ON ds.khung_gio_id = kg.khung_gio_id
        JOIN san_bong sb ON kg.san_id = sb.san_id
        $where_sql
        ORDER BY tt.thanh_toan_id DESC
        LIMIT ? OFFSET ?";

$param_types .= "ii";
$params[] = $so_dong_moi_trang;
$params[] = $offset;

$stmt = $conn->prepare($sql);
$stmt->bind_param($param_types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <div>
        <h1 class="page-title">Bảng kê giao dịch</h1>
        <p class="page-subtitle">Quản lý chi tiết dòng tiền từ các kênh thanh toán.</p>
    </div>
    
    <div class="page-actions">
        <button type="button" class="btn-outline-modern btn-export-excel" data-open-export data-export-url="xuat_excel.php?date=<?php echo $filter_date; ?>&method=<?php echo $pay_method; ?>" data-export-date="<?php echo htmlspecialchars($date_display); ?>" data-export-method="<?php echo $pay_method === 'all' ? 'Tất cả phương thức' : ($pay_method === 'tien_mat' ? 'Tiền mặt' : 'Chuyển khoản (VietQR)'); ?>">
            <i class="fas fa-file-excel"></i> Xuất Excel
        </button>
        <a href="index.php?date=<?php echo $filter_date; ?>" class="btn-primary-modern">
            Xem tổng quan
        </a>
    </div>
</div>

<!-- FILTER BAR CARD -->
<div class="admin-form-card chitiet-filter-card">
    <form method="GET" action="chitiet.php" class="chitiet-filter-form">
        <div class="chitiet-filter-col">
            <label class="form-label chitiet-filter-label">Thời gian</label>
            <input type="date" name="date" value="<?php echo $filter_date; ?>" min="<?php echo $min_date; ?>" class="form-control" required>
        </div>
        
        <div class="chitiet-filter-col">
            <label class="form-label chitiet-filter-label">Phương thức</label>
            <select name="method" class="form-control">
                <option value="all">Tất cả phương thức</option>
                <option value="tien_mat" <?php echo ($pay_method=='tien_mat')?'selected':''; ?>>Tiền mặt</option>
                <option value="chuyen_khoan" <?php echo ($pay_method=='chuyen_khoan')?'selected':''; ?>>Chuyển khoản (VietQR)</option>
            </select>
        </div>
        
        <div class="chitiet-filter-btns">
            <button type="submit" class="btn-primary-modern btn-chitiet-submit">
                Lọc dữ liệu
            </button>
            <a href="chitiet.php" class="btn-outline-modern btn-chitiet-today">
                Hôm nay
            </a>
        </div>
    </form>
</div>

<!-- DATA TABLE CARD (STITCH IMAGE 5) -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">Danh sách giao dịch ngày <?php echo $date_display; ?></h3>
        <span class="table-card-count">Tổng cộng: <strong><?php echo $total_records; ?></strong> giao dịch</span>
    </div>

    <div class="admin-table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>MÃ GD / NGÀY GIỜ</th>
                    <th>KHÁCH HÀNG / SÂN</th>
                    <th>PHƯƠNG THỨC</th>
                    <th>SỐ TIỀN</th>
                    <th>TRẠNG THÁI</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0) : ?>
                    <?php while ($row = $result->fetch_assoc()) : 
                        $gia_hien_thi = ($row['loai_san_dat'] === 'san_7' && !empty($row['gia_tien_san_7'])) ? $row['gia_tien_san_7'] : $row['gia_tien'];
                    ?>
                    <tr>
                        <!-- Mã GD & Ngày giờ -->
                        <td>
                            <strong class="booking-code-strong">#TXN-<?php echo $row['thanh_toan_id']; ?></strong>
                            <div class="txn-sub-meta">
                                <?php echo date("d/m/Y, H:i", strtotime($row['ngay_dat'])); ?>
                            </div>
                        </td>

                        <!-- Khách hàng / Sân -->
                        <td>
                            <strong class="booking-pitch-strong"><?php echo htmlspecialchars($row['ho_ten']); ?></strong>
                            <div class="txn-pitch-meta">
                                <?php echo htmlspecialchars($row['ten_san']); ?><?php echo !empty($row['ten_san_con']) ? ' • Sân '.$row['ten_san_con'] : ''; ?>
                            </div>
                        </td>

                        <!-- Phương thức -->
                        <td>
                            <?php if ($row['phuong_thuc'] == 'chuyen_khoan'): ?>
                                <span class="pay-tag pay-tag-qr">VietQR</span>
                            <?php else: ?>
                                <span class="pay-tag pay-tag-cash">Tiền mặt</span>
                            <?php endif; ?>
                        </td>

                        <!-- Số tiền -->
                        <td>
                            <div class="txn-amount-plus">
                                + <?php echo number_format($gia_hien_thi); ?> đ
                            </div>
                        </td>

                        <!-- Trạng thái -->
                        <td>
                            <?php 
                            $tt_status = $row['trang_thai'];
                            $ds_status = $row['ds_trang_thai'] ?? '';

                            if ($tt_status == 'da_thanh_toan' || $ds_status == 'Đã xác nhận') {
                                echo '<span class="badge badge-xacnhan"><span class="badge-dot"></span> Hoàn tất</span>';
                            } elseif ($tt_status == 'cho_xac_nhan' || $tt_status == 'cho_xu_ly' || $ds_status == 'Chờ xác nhận') {
                                echo '<span class="badge badge-cho"><span class="badge-dot"></span> Chờ duyệt</span>';
                            } elseif ($ds_status == 'Chờ hoàn tiền') {
                                echo '<span class="badge badge-hoantien"><span class="badge-dot"></span> Chờ hoàn tiền</span>';
                            } elseif ($ds_status == 'Đã hoàn tiền') {
                                echo '<span class="badge badge-dahoan"><span class="badge-dot"></span> Đã hoàn tiền</span>';
                            } else {
                                echo '<span class="badge badge-huy"><span class="badge-dot"></span> Đã hủy</span>';
                            }
                            ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" class="admin-empty-td">
                            <i class="fas fa-receipt admin-empty-icon"></i>
                            <p class="admin-empty-text">Không có giao dịch nào trong ngày <?php echo $date_display; ?>.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- PHÂN TRANG -->
    <?php if ($tong_so_trang > 1) : ?>
        <div class="admin-table-footer">
            <div class="admin-pagination-info">
                Hiển thị <strong><?php echo min(($offset + 1), $total_records); ?> - <?php echo min(($offset + $so_dong_moi_trang), $total_records); ?></strong> trong số <strong><?php echo $total_records; ?></strong> giao dịch
            </div>
            
            <div class="admin-pagination-box no-mt">
                <?php 
                    $page_params = "date=" . urlencode($filter_date) . "&method=" . urlencode($pay_method);
                    $pagination_range = function_exists('get_pagination_range') ? get_pagination_range($trang_hien_tai, $tong_so_trang, 1) : range(1, $tong_so_trang);
                ?>
                <?php if ($trang_hien_tai > 1): ?>
                    <a href="chitiet.php?<?php echo $page_params; ?>&page=<?php echo $trang_hien_tai - 1; ?>" class="admin-page-btn" title="Trang trước">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <?php foreach ($pagination_range as $p): ?>
                    <?php if ($p === '...'): ?>
                        <span class="admin-page-ellipsis">...</span>
                    <?php else: ?>
                        <a href="chitiet.php?<?php echo $page_params; ?>&page=<?php echo $p; ?>" 
                           class="admin-page-btn <?php echo ($p == $trang_hien_tai) ? 'active' : ''; ?>">
                            <?php echo $p; ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>

                <?php if ($trang_hien_tai < $tong_so_trang): ?>
                    <a href="chitiet.php?<?php echo $page_params; ?>&page=<?php echo $trang_hien_tai + 1; ?>" class="admin-page-btn" title="Trang sau">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Xác Nhận Xuất Excel -->
<div id="exportExcelModal" class="admin-modal-backdrop is-top">
    <div class="export-modal-card">
        <div class="export-modal-icon">
            <i class="fas fa-file-excel"></i>
        </div>
        
        <h3 class="export-modal-title">
            Xác nhận xuất báo cáo Excel?
        </h3>
        <p class="export-modal-desc">
            Bạn có chắc chắn muốn xuất dữ liệu bảng kê giao dịch ra file Excel không?
        </p>

        <div class="export-modal-meta">
            <div class="export-meta-row"><strong>Thời gian:</strong> <span id="modalExportDate" class="export-meta-val">Ngày <?php echo $date_display; ?></span></div>
            <div class="export-meta-row"><strong>Phương thức:</strong> <span id="modalExportMethod" class="export-meta-val is-normal"><?php echo $pay_method === 'all' ? 'Tất cả' : ($pay_method === 'tien_mat' ? 'Tiền mặt' : 'Chuyển khoản'); ?></span></div>
            <div><strong>Định dạng:</strong> <span class="export-meta-format">Microsoft Excel (.xls)</span></div>
        </div>

        <div class="export-modal-actions">
            <button type="button" data-close-export class="export-btn-cancel">
                Hủy bỏ
            </button>
            <a id="btnConfirmExport" href="xuat_excel.php?date=<?php echo $filter_date; ?>&method=<?php echo $pay_method; ?>" class="btn-primary-modern export-btn-confirm">
                <i class="fas fa-download"></i> Đồng ý xuất
            </a>
        </div>
    </div>
</div>

<?php 
$stmt->close();
include '../footer_admin.php'; 
?>
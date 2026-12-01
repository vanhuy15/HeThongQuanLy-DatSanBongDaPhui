<?php
require_once dirname(__DIR__) . '/bootstrap.php';
include '../header_admin.php';

$min_date = '2025-01-01';
$filter_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
if ($filter_date < $min_date) {
    $filter_date = $min_date;
}
$max_date = date('Y-m-d'); 
$date_display = date("d/m/Y", strtotime($filter_date));

// Tính toán số liệu
$sql_total = "SELECT SUM(
                CASE WHEN ds.loai_san_dat = 'san_7' AND kg.gia_tien_san_7 IS NOT NULL AND kg.gia_tien_san_7 > 0
                     THEN kg.gia_tien_san_7
                     ELSE kg.gia_tien
                END
              ) as total, COUNT(*) as orders 
              FROM dat_san ds 
              JOIN khung_gio kg ON ds.khung_gio_id = kg.khung_gio_id
              WHERE ds.trang_thai = 'Đã xác nhận' 
              AND DATE(ds.ngay_dat) = ?";
              
$stmt = $conn->prepare($sql_total);
$stmt->bind_param("s", $filter_date);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
$doanh_thu_ngay = $stats['total'] ?? 0;
$so_don_ngay = $stats['orders'] ?? 0;
$stmt->close();

$sql_san = "SELECT sb.ten_san, SUM(
                CASE WHEN ds.loai_san_dat = 'san_7' AND kg.gia_tien_san_7 IS NOT NULL AND kg.gia_tien_san_7 > 0
                     THEN kg.gia_tien_san_7
                     ELSE kg.gia_tien
                END
            ) as revenue 
            FROM dat_san ds
            JOIN khung_gio kg ON ds.khung_gio_id = kg.khung_gio_id
            JOIN san_bong sb ON kg.san_id = sb.san_id
            WHERE ds.trang_thai = 'Đã xác nhận' 
            AND DATE(ds.ngay_dat) = ?
            GROUP BY sb.san_id";
            
$stmt_san = $conn->prepare($sql_san);
$stmt_san->bind_param("s", $filter_date);
$stmt_san->execute();
$res_san = $stmt_san->get_result();

$labels = [];
$data = [];
$top_san_name = "Chưa có";
$max_revenue = 0;

while($row = $res_san->fetch_assoc()){
    $labels[] = $row['ten_san'];
    $data[] = (int)$row['revenue'];
    
    if($row['revenue'] > $max_revenue){
        $max_revenue = $row['revenue'];
        $top_san_name = $row['ten_san'];
    }
}
$stmt_san->close();
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <div>
        <h1 class="page-title">Báo Cáo Doanh Thu</h1>
        <p class="page-subtitle">Thống kê chi tiết doanh thu theo từng ngày và cơ cấu từng sân bóng.</p>
    </div>
    
    <div class="page-actions">
        <form method="GET" action="index.php" class="revenue-filter-form">
            <input type="date" name="date" value="<?php echo $filter_date; ?>" min="<?php echo $min_date; ?>" max="<?php echo $max_date; ?>" 
                   class="revenue-date-input" required>
            <button type="submit" class="btn-primary-modern revenue-filter-submit">
                Xem
            </button>
        </form>
        <button type="button" data-open-export data-export-url="xuat_excel.php?date=<?php echo $filter_date; ?>" data-export-date="<?php echo htmlspecialchars($date_display); ?>" class="btn-outline-modern btn-export-excel">
            <i class="fas fa-file-excel"></i> Xuất Excel
        </button>
    </div>
</div>

<!-- 3 SUMMARY STAT CARDS -->
<div class="stats-grid-3">
    <div class="stat-card-modern">
        <div class="stat-card-top">
            <div class="stat-icon-wrapper icon-green"><i class="fas fa-money-bill-wave"></i></div>
            <span class="stat-tag tag-green">Ngày <?php echo $date_display; ?></span>
        </div>
        <div class="stat-card-bottom">
            <h4>Doanh thu trong ngày</h4>
            <div class="stat-number"><?php echo number_format($doanh_thu_ngay); ?> đ</div>
        </div>
    </div>

    <div class="stat-card-modern">
        <div class="stat-card-top">
            <div class="stat-icon-wrapper icon-purple"><i class="fas fa-check-circle"></i></div>
            <span class="stat-tag tag-blue">Đã hoàn thành</span>
        </div>
        <div class="stat-card-bottom">
            <h4>Số đơn thành công</h4>
            <div class="stat-number"><?php echo $so_don_ngay; ?></div>
        </div>
    </div>

    <div class="stat-card-modern">
        <div class="stat-card-top">
            <div class="stat-icon-wrapper icon-teal"><i class="fas fa-trophy"></i></div>
            <span class="stat-tag tag-orange">Top 1</span>
        </div>
        <div class="stat-card-bottom">
            <h4>Sân doanh thu cao nhất</h4>
            <div class="stat-number is-top-pitch"><?php echo htmlspecialchars($top_san_name); ?></div>
        </div>
    </div>
</div>

<!-- CHART CARD -->
<div class="table-card has-mb">
    <div class="table-card-header">
        <h3 class="table-card-title">Cơ cấu doanh thu theo từng sân (Ngày <?php echo $date_display; ?>)</h3>
        <a href="chitiet.php?date=<?php echo $filter_date; ?>" class="btn-primary-modern btn-detail-compact">
            <i class="fas fa-list"></i> Xem chi tiết các giao dịch
        </a>
    </div>
    <div class="chart-body-wrap">
        <canvas id="revenueByFieldChart" class="chart-canvas-300"
                data-labels='<?php echo json_encode($labels); ?>' 
                data-revenue='<?php echo json_encode($data); ?>'>
        </canvas>
    </div>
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
            Bạn có chắc chắn muốn xuất dữ liệu báo cáo doanh thu ra file Excel không?
        </p>

        <div class="export-modal-meta">
            <div class="export-meta-row"><strong>Thời gian:</strong> <span id="modalExportDate" class="export-meta-val">Ngày <?php echo $date_display; ?></span></div>
            <div><strong>Định dạng file:</strong> <span class="export-meta-format">Microsoft Excel (.xls)</span></div>
        </div>

        <div class="export-modal-actions">
            <button type="button" data-close-export class="export-btn-cancel">
                Hủy bỏ
            </button>
            <a id="btnConfirmExport" href="xuat_excel.php?date=<?php echo $filter_date; ?>" class="btn-primary-modern export-btn-confirm">
                <i class="fas fa-download"></i> Đồng ý xuất
            </a>
        </div>
    </div>
</div>

<?php include '../footer_admin.php'; ?>
<?php
require_once __DIR__ . '/header_admin.php'; 

require_admin();

use Models\DatSan;
use Models\DoanhThu;
use Models\User;
use Models\SanBong;

// --- 1. THỐNG KÊ SỐ LIỆU QUA MODELS (CHUẨN MVC) ---
$cho_xac_nhan = DatSan::countPending();
$doanh_thu = DoanhThu::getTotalRevenue();
$tong_don = DatSan::countTotal();
$tong_khach = User::countCustomers();
$tong_san = SanBong::countAll();

// Dữ liệu biểu đồ 7 ngày
$chartInfo = DoanhThu::getRevenueLast7Days();
$labels = $chartInfo['labels'];
$data_chart = $chartInfo['data_chart'];

// Danh sách 4 đơn chờ duyệt gần nhất qua Model DatSan
$pending_bookings = DatSan::getRecentPending(4);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Tổng quan hệ thống</h1>
        <p class="page-subtitle">Hoạt động trong ngày hôm nay, <?php echo date('d/m/Y'); ?></p>
    </div>
</div>

<!-- 5 STAT METRICS CARDS -->
<div class="stats-grid-5">
    <a href="datsan/index.php?status=cho-xac-nhan" class="stat-card-modern">
        <div class="stat-card-top">
            <div class="stat-icon-wrapper icon-orange">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <?php if ($cho_xac_nhan > 0): ?>
                <span class="stat-tag tag-red">Cần xử lý</span>
            <?php else: ?>
                <span class="stat-tag tag-green">Ổn định</span>
            <?php endif; ?>
        </div>
        <div class="stat-card-bottom">
            <h4>Đơn chờ duyệt</h4>
            <div class="stat-number"><?php echo number_format($cho_xac_nhan); ?></div>
        </div>
    </a>

    <a href="doanhthu/index.php" class="stat-card-modern">
        <div class="stat-card-top">
            <div class="stat-icon-wrapper icon-green">
                <i class="fas fa-wallet"></i>
            </div>
            <span class="stat-tag tag-green">Tăng trưởng</span>
        </div>
        <div class="stat-card-bottom">
            <h4>Doanh thu (VNĐ)</h4>
            <div class="stat-number"><?php echo number_format($doanh_thu); ?> đ</div>
        </div>
    </a>

    <a href="datsan/index.php" class="stat-card-modern">
        <div class="stat-card-top">
            <div class="stat-icon-wrapper icon-purple">
                <i class="fas fa-clipboard-check"></i>
            </div>
            <span class="stat-tag tag-blue">Đã ghi nhận</span>
        </div>
        <div class="stat-card-bottom">
            <h4>Tổng đơn đặt</h4>
            <div class="stat-number"><?php echo number_format($tong_don); ?></div>
        </div>
    </a>

    <a href="user/index.php" class="stat-card-modern">
        <div class="stat-card-top">
            <div class="stat-icon-wrapper icon-blue">
                <i class="fas fa-users"></i>
            </div>
            <span class="stat-tag tag-blue">Thành viên</span>
        </div>
        <div class="stat-card-bottom">
            <h4>Khách hàng</h4>
            <div class="stat-number"><?php echo number_format($tong_khach); ?></div>
        </div>
    </a>

    <a href="sanbong/index.php" class="stat-card-modern">
        <div class="stat-card-top">
            <div class="stat-icon-wrapper icon-teal">
                <i class="fas fa-futbol"></i>
            </div>
            <span class="stat-tag tag-green">Hoạt động</span>
        </div>
        <div class="stat-card-bottom">
            <h4>Sân bóng</h4>
            <div class="stat-number"><?php echo number_format($tong_san); ?></div>
        </div>
    </a>
</div>

<!-- 2-COLUMN MAIN GRID (CHART & QUICK PENDING LIST) -->
<div class="dashboard-main-grid">
    
    <!-- LEFT: REVENUE CHART -->
    <div class="table-card">
        <div class="table-card-header">
            <div>
                <h3 class="table-card-title">Doanh thu 7 ngày qua</h3>
                <p class="dashboard-chart-subtitle">Biến động doanh thu theo ngày (VNĐ)</p>
            </div>
            <span class="dashboard-chart-badge">
                7 ngày gần nhất
            </span>
        </div>
        <div class="dashboard-chart-wrap">
            <canvas id="revenueChart" class="dashboard-revenue-canvas"
                    data-labels='<?php echo json_encode($labels); ?>' 
                    data-revenue='<?php echo json_encode($data_chart); ?>'>
            </canvas>
        </div>
    </div>

    <!-- RIGHT: QUICK PENDING BOOKINGS WIDGET -->
    <div class="table-card">
        <div class="table-card-header">
            <h3 class="table-card-title">Đơn chờ duyệt</h3>
            <a href="datsan/index.php?status=cho-xac-nhan" class="dashboard-link-all">Xem tất cả</a>
        </div>
        
        <div class="dashboard-pending-body">
            <?php if (!empty($pending_bookings)): ?>
                <div class="dashboard-pending-list">
                    <?php foreach($pending_bookings as $p): 
                        $first_letter = mb_substr(trim($p['ho_ten']), 0, 1, 'UTF-8');
                    ?>
                    <div class="dashboard-pending-item">
                        <div class="dashboard-pending-user">
                            <div class="avatar-letter avatar-blue">
                                <?php echo htmlspecialchars(mb_strtoupper($first_letter, 'UTF-8')); ?>
                            </div>
                            <div>
                                <strong class="dashboard-pending-name"><?php echo htmlspecialchars($p['ho_ten']); ?></strong>
                                <span class="dashboard-pending-pitch">
                                    <?php echo htmlspecialchars($p['ten_san']); ?><?php echo !empty($p['ten_san_con']) ? ' • '.$p['ten_san_con'] : ''; ?>
                                </span>
                                <div class="dashboard-pending-time">
                                    <?php echo date("H:i", strtotime($p['gio_bat_dau'])) . ' - ' . date("H:i", strtotime($p['gio_ket_thuc'])); ?> • <?php echo date("d/m", strtotime($p['ngay_dat'])); ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="action-buttons-group">
                            <a href="datsan/capnhat.php?id=<?php echo $p['dat_san_id']; ?>&action=xacnhan&status_return=tat_ca" class="btn-action-icon btn-accept" title="Duyệt đơn này">
                                <i class="fas fa-check"></i>
                            </a>
                            <a href="datsan/capnhat.php?id=<?php echo $p['dat_san_id']; ?>&action=huy&status_return=tat_ca" class="btn-action-icon btn-cancel" title="Hủy đơn này" data-confirm-native="Hủy đơn đặt sân này?">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="dashboard-empty-pending">
                    <i class="fas fa-check-circle"></i>
                    <p>Hiện không có đơn nào chờ duyệt</p>
                </div>
            <?php endif; ?>

            <div class="dashboard-view-all-wrap">
                <a href="datsan/index.php" class="btn-outline-modern btn-full-width">
                    Xem toàn bộ lịch đặt
                </a>
            </div>
        </div>
    </div>

</div>

<?php include 'footer_admin.php'; ?>
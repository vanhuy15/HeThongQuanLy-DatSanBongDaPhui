<?php
require_once dirname(__DIR__) . '/bootstrap.php';
include '../header_admin.php';

// Phân trang
$limit = 10;
$page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Đếm tổng số sân để chia trang
$total_san_row = $conn->query("SELECT COUNT(san_id) as cnt FROM san_bong")->fetch_assoc();
$total_san = $total_san_row['cnt'];
$total_pages = ceil($total_san / $limit);

// Lấy tổng thống kê
$stat_row = $conn->query("SELECT COUNT(danh_gia_id) as total_rv, SUM(CASE WHEN so_sao <= 2 THEN 1 ELSE 0 END) as bad_rv FROM danh_gia")->fetch_assoc();
$total_reviews_all = $stat_row['total_rv'] ?? 0;
$bad_reviews_all = $stat_row['bad_rv'] ?? 0;

// Tổng quan đánh giá theo từng sân
$result = $conn->query("
    SELECT sb.san_id, sb.ten_san, sb.dia_chi,
           COALESCE(ROUND(AVG(dg.so_sao), 1), 0) as avg_rating,
           COUNT(dg.danh_gia_id) as total_reviews,
           SUM(CASE WHEN dg.so_sao <= 2 THEN 1 ELSE 0 END) as bad_reviews
    FROM san_bong sb
    LEFT JOIN danh_gia dg ON dg.san_id = sb.san_id
    GROUP BY sb.san_id, sb.ten_san, sb.dia_chi
    ORDER BY total_reviews DESC
    LIMIT $limit OFFSET $offset
");
$san_list = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <div>
        <h1 class="page-title">Quản lý Đánh giá &amp; Phản hồi</h1>
        <p class="page-subtitle">Theo dõi chất lượng dịch vụ và mức độ hài lòng của khách hàng.</p>
    </div>
</div>

<!-- 3 STAT CARDS -->
<div class="stats-grid-3">
    <div class="stat-card-modern">
        <div class="stat-card-top">
            <div class="stat-icon-wrapper icon-teal"><i class="fas fa-comments"></i></div>
            <span class="stat-tag tag-blue">Tổng cộng</span>
        </div>
        <div class="stat-card-bottom">
            <h4>Tổng lượt đánh giá</h4>
            <div class="stat-number"><?php echo number_format($total_reviews_all); ?></div>
        </div>
    </div>

    <div class="stat-card-modern">
        <div class="stat-card-top">
            <div class="stat-icon-wrapper icon-green"><i class="fas fa-futbol"></i></div>
            <span class="stat-tag tag-green">Khảo sát</span>
        </div>
        <div class="stat-card-bottom">
            <h4>Số lượng sân</h4>
            <div class="stat-number"><?php echo count($san_list); ?></div>
        </div>
    </div>

    <div class="stat-card-modern">
        <div class="stat-card-top">
            <div class="stat-icon-wrapper icon-red"><i class="fas fa-exclamation-triangle"></i></div>
            <?php if ($bad_reviews_all > 0): ?>
                <span class="stat-tag tag-red">Cần cải thiện</span>
            <?php else: ?>
                <span class="stat-tag tag-green">Tốt</span>
            <?php endif; ?>
        </div>
        <div class="stat-card-bottom">
            <h4>Đánh giá xấu (1-2⭐)</h4>
            <div class="stat-number is-danger"><?php echo number_format($bad_reviews_all); ?></div>
        </div>
    </div>
</div>

<!-- DATA TABLE CARD -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">Chỉ số đánh giá theo từng sân bóng</h3>
    </div>

    <div class="admin-table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>SÂN BÓNG</th>
                    <th>ĐÁNH GIÁ TRUNG BÌNH</th>
                    <th>SỐ LƯỢT ĐÁNH GIÁ</th>
                    <th>TRẠNG THÁI CHẤT LƯỢNG</th>
                    <th class="col-center">CHI TIẾT</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($san_list)): ?>
                    <?php foreach ($san_list as $san): ?>
                    <tr>
                        <td>
                            <strong class="rv-san-name"><?php echo htmlspecialchars($san['ten_san']); ?></strong>
                            <div class="rv-san-addr">
                                <?php echo htmlspecialchars($san['dia_chi']); ?>
                            </div>
                        </td>

                        <td>
                            <?php if ($san['total_reviews'] > 0): ?>
                                <div class="rv-avg-wrap">
                                    <strong class="rv-avg-num"><?php echo number_format($san['avg_rating'], 1); ?></strong>
                                    <span class="rv-avg-stars">
                                        <?php for ($s = 1; $s <= 5; $s++): ?>
                                            <?php if ($s <= round($san['avg_rating'])): ?>
                                                <i class="fas fa-star star-filled"></i>
                                            <?php else: ?>
                                                <i class="far fa-star star-empty"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </span>
                                </div>
                            <?php else: ?>
                                <span class="rv-empty-italic">Chưa có đánh giá</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <span class="rv-count-bold"><?php echo $san['total_reviews']; ?></span> lượt
                        </td>

                        <td>
                            <?php if ($san['total_reviews'] == 0): ?>
                                <span class="rv-empty-muted">-</span>
                            <?php elseif ($san['bad_reviews'] > 0): ?>
                                <span class="badge badge-huy">
                                    <span class="badge-dot"></span> Có <?php echo $san['bad_reviews']; ?> phản hồi xấu
                                </span>
                            <?php else: ?>
                                <span class="badge badge-xacnhan">
                                    <span class="badge-dot"></span> Đánh giá tích cực
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="col-center">
                            <?php if ((int)$san['total_reviews'] > 0): ?>
                                <a href="detail.php?id=<?php echo $san['san_id']; ?>" class="btn-primary-modern btn-view-reviews">
                                    Xem nhận xét
                                </a>
                            <?php else: ?>
                                <span class="rv-empty-italic is-sm">Chưa có nhận xét</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="admin-empty-td is-compact">
                            Chưa có dữ liệu đánh giá sân bóng.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($total_pages > 1) : 
        $pagination_range = function_exists('get_pagination_range') ? get_pagination_range($page, $total_pages, 1) : range(1, $total_pages);
    ?>
        <div class="admin-table-footer is-end">
            <div class="admin-pagination-box no-mt">
                <?php if ($page > 1): ?>
                    <a href="index.php?p=<?php echo $page - 1; ?>" class="admin-page-btn" title="Trang trước">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>
                <?php foreach ($pagination_range as $p): ?>
                    <?php if ($p === '...'): ?>
                        <span class="admin-page-ellipsis">...</span>
                    <?php else: ?>
                        <a href="index.php?p=<?php echo $p; ?>" 
                           class="admin-page-btn <?php echo ($p == $page) ? 'active' : ''; ?>">
                            <?php echo $p; ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if ($page < $total_pages): ?>
                    <a href="index.php?p=<?php echo $page + 1; ?>" class="admin-page-btn" title="Trang sau">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../footer_admin.php'; ?>

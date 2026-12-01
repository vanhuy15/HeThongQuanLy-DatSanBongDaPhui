<?php
ob_start();
require_once dirname(__DIR__) . '/bootstrap.php';
require_admin();

$san_id = intval($_GET['id'] ?? $_GET['san_id'] ?? 0);
if ($san_id <= 0) {
    header('Location: index.php');
    exit();
}

// Xử lý xóa đánh giá (nếu có yêu cầu từ admin)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['delete_id'])) {
    $del_id = intval($_POST['delete_id']);
    $stmt = $conn->prepare("DELETE FROM danh_gia WHERE danh_gia_id = ? AND san_id = ?");
    $stmt->bind_param("ii", $del_id, $san_id);
    $stmt->execute();
    $stmt->close();
    header("Location: detail.php?id=$san_id&deleted=1");
    exit();
}

// Thông tin sân + thống kê đánh giá
$stmt = $conn->prepare("
    SELECT sb.*,
           COALESCE(ROUND(AVG(dg.so_sao), 1), 0) as avg_rating,
           COUNT(dg.danh_gia_id) as total_reviews
    FROM san_bong sb
    LEFT JOIN danh_gia dg ON dg.san_id = sb.san_id
    WHERE sb.san_id = ?
    GROUP BY sb.san_id
");
$stmt->bind_param("i", $san_id);
$stmt->execute();
$san = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$san) {
    header('Location: index.php');
    exit();
}

// Chỉ cho phép xem khi sân bóng đã có ít nhất 1 nhận xét
if ((int)($san['total_reviews'] ?? 0) <= 0) {
    header('Location: index.php');
    exit();
}

// Phân phối số sao (1 sao -> 5 sao)
$dist_stmt = $conn->prepare("SELECT so_sao, COUNT(*) as cnt FROM danh_gia WHERE san_id = ? GROUP BY so_sao");
$dist_stmt->bind_param("i", $san_id);
$dist_stmt->execute();
$star_dist = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
$dr = $dist_stmt->get_result();
while ($row = $dr->fetch_assoc()) {
    $star_dist[$row['so_sao']] = (int)$row['cnt'];
}
$dist_stmt->close();

// Danh sách đánh giá có phân trang
$page = max(1, intval($_GET['p'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;
$total = (int)$san['total_reviews'];
$total_pages = ceil($total / $limit);

$rv_stmt = $conn->prepare("
    SELECT dg.*, nd.ho_ten, nd.sdt, nd.avatar
    FROM danh_gia dg
    JOIN nguoi_dung nd ON dg.nguoi_dung_id = nd.nguoi_dung_id
    WHERE dg.san_id = ?
    ORDER BY dg.ngay_tao DESC
    LIMIT ? OFFSET ?
");
$rv_stmt->bind_param("iii", $san_id, $limit, $offset);
$rv_stmt->execute();
$reviews = $rv_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$rv_stmt->close();

// Header admin được include SAU KHI xử lý xong toàn bộ logic chuyển hướng (tránh lỗi Cannot modify header information)
include '../header_admin.php';
?>

<!-- PAGE HEADER -->
<div class="page-header mb-lg">
    <div>
        <a href="index.php" class="btn-back mb-sm">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
        <h1 class="page-title mt-xs">
            Nhận xét: <?php echo htmlspecialchars($san['ten_san']); ?>
        </h1>
        <p class="page-subtitle">
            <i class="fas fa-map-marker-alt pin-icon"></i>
            <?php echo htmlspecialchars($san['dia_chi'] ?? ''); ?>
        </p>
    </div>
</div>

<?php if (isset($_GET['deleted'])): ?>
    <div class="admin-alert-banner is-compact is-success">
        <i class="fas fa-check-circle"></i>
        <span>Đã xóa đánh giá thành công.</span>
    </div>
<?php endif; ?>

<!-- TỔNG QUAN SAO & PHÂN BỐ -->
<div class="overview-grid">
    <div>
        <div class="big-num"><?php echo number_format($san['avg_rating'], 1); ?></div>
        <div class="big-stars">
            <?php for ($s = 1; $s <= 5; $s++): ?>
                <?php if ($s <= round($san['avg_rating'])): ?>
                    <i class="fas fa-star star-filled"></i>
                <?php else: ?>
                    <i class="far fa-star star-empty"></i>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
        <div class="big-lbl"><?php echo number_format($san['total_reviews']); ?> lượt đánh giá</div>
    </div>
    <div class="bar-rows">
        <?php for ($s = 5; $s >= 1; $s--): ?>
            <?php $pct = $san['total_reviews'] > 0 ? round($star_dist[$s] / $san['total_reviews'] * 100) : 0; ?>
            <div class="bar-row">
                <span class="lbl"><?php echo $s; ?> <i class="fas fa-star"></i></span>
                <div class="bar-bg">
                    <div class="bar-fill" data-width-pct="<?php echo $pct; ?>"></div>
                </div>
                <span class="bar-cnt"><?php echo $star_dist[$s]; ?></span>
            </div>
        <?php endfor; ?>
    </div>
</div>

<!-- BẢNG CHI TIẾT CÁC NHẬN XÉT -->
<div class="table-card">
    <div class="table-card-header">
        <h3 class="table-card-title">
            <i class="fas fa-comments comments-icon"></i>
            Danh sách ý kiến &amp; phản hồi từ khách hàng (<?php echo $total; ?>)
        </h3>
    </div>

    <div class="admin-table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th class="th-w-50">#</th>
                    <th>KHÁCH HÀNG</th>
                    <th class="th-w-140">ĐÁNH GIÁ</th>
                    <th>NỘI DUNG NHẬN XÉT</th>
                    <th class="th-w-140">NGÀY GỬI</th>
                    <th class="th-w-70">XÓA</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($reviews)): ?>
                    <?php foreach ($reviews as $i => $rv): ?>
                    <tr>
                        <td class="rv-index-td">
                            <?php echo $offset + $i + 1; ?>
                        </td>
                        <td>
                            <div class="rv-customer-cell">
                                <img src="../../<?php echo htmlspecialchars($rv['avatar'] ?: 'images/avatar/default_avatar.svg'); ?>"
                                     class="rv-customer-avatar"
                                     alt="Avatar"
                                     data-fallback-src="../../images/avatar/default_avatar.svg">
                                <div>
                                    <div class="rv-customer-name">
                                        <?php echo htmlspecialchars($rv['ho_ten']); ?>
                                    </div>
                                    <div class="rv-customer-phone">
                                        <?php echo htmlspecialchars($rv['sdt'] ?? ''); ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="rv-stars-cell" title="<?php echo $rv['so_sao']; ?>/5 sao">
                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                    <?php if ($s <= $rv['so_sao']): ?>
                                        <i class="fas fa-star star-filled"></i>
                                    <?php else: ?>
                                        <i class="far fa-star star-empty"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                        </td>
                        <td>
                            <div class="rv-content-box">
                                <?php echo !empty($rv['noi_dung']) ? nl2br(htmlspecialchars($rv['noi_dung'])) : '<em class="rv-empty-comment">Không có lời nhận xét</em>'; ?>
                            </div>
                        </td>
                        <td class="rv-date-td">
                            <?php echo date('d/m/Y H:i', strtotime($rv['ngay_tao'])); ?>
                        </td>
                        <td class="col-center">
                            <form method="POST" data-confirm-native="Bạn có chắc chắn muốn xóa đánh giá này không?" class="inline-action-form">
                                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                <input type="hidden" name="delete_id" value="<?php echo $rv['danh_gia_id']; ?>">
                                <button type="submit" class="btn-action-danger" title="Xóa nhận xét">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="admin-empty-td is-compact">
                            Sân bóng này chưa có nhận xét nào.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($total_pages > 1): 
        $pagination_range = function_exists('get_pagination_range') ? get_pagination_range($page, $total_pages, 1) : range(1, $total_pages);
    ?>
        <div class="admin-table-footer is-center">
            <div class="pagi">
                <?php if ($page > 1): ?>
                    <a href="?id=<?php echo $san_id; ?>&p=<?php echo $page - 1; ?>" class="admin-page-btn" title="Trang trước">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>
                <?php foreach ($pagination_range as $p): ?>
                    <?php if ($p === '...'): ?>
                        <span class="admin-page-ellipsis">...</span>
                    <?php else: ?>
                        <a href="?id=<?php echo $san_id; ?>&p=<?php echo $p; ?>" class="<?php echo $p == $page ? 'active' : ''; ?>">
                            <?php echo $p; ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if ($page < $total_pages): ?>
                    <a href="?id=<?php echo $san_id; ?>&p=<?php echo $page + 1; ?>" class="admin-page-btn" title="Trang sau">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php 
include '../footer_admin.php'; 
ob_end_flush();
?>

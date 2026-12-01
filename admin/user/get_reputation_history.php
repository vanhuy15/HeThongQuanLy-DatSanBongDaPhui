<?php
require_once dirname(__DIR__) . '/bootstrap.php';
require_admin();

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($user_id <= 0) {
    echo '<p class="rep-error-msg">ID người dùng không hợp lệ.</p>';
    exit();
}

// Đồng bộ tự động các trận đã kết thúc của người này
syncCompletedMatchesReputation($conn, $user_id);

$stmt_u = $conn->prepare("SELECT ho_ten, email, sdt, diem_uy_tin, so_lan_bung_san FROM nguoi_dung WHERE nguoi_dung_id = ?");
$stmt_u->bind_param("i", $user_id);
$stmt_u->execute();
$user = $stmt_u->get_result()->fetch_assoc();
$stmt_u->close();

if (!$user) {
    echo '<p class="rep-error-msg">Không tìm thấy người dùng.</p>';
    exit();
}

$stmt_logs = $conn->prepare("SELECT * FROM lich_su_uy_tin WHERE nguoi_dung_id = ? ORDER BY lich_su_id DESC");
$stmt_logs->bind_param("i", $user_id);
$stmt_logs->execute();
$logs = $stmt_logs->get_result();
$stmt_logs->close();
$score_tier_cls = ($user['diem_uy_tin'] >= 80) ? 'is-high' : (($user['diem_uy_tin'] >= 60) ? 'is-mid' : 'is-low');
?>

<div class="admin-rep-wrap">
    <!-- USER HEADER INFO -->
    <div class="admin-rep-summary">
        <div>
            <h4><?php echo htmlspecialchars($user['ho_ten']); ?></h4>
            <span class="admin-rep-contact"><?php echo htmlspecialchars($user['email'] ?: $user['sdt']); ?></span>
        </div>
        <div class="admin-rep-score-meta">
            <div class="admin-rep-score-box">
                <span class="admin-rep-score-lbl">Điểm hiện tại</span>
                <strong class="admin-rep-score-val <?php echo $score_tier_cls; ?>">
                    <?php echo $user['diem_uy_tin']; ?>/100
                </strong>
            </div>
            <?php if ($user['so_lan_bung_san'] > 0 && $user['diem_uy_tin'] < 80): ?>
                <span class="admin-rep-bung-pill">
                    <i class="fas fa-exclamation-triangle"></i> Bùng <?php echo $user['so_lan_bung_san']; ?> lần
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- LOG TIMELINE TABLE (NO HORIZONTAL SCROLLBAR, FULL FIT) -->
    <?php if ($logs && $logs->num_rows > 0): ?>
        <div class="admin-rep-table-wrap">
            <table class="admin-rep-table">
                <thead>
                    <tr>
                        <th class="col-time">THỜI GIAN</th>
                        <th class="col-delta">BIẾN ĐỘNG</th>
                        <th class="col-after">ĐIỂM SAU CÙNG</th>
                        <th class="col-note">NỘI DUNG CHI TIẾT</th>
                    </tr>
                </thead>
                <tbody id="adminRepLogTableBody">
                    <?php 
                    $total_count = $logs->num_rows;
                    $row_idx = 0;
                    while($l = $logs->fetch_assoc()): 
                        $row_idx++;
                        $pts = (int)$l['so_diem'];
                        if ($pts > 0) {
                            $pts_badge = '<span class="admin-rep-badge is-pos">+' . $pts . ' đ</span>';
                        } elseif ($pts < 0) {
                            $pts_badge = '<span class="admin-rep-badge is-neg">' . $pts . ' đ</span>';
                        } else {
                            $pts_badge = '<span class="admin-rep-badge is-zero">0 đ</span>';
                        }
                    ?>
                    <tr class="admin-rep-row" data-index="<?php echo $row_idx; ?>">
                        <td class="admin-rep-cell-time">
                            <?php echo date('d/m/Y H:i', strtotime($l['ngay_tao'])); ?>
                        </td>
                        <td class="admin-rep-cell-delta">
                            <?php echo $pts_badge; ?>
                        </td>
                        <td class="admin-rep-cell-after">
                            <?php echo $l['diem_sau_cung']; ?>/100
                        </td>
                        <td class="admin-rep-cell-note">
                            <?php echo htmlspecialchars($l['ghi_chu']); ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- PAGINATION CONTROLS -->
        <div class="admin-rep-pagi-bar">
            <span id="adminRepPaginationInfo" class="admin-rep-pagi-info">
                Hiển thị 1 - 5 / <?php echo $total_count; ?> bản ghi
            </span>
            <div id="adminRepPaginationBtns" class="admin-rep-pagi-btns"></div>
        </div>
    <?php else: ?>
        <p class="admin-rep-empty">Chưa có dữ liệu biến động điểm nào.</p>
    <?php endif; ?>
</div>

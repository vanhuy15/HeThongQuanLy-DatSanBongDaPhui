<?php

/**
 * View Partial: Schedule Table & Pitch Map
 * Rendered by DatSanController::getSchedule()
 */

use Models\DatSan;
?>
<!-- Header & Mode Switcher -->
<div class="schedule-header-row">
    <h3 class="lich-header">
        Lịch sân "<?php echo htmlspecialchars($ten_san_xem); ?>" ngày <?php echo date("d/m/Y", strtotime($ngay_dat)); ?>
    </h3>

    <?php if ($loai_san_goc === 'san_5_7'): ?>
        <!-- Toggle Mode: Sân 5 / Sân 7 -->
        <div class="mode-switcher">
            <button type="button" class="mode-btn <?php echo ($view_mode === 'san_5') ? 'active' : ''; ?>" data-booking-mode="san_5">
                Đặt Sân 5
            </button>
            <button type="button" class="mode-btn <?php echo ($view_mode === 'san_7') ? 'active' : ''; ?>" data-booking-mode="san_7">
                Đặt Sân 7 (Ghép <?php echo $quy_tac_ghep; ?> sân)
            </button>
        </div>
    <?php endif; ?>
</div>

<!-- Chú thích trạng thái sơ đồ sân -->
<div class="schedule-legend-bar">
    <div class="legend-chip">
        <span class="legend-swatch free"></span> Sân trống
    </div>
    <div class="legend-chip">
        <span class="legend-swatch hold"></span> Đang giữ chỗ (10p)
    </div>
    <div class="legend-chip">
        <span class="legend-swatch booked"></span> Đã đặt
    </div>
    <div class="legend-chip">
        <span class="legend-swatch expired"></span> Đã qua giờ
    </div>
</div>

<table class="lichsu-table schedule-table">
    <thead>
        <tr>
            <th>Khung giờ</th>
            <th>Giá tiền (<?php echo ($view_mode === 'san_7') ? 'Sân 7' : 'Sân 5'; ?>)</th>
            <th class="col-center">Trạng thái (Click vào sân trống để chọn)</th>
            <th class="col-actions">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($kg = $khung_gio_list->fetch_assoc()) :
            // Lấy chi tiết trạng thái từng sân con trong khung giờ này qua Model
            $status_details = DatSan::getSubPitchesStatusDetails($kg['khung_gio_id'], $ngay_dat);
            $confirmed_sub_pitches = $status_details['confirmed'];
            $holding_sub_pitches = $status_details['holding'];
            $locked_sub_pitches = $status_details['locked'];

            // Kiểm tra khung giờ đã qua hoặc quá sát giờ thi đấu (dưới 5 phút khoảng đệm)
            $slot_start_time = strtotime($ngay_dat . ' ' . $kg['gio_bat_dau']);
            $buffer_seconds = 5 * 60; // 5 phút đệm chuẩn bị sân
            $is_slot_expired = ($slot_start_time <= (time() + $buffer_seconds));

            // Giá tiền theo chế độ
            $gia_hien_thi = \Models\SanBong::calculateDisplayPrice($kg['gia_tien'], $view_mode, (int)$quy_tac_ghep, $kg['gia_tien_san_7'] ?? null);

            // Tính số sân còn lại theo chế độ
            $has_available_slot = false;
            $has_holding_slot = false;
            $expired_class = $is_slot_expired ? ' is-expired-slot' : '';
        ?>
            <tr class="schedule-row <?php echo $is_slot_expired ? 'row-expired' : ''; ?>">
                <td>
                    <strong><?php echo date("H:i", strtotime($kg['gio_bat_dau'])) . ' - ' . date("H:i", strtotime($kg['gio_ket_thuc'])); ?></strong>
                </td>
                <td class="price-cell"><?php echo number_format($gia_hien_thi); ?> VND</td>

                <td>
                    <div class="mini-pitch-map center">
                        <?php
                        if ($view_mode === 'san_5') {
                            // Chế độ xem & đặt Sân 5
                            for ($i = 0; $i < $tong_so_san; $i++) {
                                $pitch_name = $sub_pitches[$i] ?? ($i + 1);
                                $is_confirmed = in_array($pitch_name, $confirmed_sub_pitches);
                                $is_holding = in_array($pitch_name, $holding_sub_pitches);

                                if ($is_confirmed) {
                                    // SÂN 5 - ĐÃ ĐẶT: đỏ, X mark
                                    echo "<svg class='mini-pitch-svg booked$expired_class' viewBox='0 0 80 115' title='Sân $pitch_name đã được đặt chính thức'><rect width='80' height='115' rx='9' fill='#ef4444'/><rect x='6' y='6' width='68' height='76' rx='3' fill='none' stroke='white' stroke-width='1.2' opacity='0.25'/><line x1='6' y1='44' x2='74' y2='44' stroke='white' stroke-width='1.2' opacity='0.25'/><circle cx='40' cy='44' r='9' fill='none' stroke='white' stroke-width='1.2' opacity='0.25'/><line x1='28' y1='26' x2='52' y2='60' stroke='white' stroke-width='3.5' stroke-linecap='round' opacity='0.9'/><line x1='52' y1='26' x2='28' y2='60' stroke='white' stroke-width='3.5' stroke-linecap='round' opacity='0.9'/><rect x='12' y='91' width='56' height='18' rx='9' fill='rgba(255,255,255,0.18)'/><text x='40' y='100' text-anchor='middle' dominant-baseline='middle' font-family='Inter,sans-serif' font-size='9' font-weight='700' fill='rgba(255,255,255,0.85)'>Đã đặt</text></svg>";
                                } elseif ($is_holding) {
                                    // SÂN 5 - ĐANG GIỮ CHỖ (10 PHÚT): vàng hổ phách, icon đồng hồ cát
                                    $has_holding_slot = true;
                                    echo "<svg class='mini-pitch-svg holding$expired_class' viewBox='0 0 80 115' title='Sân $pitch_name đang được giữ chỗ (Chờ thanh toán)'><rect width='80' height='115' rx='9' fill='#f59e0b'/><rect x='6' y='6' width='68' height='76' rx='3' fill='none' stroke='white' stroke-width='1.2' opacity='0.3'/><line x1='6' y1='44' x2='74' y2='44' stroke='white' stroke-width='1.2' opacity='0.3'/><circle cx='40' cy='44' r='9' fill='none' stroke='white' stroke-width='1.2' opacity='0.3'/><circle cx='40' cy='44' r='14' fill='rgba(255,255,255,0.2)'/><text x='40' y='49' text-anchor='middle' font-size='16' fill='white'>⏳</text><rect x='10' y='91' width='60' height='18' rx='9' fill='rgba(255,255,255,0.25)'/><text x='40' y='100' text-anchor='middle' dominant-baseline='middle' font-family='Inter,sans-serif' font-size='9' font-weight='700' fill='white'>Đang giữ</text></svg>";
                                } elseif ($is_slot_expired) {
                                    // SÂN 5 - ĐÃ QUA GIỜ: màu xám (kiểu ẩn), không click được
                                    echo "<svg class='mini-pitch-svg expired' viewBox='0 0 80 115' title='Sân $pitch_name (Đã qua giờ)'><rect class='pitch-fill' width='80' height='115' rx='9' fill='#94a3b8'/><rect x='6' y='6' width='68' height='76' rx='3' fill='none' stroke='white' stroke-width='1.3' opacity='0.4'/><line x1='6' y1='44' x2='74' y2='44' stroke='white' stroke-width='1.3' opacity='0.4'/><circle cx='40' cy='44' r='9' fill='none' stroke='white' stroke-width='1.3' opacity='0.4'/><circle cx='40' cy='44' r='2' fill='white' opacity='0.5'/><rect x='20' y='6' width='40' height='10' fill='none' stroke='white' stroke-width='1' opacity='0.28'/><rect x='20' y='72' width='40' height='10' fill='none' stroke='white' stroke-width='1' opacity='0.28'/><rect x='16' y='90' width='48' height='19' rx='9.5' fill='white' opacity='0.95'/><text x='40' y='100' text-anchor='middle' dominant-baseline='middle' font-family='Inter,sans-serif' font-size='13' font-weight='800' fill='#64748b'>$pitch_name</text></svg>";
                                } else {
                                    // SÂN 5 - TRỐNG KHẢ DỤNG: teal xanh, click được
                                    $has_available_slot = true;
                                    echo "<svg class='mini-pitch-svg available' data-pitch-name='$pitch_name' data-lock-keys='$pitch_name' data-mode='san_5' viewBox='0 0 80 115' title='Sân $pitch_name (Trống)'><rect class='pitch-fill' width='80' height='115' rx='9' fill='#0d9488'/><rect x='6' y='6' width='68' height='76' rx='3' fill='none' stroke='white' stroke-width='1.3' opacity='0.4'/><line x1='6' y1='44' x2='74' y2='44' stroke='white' stroke-width='1.3' opacity='0.4'/><circle cx='40' cy='44' r='9' fill='none' stroke='white' stroke-width='1.3' opacity='0.4'/><circle cx='40' cy='44' r='2' fill='white' opacity='0.5'/><rect x='20' y='6' width='40' height='10' fill='none' stroke='white' stroke-width='1' opacity='0.28'/><rect x='20' y='72' width='40' height='10' fill='none' stroke='white' stroke-width='1' opacity='0.28'/><rect x='16' y='90' width='48' height='19' rx='9.5' fill='white' opacity='0.95'/><text x='40' y='100' text-anchor='middle' dominant-baseline='middle' font-family='Inter,sans-serif' font-size='13' font-weight='800' fill='#0d9488'>$pitch_name</text></svg>";
                                }
                            }
                        } else {
                            // Chế độ xem & đặt Sân 7 (Ghép từ các sân 5)
                            foreach ($groups_san_7 as $g7) {
                                $g_name = $g7['name'];
                                $g_comps = $g7['components'];
                                $g_key = $g7['key'];

                                $conflict_confirmed = array_intersect($g_comps, $confirmed_sub_pitches);
                                $conflict_holding = array_intersect($g_comps, $holding_sub_pitches);
                                $is_group_confirmed = (count($conflict_confirmed) > 0);
                                $is_group_holding = (count($conflict_holding) > 0);

                                $g_num = $g7['num'] ?? 1;

                                if ($is_group_confirmed) {
                                    $conflict_str = implode(', ', $conflict_confirmed);
                                    // SÂN 7 - ĐÃ ĐẶT: đỏ, X mark
                                    echo "<svg class='mini-pitch-svg pitch-7 booked$expired_class' viewBox='0 0 95 130' title='Sân 7.$g_num bị chặn ($conflict_str đã đặt)'><rect width='95' height='130' rx='9' fill='#ef4444'/><rect x='7' y='8' width='81' height='96' rx='3' fill='none' stroke='white' stroke-width='1.3' opacity='0.2'/><line x1='7' y1='56' x2='88' y2='56' stroke='white' stroke-width='1.3' opacity='0.2'/><circle cx='47.5' cy='56' r='11' fill='none' stroke='white' stroke-width='1.3' opacity='0.2'/><rect x='24' y='8' width='47' height='13' fill='none' stroke='white' stroke-width='1' opacity='0.15'/><path d='M 38.5 21 A 9 9 0 0 0 56.5 21' fill='none' stroke='white' stroke-width='1' opacity='0.15'/><rect x='24' y='91' width='47' height='13' fill='none' stroke='white' stroke-width='1' opacity='0.15'/><path d='M 38.5 91 A 9 9 0 0 1 56.5 91' fill='none' stroke='white' stroke-width='1' opacity='0.15'/><line x1='30' y1='34' x2='65' y2='78' stroke='white' stroke-width='3.5' stroke-linecap='round' opacity='0.9'/><line x1='65' y1='34' x2='30' y2='78' stroke='white' stroke-width='3.5' stroke-linecap='round' opacity='0.9'/><rect x='15' y='109' width='65' height='18' rx='9' fill='rgba(255,255,255,0.18)'/><text x='47.5' y='118' text-anchor='middle' dominant-baseline='middle' font-family='Inter,sans-serif' font-size='9' font-weight='700' fill='rgba(255,255,255,0.85)'>Đã đặt</text></svg>";
                                } elseif ($is_group_holding) {
                                    $has_holding_slot = true;
                                    $conflict_str = implode(', ', $conflict_holding);
                                    // SÂN 7 - ĐANG GIỮ CHỖ: vàng hổ phách, icon đồng hồ cát
                                    echo "<svg class='mini-pitch-svg pitch-7 holding$expired_class' viewBox='0 0 95 130' title='Sân 7.$g_num đang giữ chỗ ($conflict_str đang thanh toán)'><rect width='95' height='130' rx='9' fill='#f59e0b'/><rect x='7' y='8' width='81' height='96' rx='3' fill='none' stroke='white' stroke-width='1.3' opacity='0.25'/><line x1='7' y1='56' x2='88' y2='56' stroke='white' stroke-width='1.3' opacity='0.25'/><circle cx='47.5' cy='56' r='11' fill='none' stroke='white' stroke-width='1.3' opacity='0.25'/><circle cx='47.5' cy='56' r='16' fill='rgba(255,255,255,0.2)'/><text x='47.5' y='62' text-anchor='middle' font-size='18' fill='white'>⏳</text><rect x='15' y='109' width='65' height='18' rx='9' fill='rgba(255,255,255,0.25)'/><text x='47.5' y='118' text-anchor='middle' dominant-baseline='middle' font-family='Inter,sans-serif' font-size='9' font-weight='700' fill='white'>Đang giữ</text></svg>";
                                } elseif ($is_slot_expired) {
                                    // SÂN 7 - ĐÃ QUA GIỜ: màu xám (kiểu ẩn), không click được
                                    echo "<svg class='mini-pitch-svg pitch-7 expired' viewBox='0 0 95 130' title='$g_name (Đã qua giờ)'><rect class='pitch-fill' width='95' height='130' rx='9' fill='#94a3b8'/><rect x='7' y='8' width='81' height='96' rx='3' fill='none' stroke='white' stroke-width='1.3' opacity='0.4'/><line x1='7' y1='56' x2='88' y2='56' stroke='white' stroke-width='1.3' opacity='0.4'/><circle cx='47.5' cy='56' r='11' fill='none' stroke='white' stroke-width='1.3' opacity='0.4'/><circle cx='47.5' cy='56' r='2' fill='white' opacity='0.5'/><rect x='24' y='8' width='47' height='13' fill='none' stroke='white' stroke-width='1' opacity='0.32'/><path d='M 38.5 21 A 9 9 0 0 0 56.5 21' fill='none' stroke='white' stroke-width='1' opacity='0.32'/><rect x='24' y='91' width='47' height='13' fill='none' stroke='white' stroke-width='1' opacity='0.32'/><path d='M 38.5 91 A 9 9 0 0 1 56.5 91' fill='none' stroke='white' stroke-width='1' opacity='0.32'/><rect x='15' y='109' width='65' height='19' rx='9.5' fill='white' opacity='0.95'/><text x='47.5' y='118.5' text-anchor='middle' dominant-baseline='middle' font-family='Inter,sans-serif' font-size='12' font-weight='800' fill='#64748b'>7.$g_num</text></svg>";
                                } else {
                                    // SÂN 7 - TRỐNG KHẢ DỤNG: teal xanh, click được
                                    $has_available_slot = true;
                                    echo "<svg class='mini-pitch-svg pitch-7 available' data-pitch-name='$g_name' data-lock-keys='$g_key' data-mode='san_7' viewBox='0 0 95 130' title='$g_name (Trống)'><rect class='pitch-fill' width='95' height='130' rx='9' fill='#0d9488'/><rect x='7' y='8' width='81' height='96' rx='3' fill='none' stroke='white' stroke-width='1.3' opacity='0.4'/><line x1='7' y1='56' x2='88' y2='56' stroke='white' stroke-width='1.3' opacity='0.4'/><circle cx='47.5' cy='56' r='11' fill='none' stroke='white' stroke-width='1.3' opacity='0.4'/><circle cx='47.5' cy='56' r='2' fill='white' opacity='0.5'/><rect x='24' y='8' width='47' height='13' fill='none' stroke='white' stroke-width='1' opacity='0.32'/><path d='M 38.5 21 A 9 9 0 0 0 56.5 21' fill='none' stroke='white' stroke-width='1' opacity='0.32'/><rect x='24' y='91' width='47' height='13' fill='none' stroke='white' stroke-width='1' opacity='0.32'/><path d='M 38.5 91 A 9 9 0 0 1 56.5 91' fill='none' stroke='white' stroke-width='1' opacity='0.32'/><rect x='15' y='109' width='65' height='19' rx='9.5' fill='white' opacity='0.95'/><text x='47.5' y='118.5' text-anchor='middle' dominant-baseline='middle' font-family='Inter,sans-serif' font-size='12' font-weight='800' fill='#0d9488'>7.$g_num</text></svg>";
                                }
                            }
                        }
                        ?>
                    </div>
                </td>
                <td class="col-center">
                    <?php if ($is_slot_expired): ?>
                        <button type="button" class="btn-thanhtoan btn-expired" disabled>
                            <i class="fas fa-ban"></i> Đã Quá Giờ
                        </button>
                    <?php elseif ($has_available_slot): ?>
                        <form class="booking-slot-form">
                            <input type="hidden" name="khung_gio_id" value="<?php echo $kg['khung_gio_id']; ?>">
                            <input type="hidden" name="ngay_dat" value="<?php echo $ngay_dat; ?>">
                            <input type="hidden" name="loai_san_dat" value="<?php echo $view_mode; ?>">
                            <input type="hidden" name="ten_san_con" class="hidden-pitch-name" value="">
                            <input type="hidden" name="san_con_khoa" class="hidden-lock-keys" value="">
                            <button type="submit" class="btn-thanhtoan btn-book-slot">
                                Đặt Ngay
                            </button>
                        </form>
                    <?php elseif ($has_holding_slot): ?>
                        <button type="button" class="btn-thanhtoan btn-hold" disabled title="Sân đang có người giữ chỗ thanh toán trong 10 phút">
                            <i class="fas fa-hourglass-half"></i> Đang Giữ Chỗ
                        </button>
                    <?php else: ?>
                        <button type="button" class="btn-thanhtoan btn-full" disabled>
                            Đã Hết
                        </button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
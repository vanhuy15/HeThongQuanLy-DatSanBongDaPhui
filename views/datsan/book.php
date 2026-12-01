<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/menu.php'; ?>

<div class="datsan-layout">
    <div class="datsan-card">
        <h2 class="datsan-card-title">
            <i class="fas fa-calendar-check"></i> Đặt Sân Trực Tuyến
        </h2>
        <div id="message-container"></div>

        <form class="form-chon-lich" id="filterForm">
            <div class="form-group">
                <label for="san_id">Chọn loại sân:</label>
                <div class="select-wrapper">
                    <select name="san_id" id="san_id">
                        <?php foreach ($san_bongs as $san) : ?>
                            <option value="<?php echo $san['san_id']; ?>" <?php echo ($san['san_id'] == $san_id_xem) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($san['ten_san']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="ngay_dat">Chọn ngày xem lịch:</label>
                <div class="input-wrapper">
                    <input type="date" name="ngay_dat" id="ngay_dat" value="<?php echo $ngay_dat_xem; ?>" min="<?php echo max('2025-01-01', date('Y-m-d')); ?>">
                </div>
            </div>
        </form>

        <div id="schedule-container">
            <!-- Content loaded via AJAX -->
            <div class="loading-state">
                <i class="fas fa-circle-notch fa-spin"></i>
                <p>Đang tải dữ liệu lịch sân...</p>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/datsan.js?v=1.0.1"></script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

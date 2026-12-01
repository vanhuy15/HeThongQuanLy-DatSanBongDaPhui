<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/menu.php'; ?>

<div class="search-bar-container">
    <div class="search-form" id="searchBoxWrapper">
        <i class="fas fa-search search-icon"></i>
        <input type="text" name="search" id="searchInput" placeholder="Tìm kiếm nhanh sân bóng theo tên sân hoặc địa chỉ..." value="<?php echo htmlspecialchars($search_term); ?>" autocomplete="off">
        
        <span id="searchSpinner" class="search-spinner"><i class="fas fa-spinner fa-spin"></i></span>
        
        <button type="button" id="clearSearchBtn" class="btn-clear-search <?php echo !empty($search_term) ? 'is-visible' : ''; ?>" title="Xóa tìm kiếm">
            <i class="fas fa-times-circle"></i>
        </button>

        <div class="search-divider"></div>

        <button type="button" id="filterToggleBtn" title="Bộ lọc nâng cao">
            <i class="fas fa-sliders-h"></i>
            <span id="filterActiveBadge"></span>
        </button>
    </div>

    <!-- Expandable Filter Drawer -->
    <div id="filterPanel" class="filter-panel">
        <div class="filter-panel-grid">
            <div class="filter-panel-col">
                <label class="filter-panel-label">
                    Loại quy mô sân:
                </label>
                <div class="filter-pills-group">
                    <button type="button" class="filter-pill active" data-type="loai_san" data-value="all">Tất cả</button>
                    <button type="button" class="filter-pill" data-type="loai_san" data-value="san_5">Sân 5</button>
                    <button type="button" class="filter-pill" data-type="loai_san" data-value="san_7">Sân 7</button>
                </div>
            </div>

            <div class="filter-panel-col">
                <label class="filter-panel-label">
                    Mức giá mong muốn (VNĐ):
                </label>
                <div class="price-range-group">
                    <input type="number" id="inputMinPrice" class="price-range-input" placeholder="Từ (VD: 200k)" value="<?php echo (!empty($min_price) && $min_price > 0) ? (int)$min_price : ''; ?>" min="0" step="10000">
                    <span class="price-range-sep">-</span>
                    <input type="number" id="inputMaxPrice" class="price-range-input" placeholder="Đến (VD: 500k)" value="<?php echo (!empty($max_price) && $max_price > 0) ? (int)$max_price : ''; ?>" min="0" step="10000">
                </div>
            </div>
        </div>

        <div class="filter-panel-footer">
            <button type="button" id="resetFiltersBtn" class="btn-reset-filters">
                <i class="fas fa-trash-alt"></i> Xóa bộ lọc
            </button>
        </div>
    </div>
</div>



<div class="san-bong-container" id="pitchListContainer">
    <?php include __DIR__ . '/pitch_cards.php'; ?>
</div>

<div id="paginationContainer">
    <?php include __DIR__ . '/pagination.php'; ?>
</div>

<div id="homeFilterData" 
     class="is-hidden"
     data-page="<?php echo (int)($page ?? 1); ?>" 
     data-loai-san="<?php echo htmlspecialchars($loai_san ?? 'all'); ?>" 
     data-min-price="<?php echo (!empty($min_price) && $min_price > 0) ? (int)$min_price : ''; ?>" 
     data-max-price="<?php echo (!empty($max_price) && $max_price > 0) ? (int)$max_price : ''; ?>"></div>

<script src="assets/js/home.js?v=1.0.1"></script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

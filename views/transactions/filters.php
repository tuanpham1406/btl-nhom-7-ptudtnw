<form method="get" class="filters">
    <input type="hidden" name="per_page" value="<?= $perPage ?>">
    <input type="hidden" name="month" value="<?= e($month) ?>">
    <div class="search-field">
        <label for="q">Tìm kiếm</label>
        <input id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="Tìm mô tả, danh mục...">
    </div>
    <div class="filter-grid">
        <div>
            <label for="from">Từ ngày</label>
            <input id="from" type="date" name="from" value="<?= e($filters['from']) ?>">
        </div>
        <div>
            <label for="to">Đến ngày</label>
            <input id="to" type="date" name="to" value="<?= e($filters['to']) ?>">
        </div>
        <div>
            <label for="filter-type">Loại</label>
            <select id="filter-type" name="type">
                <option value="">Tất cả loại</option>
                <option value="income" <?= $filters['type'] === 'income' ? 'selected' : '' ?>>Khoản thu</option>
                <option value="expense" <?= $filters['type'] === 'expense' ? 'selected' : '' ?>>Khoản chi</option>
            </select>
        </div>
        <div>
            <label for="filter-category">Danh mục</label>
            <select id="filter-category" name="category">
                <option value="">Tất cả danh mục</option>
                <?php foreach (categoryDetails() as $category => $detail): ?>
                <option data-icon="<?= e($detail['icon']) ?>" data-type="<?= e($detail['type']) ?>" value="<?= e($category) ?>" <?= $filters['category'] === $category ? 'selected' : '' ?>>
                    <?= e($category) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="filter-actions">
        <button class="button" type="submit">Lọc giao dịch</button>
        <a href="index.php?month=<?= e($month) ?>&amp;per_page=<?= $perPage ?>">Đặt lại</a>
    </div>
</form>

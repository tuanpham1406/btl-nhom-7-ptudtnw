<section class="panel entry-panel" id="transaction-form" aria-labelledby="form-title">
    <div class="panel-heading">
        <h2 id="form-title">
            <?= $editing ? 'Chỉnh sửa giao dịch' : 'Thêm giao dịch' ?>
        </h2>
        <p class="muted">Ghi lại khoản thu hoặc chi của bạn.</p>
    </div>
    <form action="transaction.php" method="post" class="entry-form">
        <input type="hidden" name="return_query" value="<?= e($returnQuery) ?>">
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
        <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
        <input type="hidden" name="id" value="<?= e($form['id']) ?>">
        <fieldset>
            <legend>Loại giao dịch <span>*</span>
            </legend>
            <div class="type-options">
                <label>
                    <input type="radio" name="type" value="expense" <?= $form['type'] === 'expense' ? 'checked' : '' ?> required>
                    <span>↗ Khoản chi</span>
                </label>
                <label>
                    <input type="radio" name="type" value="income" <?= $form['type'] === 'income' ? 'checked' : '' ?>>
                    <span>↙ Khoản thu</span>
                </label>
            </div>
        </fieldset>
        <label for="date">Ngày giao dịch <span>*</span>
        </label>
        <input id="date" name="date" type="date" min="1000-01-01" max="9999-12-31" value="<?= e($form['date']) ?>" required>
        <label for="category">Danh mục <span>*</span>
        </label>
        <select id="category" name="category" required>
            <option value="">Chọn danh mục</option>
            <?php foreach (categories() as $category): ?>
            <option value="<?= e($category) ?>" <?= $form['category'] === $category ? 'selected' : '' ?>>
                <?= e($category) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <label for="amount">Số tiền (VND) <span>*</span>
        </label>
        <input id="amount" name="amount" type="number" min="0.01" max="9999999999999.99" step="0.01" placeholder="Ví dụ: 150000" value="<?= e($form['amount']) ?>" required>
        <label for="description">Mô tả <small>Không bắt buộc</small>
        </label>
        <textarea id="description" name="description" rows="3" maxlength="500" placeholder="Giao dịch này dùng để làm gì?"><?= e($form['description']) ?></textarea>
        <button class="button primary full" type="submit" <?= !$connected ? 'disabled' : '' ?>>
            <?= $editing ? 'Lưu thay đổi' : '＋ Lưu giao dịch' ?>
        </button>
        <?php if ($editing): ?>
        <a class="cancel" href="<?= e($returnUrl) ?>#transaction-form">Hủy chỉnh sửa</a>
        <?php endif; ?>
    </form>
</section>

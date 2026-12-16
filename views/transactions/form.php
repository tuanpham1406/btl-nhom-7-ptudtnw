<section class="panel entry-panel" id="transaction-form" aria-labelledby="form-title"
    data-home="<?= e($returnUrl) ?>" data-today="<?= e(date('Y-m-d')) ?>"
    data-open="<?= ($editing || $hasSavedForm) ? '1' : '0' ?>" data-failed="<?= $hasSavedForm ? '1' : '0' ?>">
    <button class="modal-only dialog-close" type="button" data-close aria-label="Đóng">
        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <path d="M5 5l10 10M15 5 5 15"/>
        </svg>
    </button>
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
                    <span><i data-icon="up" aria-hidden="true"></i>Khoản chi</span>
                </label>
                <label>
                    <input type="radio" name="type" value="income" <?= $form['type'] === 'income' ? 'checked' : '' ?>>
                    <span><i data-icon="down" aria-hidden="true"></i>Khoản thu</span>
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
            <?php foreach (categoryDetails() as $category => $detail): ?>
            <option data-icon="<?= e($detail['icon']) ?>" data-type="<?= e($detail['type']) ?>" value="<?= e($category) ?>" <?= $form['category'] === $category ? 'selected' : '' ?>>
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
        <div class="dialog-actions">
            <button class="button modal-only" type="button" data-close>Hủy</button>
            <button class="button primary" type="submit" <?= !$connected ? 'disabled' : '' ?>>
                <?= $editing ? 'Lưu thay đổi' : 'Lưu giao dịch' ?>
            </button>
        </div>
        <?php if ($editing): ?>
        <a class="cancel" href="<?= e($returnUrl) ?>#transaction-form">Hủy chỉnh sửa</a>
        <?php endif; ?>
    </form>
</section>

<dialog id="editor" class="transaction-dialog" aria-labelledby="form-title"></dialog>
<dialog id="remove-dialog" class="transaction-dialog" aria-labelledby="remove-title" aria-describedby="remove-warning">
    <button class="dialog-close" type="button" data-close aria-label="Đóng">
        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <path d="M5 5l10 10M15 5 5 15"/>
        </svg>
    </button>
    <h2 id="remove-title">Xóa giao dịch?</h2>
    <p id="remove-warning" class="muted">Thao tác này không thể hoàn tác.</p>
    <div class="remove-summary">
        <strong></strong>
        <time></time>
        <span class="remove-amount"></span>
    </div>
    <div class="dialog-actions">
        <button class="button" type="button" data-close autofocus>Hủy</button>
        <button class="button danger" type="button">Xóa giao dịch</button>
    </div>
</dialog>

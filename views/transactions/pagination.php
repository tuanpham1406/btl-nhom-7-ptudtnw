<?php if ($connected && !$filterErrors): ?>
<div class="pagination-footer">
    <div class="pagination-meta">
        <p class="pagination-summary" aria-live="polite">
            <?php if ($pagination['total']): ?>
            Hiển thị <strong><?= $pagination['from'] ?>–<?= $pagination['to'] ?></strong>
            trên <strong><?= $pagination['total'] ?></strong> giao dịch
            <?php else: ?>
            Không có giao dịch
            <?php endif; ?>
        </p>
        <form method="get" class="page-size-form">
            <input type="hidden" name="month" value="<?= e($month) ?>">
            <?php foreach ($filters as $key => $value): ?>
            <input type="hidden" name="<?= e($key) ?>" value="<?= e($value) ?>">
            <?php endforeach; ?>
            <label for="per-page">Mỗi trang</label>
            <select id="per-page" name="per_page">
                <?php foreach ([10, 20, 50] as $size): ?>
                <option value="<?= $size ?>" <?= $perPage === $size ? 'selected' : '' ?>><?= $size ?></option>
                <?php endforeach; ?>
            </select>
            <button class="page-size-apply" type="submit">Áp dụng</button>
        </form>
    </div>
    <?php if ($pagination['pages'] > 1): ?>
    <nav class="pagination-nav" aria-label="Phân trang giao dịch">
        <?php if ($pagination['page'] > 1): ?>
        <a class="page-link page-direction" href="<?= e(paginationUrl($returnQuery, $pagination['page'] - 1)) ?>" aria-label="Trang trước" rel="prev"><span aria-hidden="true">‹</span></a>
        <?php else: ?>
        <span class="page-link page-direction is-disabled" aria-disabled="true" aria-label="Trang trước"><span aria-hidden="true">‹</span></span>
        <?php endif; ?>
        <?php foreach (paginationItems($pagination['page'], $pagination['pages']) as $number): ?>
            <?php if ($number === null): ?>
            <span class="page-ellipsis" aria-hidden="true">…</span>
            <?php elseif ($number === $pagination['page']): ?>
            <span class="page-link is-current" aria-current="page" aria-label="Trang <?= $number ?>, trang hiện tại"><?= $number ?></span>
            <?php else: ?>
            <a class="page-link" href="<?= e(paginationUrl($returnQuery, $number)) ?>" aria-label="Trang <?= $number ?>"><?= $number ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php if ($pagination['page'] < $pagination['pages']): ?>
        <a class="page-link page-direction" href="<?= e(paginationUrl($returnQuery, $pagination['page'] + 1)) ?>" aria-label="Trang sau" rel="next"><span aria-hidden="true">›</span></a>
        <?php else: ?>
        <span class="page-link page-direction is-disabled" aria-disabled="true" aria-label="Trang sau"><span aria-hidden="true">›</span></span>
        <?php endif; ?>
    </nav>
    <?php endif; ?>
</div>
<?php endif; ?>

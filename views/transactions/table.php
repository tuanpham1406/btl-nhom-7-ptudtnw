<div class="table-wrap">
    <table>
        <caption class="sr-only">Danh sách giao dịch theo bộ lọc</caption>
        <thead>
            <tr>
                <th scope="col">Giao dịch</th>
                <th scope="col">Ngày</th>
                <th scope="col">Loại</th>
                <th scope="col" class="align-right">Số tiền</th>
                <th scope="col" class="align-right">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
            <tr>
                <td>
                    <span class="category-icon" aria-hidden="true" data-icon="<?= e(categoryDetails()[$row['category']]['icon'] ?? 'tag') ?>"></span>
                    <strong>
                        <?= e($row['category']) ?>
                    </strong>
                    <p class="description">
                        <?= e($row['description'] ?: 'Không có mô tả') ?>
                    </p>
                </td>
                <td class="nowrap">
                    <?= e((new DateTimeImmutable($row['date']))->format('d/m/Y')) ?>
                </td>
                <td>
                    <span class="badge <?= e($row['type']) ?>">
                        <?= $row['type'] === 'income' ? 'Thu' : 'Chi' ?>
                    </span>
                </td>
                <td class="align-right nowrap amount <?= e($row['type']) ?>">
                    <?= $row['type'] === 'income' ? '+' : '−' ?>
                    <?= e(money($row['amount'])) ?>
                </td>
                <td>
                    <div class="row-actions">
                        <a href="<?= e($returnUrl) ?>&amp;edit=<?= (int) $row['id'] ?>#transaction-form" aria-label="Sửa giao dịch <?= e($row['category']) ?>">Sửa</a>
                        <form action="transaction.php" method="post" data-confirm="Bạn có chắc muốn xóa giao dịch này?">
                            <input type="hidden" name="return_query" value="<?= e($returnQuery) ?>">
                            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <button type="submit" class="delete">Xóa</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?>
            <tr>
                <td colspan="5" class="empty">
                    <span>▤</span>
                    <h3>
                        <?= $connected ? 'Chưa có giao dịch phù hợp' : 'Dữ liệu chưa sẵn sàng' ?>
                    </h3>
                    <p>
                        <?= $connected ? 'Thêm giao dịch đầu tiên hoặc điều chỉnh bộ lọc để xem kết quả.' : 'Hoàn tất kết nối cơ sở dữ liệu để bắt đầu.' ?>
                    </p>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

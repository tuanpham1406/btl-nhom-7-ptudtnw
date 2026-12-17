<section aria-labelledby="overview-title">
    <div class="section-heading">
        <h2 id="overview-title">Tổng quan tháng</h2>
        <form method="get" class="month-form">
            <input type="hidden" name="page" value="<?= $pagination['page'] ?>">
            <input type="hidden" name="per_page" value="<?= $perPage ?>">
            <label for="month">Tháng thống kê</label>
            <?php foreach ($filters as $key => $value): ?>
            <input type="hidden" name="<?= e($key) ?>" value="<?= e($value) ?>">
            <?php endforeach; ?>
            <input type="month" min="1000-01" max="9999-12" id="month" name="month" value="<?= e($month) ?>" required>
            <button class="button small" type="submit">Xem</button>
        </form>
    </div>
    <div class="stats">
        <article class="stat">
            <span class="stat-icon green" aria-hidden="true" data-icon="down"></span>
            <p>Tổng thu</p>
            <strong>
                <?= $connected ? e(money($income)) : '—' ?>
            </strong>
            <span class="stat-caption">Thu nhập trong tháng</span>
        </article>
        <article class="stat">
            <span class="stat-icon red" aria-hidden="true" data-icon="up"></span>
            <p>Tổng chi</p>
            <strong>
                <?= $connected ? e(money($expense)) : '—' ?>
            </strong>
            <span class="stat-caption">Chi tiêu trong tháng</span>
        </article>
        <article class="stat balance">
            <span class="stat-icon purple" aria-hidden="true" data-icon="wallet"></span>
            <p>Số dư tháng</p>
            <strong>
                <?= $connected ? e(money($balance)) : '—' ?>
            </strong>
            <span class="stat-caption">Tổng thu − tổng chi</span>
        </article>
    </div>
    <div class="chart panel">
        <div>
            <h3>Dòng tiền tháng <?= e(substr($month, 5) . '/' . substr($month, 0, 4)) ?>
            </h3>
            <p class="muted">So sánh tổng thu và tổng chi</p>
        </div>
        <div class="chart-bars" role="img" aria-label="<?= e('Tổng thu ' . money($income) . ', tổng chi ' . money($expense)) ?>">
            <div class="chart-row">
                <span>Thu</span>
                <div class="track">
                    <div class="bar income" style="width:<?= $income / $maxTotal * 100 ?>%">
                    </div>
                </div>
                <b>
                    <?= $connected ? e(money($income)) : '—' ?>
                </b>
            </div>
            <div class="chart-row">
                <span>Chi</span>
                <div class="track">
                    <div class="bar expense" style="width:<?= $expense / $maxTotal * 100 ?>%">
                    </div>
                </div>
                <b>
                    <?= $connected ? e(money($expense)) : '—' ?>
                </b>
            </div>
        </div>
    </div>
    <div class="summary-table table-wrap">
        <table>
            <caption class="sr-only">Bảng thống kê tháng <?= e($month) ?>
            </caption>
            <thead>
                <tr>
                    <th scope="col">Tháng</th>
                    <th scope="col">Tổng thu</th>
                    <th scope="col">Tổng chi</th>
                    <th scope="col">Số dư</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <?= e(substr($month, 5) . '/' . substr($month, 0, 4)) ?>
                    </td>
                    <td>
                        <?= $connected ? e(money($income)) : '—' ?>
                    </td>
                    <td>
                        <?= $connected ? e(money($expense)) : '—' ?>
                    </td>
                    <td>
                        <?= $connected ? e(money($balance)) : '—' ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

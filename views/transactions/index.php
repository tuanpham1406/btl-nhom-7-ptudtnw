<?php require __DIR__ . '/../layout/header.php'; ?>
<main class="container" id="main-content">
    <div class="page-heading">
        <div>
            <p class="eyebrow">TÀI CHÍNH CỦA BẠN</p>
            <h1>Mỗi giao dịch, một bước chủ động.</h1>
            <p class="muted">Theo dõi thu chi và hiểu rõ dòng tiền của bạn mỗi ngày.</p>
        </div>
        <a class="button primary" href="#transaction-form">＋ Thêm giao dịch</a>
    </div>
    <?php if ($success): ?>
    <div class="notice success" role="status">
        <?= e($success) ?>
    </div>
    <?php endif; ?>
    <?php if ($errors): ?>
    <div class="notice error" role="alert">
        <ul>
            <?php foreach (array_unique($errors) as $error): ?>
            <li>
                <?= e($error) ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    <?php require __DIR__ . '/summary.php'; ?>
    <div class="workspace">
        <?php require __DIR__ . '/form.php'; ?>
        <section class="panel list-panel" aria-labelledby="list-title">
            <div class="panel-heading">
                <div class="section-heading">
                    <h2 id="list-title">Lịch sử giao dịch</h2>
                    <span class="count">
                        <?= $pagination['total'] ?> giao dịch</span>
                </div>
                <p class="muted">Danh sách theo bộ lọc, độc lập với thống kê tháng.</p>
            </div>
            <?php require __DIR__ . '/filters.php'; ?>
            <?php require __DIR__ . '/table.php'; ?>
            <?php require __DIR__ . '/pagination.php'; ?>
        </section>
    </div>
    <?php require __DIR__ . '/../layout/footer.php'; ?>

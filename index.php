<?php
require __DIR__ . '/transaction.php';

$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';
$hasSavedForm = isset($_SESSION['form']);
$form = $_SESSION['form'] ?? [
    'id' => '', 'date' => date('Y-m-d'), 'type' => 'expense',
    'category' => '', 'amount' => '', 'description' => '',
];
unset($_SESSION['errors'], $_SESSION['success'], $_SESSION['form']);

$month = textValue($_GET, 'month') ?: date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/D', $month) || !validDate($month . '-01')) {
    $errors[] = 'Tháng thống kê không hợp lệ, đã chuyển về tháng hiện tại.';
    $month = date('Y-m');
}
$filters = [];
foreach (['from', 'to', 'type', 'category', 'q'] as $key) $filters[$key] = textValue($_GET, $key);
$filterErrors = validateFilters($filters);
$errors = array_merge($errors, $filterErrors);
$pageNumber = requestedPage($_GET['page'] ?? null);
$perPage = requestedPageSize($_GET['per_page'] ?? null);
$pagination = paginationState(0, 1, $perPage);
$rows = [];
$income = $expense = $balance = '0.00';
$connected = false;

try {
    $editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $loadId = $editId && !$hasSavedForm ? $editId : null;
    $page = readTransactionPage(db(), $month, $filters, $loadId, $pageNumber, $perPage);
    $pagination = $page['pagination'];
    $rows = $page['rows'];
    $income = $page['totals']['income'];
    $expense = $page['totals']['expense'];
    $balance = $page['totals']['balance'];
    if ($loadId) {
        if ($page['record']) $form = $page['record'];
        else $errors[] = 'Không tìm thấy giao dịch cần sửa.';
    }
    $connected = true;
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    $errors[] = 'Chưa kết nối được CSDL. Hãy bật MySQL, import database/financedb.sql và kiểm tra cấu hình trong config/database.php.';
}

$returnQuery = contextQuery(['month' => $month, 'page' => (string) $pagination['page'], 'per_page' => (string) $perPage] + $filters);
$returnUrl = 'index.php?' . $returnQuery;
$editing = !empty($form['id']);
$maxTotal = max((float) $income, (float) $expense, 1);
require __DIR__ . '/views/transactions/index.php';

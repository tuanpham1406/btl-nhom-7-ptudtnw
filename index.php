<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/validation.php';
require __DIR__ . '/includes/transaction_repository.php';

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
$returnQuery = contextQuery(['month' => $month] + $filters);
$returnUrl = 'index.php?' . $returnQuery;
$rows = [];
$income = $expense = $balance = '0.00';
$connected = false;

try {
    $pdo = db();
    $totals = monthlySummary($pdo, $month);
    $income = $totals['income'];
    $expense = $totals['expense'];
    $balance = $totals['balance'];
    // Invalid filters must not silently broaden the result.
    if (!$filterErrors) $rows = findTransactions($pdo, $filters);
    $editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($editId && !$hasSavedForm) {
        $found = findTransaction($pdo, $editId);
        if ($found) $form = $found;
        else $errors[] = 'Không tìm thấy giao dịch cần sửa.';
    }
    $connected = true;
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    $errors[] = 'Chưa kết nối được CSDL. Hãy bật MySQL, import database/financedb.sql và kiểm tra cấu hình trong config/database.php.';
}

$editing = !empty($form['id']);
$maxTotal = max((float) $income, (float) $expense, 1);
require __DIR__ . '/views/transactions/index.php';

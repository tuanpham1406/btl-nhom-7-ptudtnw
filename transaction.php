<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/validation.php';
require __DIR__ . '/includes/pagination.php';
require __DIR__ . '/includes/transaction_repository.php';

// Read: thống kê, danh sách đã lọc và dữ liệu để sửa.
function readTransactionPage(PDO $pdo, string $month, array $filters, ?int $editId, int $requestedPage = 1, int $perPage = 10): array
{
    $valid = !validateFilters($filters);
    $pagination = paginationState($valid ? countTransactions($pdo, $filters) : 0, $requestedPage, $perPage);
    return [
        'pagination' => $pagination,
        'totals' => monthlySummary($pdo, $month),
        'rows' => $valid ? findTransactions($pdo, $filters, $perPage, $pagination['offset']) : [],
        'record' => $editId ? findTransaction($pdo, $editId) : null,
    ];
}

// Khi index.php hoặc bài kiểm thử nạp tệp này, chỉ dùng hàm đọc.
if (realpath($_SERVER['SCRIPT_FILENAME']) !== __FILE__) return;

// Create, Update, Delete: chỉ chấp nhận POST có CSRF hợp lệ.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Phương thức không được hỗ trợ.');
}
if (!is_string($_POST['csrf'] ?? null) || !hash_equals(csrf(), $_POST['csrf'])) {
    http_response_code(403);
    exit('Phiên làm việc không hợp lệ. Vui lòng quay lại và tải lại trang.');
}

$action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!in_array($action, ['create', 'update', 'delete'], true) || ($action !== 'create' && !$id)) {
    http_response_code(400);
    exit('Yêu cầu không hợp lệ.');
}

$context = [];
parse_str(textValue($_POST, 'return_query'), $context);
$returnQuery = contextQuery($context);
$data = [];
if ($action !== 'delete') {
    foreach (['date', 'type', 'category', 'amount', 'description'] as $field) {
        $data[$field] = textValue($_POST, $field);
    }
    $errors = validateTransaction($data);
    if ($errors) {
        $_SESSION['form'] = $data + ['id' => $action === 'update' ? $id : ''];
        $_SESSION['errors'] = $errors;
        redirectHome($returnQuery);
    }
}

try {
    $pdo = db();
    if ($action !== 'create' && !findTransaction($pdo, $id)) {
        $_SESSION['errors'] = ['Giao dịch không còn tồn tại.'];
        redirectHome($returnQuery);
    }
    if ($action === 'delete') {
        deleteTransaction($pdo, $id);
    } else {
        saveTransaction($pdo, $data, $action === 'update' ? $id : null);
    }
    $_SESSION['success'] = ['create' => 'Đã thêm giao dịch.', 'update' => 'Đã cập nhật giao dịch.', 'delete' => 'Đã xóa giao dịch.'][$action];
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    $_SESSION['errors'] = ['Không thể lưu dữ liệu. Hãy kiểm tra kết nối MySQL và thử lại.'];
    if ($action !== 'delete') $_SESSION['form'] = $data + ['id' => $action === 'update' ? $id : ''];
}
redirectHome($returnQuery);

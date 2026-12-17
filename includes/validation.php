<?php
declare(strict_types=1);

function textValue(array $input, string $key): string
{
    return is_string($input[$key] ?? null) ? trim($input[$key]) : '';
}

function validateTransaction(array $data): array
{
    $errors = [];
    if (!validDate($data['date'])) $errors[] = 'Ngày giao dịch không hợp lệ (năm từ 1000 đến 9999).';
    if (!in_array($data['type'], ['income', 'expense'], true)) $errors[] = 'Vui lòng chọn loại thu hoặc chi.';
    if (!in_array($data['category'], categories(), true)) $errors[] = 'Vui lòng chọn danh mục hợp lệ.';
    if (!preg_match('/^\d{1,13}(\.\d{1,2})?$/D', $data['amount']) || (float) $data['amount'] <= 0) {
        $errors[] = 'Số tiền phải lớn hơn 0, tối đa 13 chữ số và 2 chữ số thập phân.';
    }
    $length = preg_match_all('/./us', $data['description']);
    if ($length === false || $length > 500) $errors[] = 'Mô tả phải là văn bản UTF-8 và không vượt quá 500 ký tự.';
    return $errors;
}

function validateFilters(array $filters): array
{
    $errors = [];
    foreach (['from', 'to'] as $key) {
        if ($filters[$key] !== '' && !validDate($filters[$key])) $errors[] = 'Ngày lọc không hợp lệ.';
    }
    if ($filters['from'] !== '' && $filters['to'] !== '' && $filters['from'] > $filters['to']) {
        $errors[] = 'Ngày bắt đầu phải trước hoặc bằng ngày kết thúc.';
    }
    if ($filters['type'] !== '' && !in_array($filters['type'], ['income', 'expense'], true)) $errors[] = 'Loại giao dịch lọc không hợp lệ.';
    if ($filters['category'] !== '' && !in_array($filters['category'], categories(), true)) $errors[] = 'Danh mục lọc không hợp lệ.';
    if (strlen($filters['q']) > 2000 || !preg_match('//u', $filters['q'])) $errors[] = 'Từ khóa quá dài hoặc không hợp lệ.';
    return $errors;
}

// Redirects always point to index.php, retaining only known scalar fields.
function contextQuery(array $input): string
{
    $context = [];
    foreach (['month', 'from', 'to', 'type', 'category', 'q'] as $key) {
        $value = textValue($input, $key);
        if ($value !== '' && strlen($value) <= 2000) $context[$key] = $value;
    }
    if (isset($input['page']) && is_string($input['page']) && filter_var($input['page'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
        $context['page'] = $input['page'];
    }
    if (isset($input['per_page']) && in_array($input['per_page'], ['10', '20', '50'], true)) $context['per_page'] = $input['per_page'];
    return http_build_query($context);
}

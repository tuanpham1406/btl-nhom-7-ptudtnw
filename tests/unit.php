<?php
// Run with: php tests/unit.php. No database or external package is needed.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/validation.php';
require __DIR__ . '/../includes/pagination.php';

$count = 0;
function check(bool $condition, string $message): void
{
    global $count;
    if (!$condition) throw new RuntimeException($message);
    $count++;
}

$valid = ['date' => '2024-02-29', 'type' => 'income', 'category' => 'Lương', 'amount' => '1000.25', 'description' => 'Thu nhập'];
check(validateTransaction($valid) === [], 'Valid transaction was rejected.');
foreach (['0', '-1', '1e3', '1,000', '0.001', '10000000000000', '', 'abc'] as $amount) {
    check(validateTransaction(array_replace($valid, ['amount' => $amount])) !== [], 'Invalid amount accepted: ' . $amount);
}
foreach (['0.01', '9999999999999.99'] as $amount) {
    check(validateTransaction(array_replace($valid, ['amount' => $amount])) === [], 'Valid amount rejected.');
}
foreach (['2023-02-29', '2024-04-31', '2024-2-01', '0999-12-31', '0000-00-00', "2024-01-01\0"] as $date) {
    check(!validDate($date), 'Invalid date accepted: ' . $date);
}
check(validDate('1000-01-01') && validDate('9999-12-31'), 'MySQL DATE boundary rejected.');
check(validateTransaction(array_replace($valid, ['type' => 'other'])) !== [], 'Invalid type accepted.');
check(validateTransaction(array_replace($valid, ['category' => ''])) !== [], 'Empty category accepted.');
check(validateTransaction(array_replace($valid, ['description' => str_repeat('ế', 500)])) === [], '500 Unicode characters rejected.');
check(validateTransaction(array_replace($valid, ['description' => str_repeat('ế', 501)])) !== [], 'Long Unicode description accepted.');
check(validateTransaction(array_replace($valid, ['description' => "\xFF"])) !== [], 'Invalid UTF-8 accepted.');
check(money('1234567.89') === '1.234.567,89 ₫', 'Money lost decimal precision.');
check(money('-1000.00') === '-1.000 ₫', 'Negative balance formatted incorrectly.');
check(money('9999999999999.99') === '9.999.999.999.999,99 ₫', 'Large money formatted incorrectly.');
check(money('0') === '0 ₫', 'Zero formatted incorrectly.');
$filters = ['from' => '', 'to' => '', 'type' => '', 'category' => '', 'q' => ''];
check(validateFilters($filters) === [], 'Empty filters rejected.');
check(validateFilters(array_replace($filters, ['from' => '2026-12-20', 'to' => '2026-12-01'])) !== [], 'Reversed date range accepted.');
check(validateFilters(array_replace($filters, ['type' => 'unknown'])) !== [], 'Invalid filter type accepted.');
check(contextQuery(['month' => '2026-12', 'edit' => '1', 'redirect' => 'https://example.com']) === 'month=2026-12', 'Unexpected redirect query field retained.');
check(textValue(['q' => ['bad']], 'q') === '', 'Array was not rejected.');
check(e('<script>') === '&lt;script&gt;', 'HTML escaping failed.');
check(strlen(csrf()) === 64 && csrf() === csrf(), 'CSRF token unstable.');
$details = categoryDetails();
check(array_keys($details) === categories(), 'Category names differ from the validation list.');
check(array_keys(array_filter($details, fn($item) => $item['type'] === 'income')) === ['Lương', 'Thưởng', 'Đầu tư'], 'Incorrect income group.');
check(count(array_filter($details, fn($item) => $item['type'] === 'expense')) === 7, 'Incorrect expense group.');
check($details['Khác']['type'] === '', 'Shared category missing.');
$icons = array_column($details, 'icon');
check(count(array_unique($icons)) === 11 && count(preg_grep('/^[a-z]+$/', $icons)) === 11, 'Invalid category icon identifiers.');
check(validateTransaction(array_replace($valid, ['type' => 'expense'])) === [], 'Legacy category pairing rejected.');

check(requestedPage('3') === 3 && requestedPage('-1') === 1 && requestedPage(['3']) === 1, 'Page input normalization failed.');
check(requestedPageSize('50') === 50 && requestedPageSize('10000') === 10, 'Page size whitelist failed.');
$state = paginationState(21, 999, 10);
check($state['page'] === 3 && $state['offset'] === 20 && $state['from'] === 21 && $state['to'] === 21, 'Out-of-range page was not clamped.');
$state = paginationState(20, 3, 10);
check($state['page'] === 2 && $state['from'] === 11 && $state['to'] === 20, 'Last-row deletion did not clamp page.');
$state = paginationState(0, 9, 10);
check($state['page'] === 1 && $state['from'] === 0 && $state['to'] === 0, 'Empty pagination incorrect.');
check(paginationItems(5, 10) === [1, null, 4, 5, 6, null, 10], 'Page window incorrect.');
check(paginationItems(1, 1) === [1], 'Single page window incorrect.');
$url = paginationUrl('month=2026-12&type=income&per_page=20&page=1', 3);
check(strpos($url, 'type=income') !== false && strpos($url, 'per_page=20') !== false && strpos($url, 'page=3') !== false, 'Pagination lost filters.');
check(contextQuery(['page' => '-1', 'per_page' => '999']) === '', 'Invalid pagination context retained.');
echo "PASS: $count checks\n";

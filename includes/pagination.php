<?php
declare(strict_types=1);

function requestedPage($value): int
{
    return is_string($value)
        ? (filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1)
        : 1;
}

function requestedPageSize($value): int
{
    return is_string($value) && in_array($value, ['10', '20', '50'], true) ? (int) $value : 10;
}

function paginationState(int $total, int $requestedPage, int $perPage): array
{
    $pages = max(1, (int) ceil($total / $perPage));
    $current = max(1, min($requestedPage, $pages));
    $offset = ($current - 1) * $perPage;
    return [
        'total' => $total, 'page' => $current, 'per_page' => $perPage,
        'pages' => $pages, 'offset' => $offset,
        'from' => $total ? $offset + 1 : 0,
        'to' => min($offset + $perPage, $total),
    ];
}

function paginationItems(int $current, int $pages): array
{
    $numbers = [1, $pages];
    for ($number = max(1, $current - 1); $number <= min($pages, $current + 1); $number++) $numbers[] = $number;
    if ($current <= 3) $numbers = array_merge($numbers, range(1, min(5, $pages)));
    if ($current >= $pages - 2) $numbers = array_merge($numbers, range(max(1, $pages - 4), $pages));
    $numbers = array_unique($numbers);
    sort($numbers);
    $items = [];
    $previous = 0;
    foreach ($numbers as $number) {
        if ($previous && $number > $previous + 1) $items[] = null;
        $items[] = $number;
        $previous = $number;
    }
    return $items;
}

function paginationUrl(string $context, int $number): string
{
    parse_str($context, $query);
    $query['page'] = (string) $number;
    return 'index.php?' . contextQuery($query) . '#list-title';
}

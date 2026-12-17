<?php
// CLI only. Requires imported schema and config/database.php.
// Inserts test rows inside a transaction and ALWAYS rolls back; no DDL is run.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../transaction.php';

function expect(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException($message);
}

$pdo = db();
$pdo->beginTransaction();
try {
    // Find an empty month so real sample data does not affect expected totals.
    $year = null;
    for ($candidate = 2200; $candidate < 2300; $candidate++) {
        $statement = $pdo->prepare('SELECT COUNT(*) FROM transactions WHERE date >= ? AND date < ?');
        $statement->execute([$candidate . '-02-01', $candidate . '-04-01']);
        if ((int) $statement->fetchColumn() === 0) { $year = $candidate; break; }
    }
    expect($year !== null, 'No empty test period found.');
    $month = $year . '-02';
    $empty = monthlySummary($pdo, $month);
    expect((string) $empty['income'] === '0.00', 'Empty-month income must be zero.');
    $tag = 'test_' . bin2hex(random_bytes(6));
    $data = ['date' => $month . '-01', 'type' => 'income', 'category' => 'Lương', 'amount' => '1000.25', 'description' => $tag . ' 100%_!'];
    saveTransaction($pdo, $data);
    $id = (int) $pdo->lastInsertId();
    expect(findTransaction($pdo, $id)['amount'] === '1000.25', 'Create/read did not preserve DECIMAL.');
    $expense = array_replace($data, ['date' => $month . '-28', 'type' => 'expense', 'category' => 'Ăn uống', 'amount' => '100.10']);
    saveTransaction($pdo, $expense);
    $expenseId = (int) $pdo->lastInsertId();
    saveTransaction($pdo, array_replace($data, ['date' => $year . '-03-01', 'amount' => '9999']));
    $summary = monthlySummary($pdo, $month);
    expect($summary['income'] === '1000.25' && $summary['expense'] === '100.10' && $summary['balance'] === '900.15', 'Monthly totals or next-month boundary incorrect.');
    $filters = ['from' => $month . '-01', 'to' => $month . '-28', 'type' => 'expense', 'category' => 'Ăn uống', 'q' => $tag . ' 100%_!'];
    $page = readTransactionPage($pdo, $month, $filters, $id);
    $rows = $page['rows'];
    expect($page['totals'] === $summary, 'List filters changed monthly totals.');
    expect((int) $page['record']['id'] === $id, 'Edit record lost when filtered out.');
    $bad = readTransactionPage($pdo, $month, array_replace($filters, ['from' => $year . '-02-30']), null);
    expect($bad['rows'] === [] && $bad['record'] === null, 'Invalid filter or missing edit ID mishandled.');
    expect(count($rows) === 1 && (int) $rows[0]['id'] === $expenseId, 'Combined filters or literal wildcard search failed.');
    saveTransaction($pdo, array_replace($expense, ['amount' => '200.20']), $expenseId);
    expect(monthlySummary($pdo, $month)['balance'] === '800.05', 'Update did not refresh monthly totals.');
    deleteTransaction($pdo, $expenseId);
    expect(findTransaction($pdo, $expenseId) === null, 'Delete failed.');
    expect(monthlySummary($pdo, $month)['expense'] === '0.00', 'Deleted amount remains in totals.');
    // Build three pages in an isolated test month, including same-date ties.
    $ids = [];
    $pagedData = array_replace($data, ['description' => $tag . '_pagination']);
    for ($index = 0; $index < 21; $index++) {
        saveTransaction($pdo, $pagedData);
        $ids[] = (int) $pdo->lastInsertId();
    }
    $pagedFilters = ['from' => '', 'to' => '', 'type' => '', 'category' => '', 'q' => $tag . '_pagination'];
    $first = readTransactionPage($pdo, $month, $pagedFilters, null, 1, 10);
    $second = readTransactionPage($pdo, $month, $pagedFilters, null, 2, 10);
    $last = readTransactionPage($pdo, $month, $pagedFilters, null, 999, 10);
    expect($first['pagination']['total'] === 21 && count($first['rows']) === 10, 'Filtered count/page size incorrect.');
    expect($first['totals'] === $second['totals'], 'Changing page changed monthly totals.');
    expect(!array_intersect(array_column($first['rows'], 'id'), array_column($second['rows'], 'id')), 'Pages overlap.');
    expect((int) $first['rows'][0]['id'] === end($ids), 'Same-date ID ordering incorrect.');
    expect($last['pagination']['page'] === 3 && count($last['rows']) === 1, 'Oversized page incorrect.');
    deleteTransaction($pdo, (int) $last['rows'][0]['id']);
    $afterDelete = readTransactionPage($pdo, $month, $pagedFilters, null, 3, 10);
    expect($afterDelete['pagination']['page'] === 2 && count($afterDelete['rows']) === 10, 'Deletion left an empty final page.');
    $large = readTransactionPage($pdo, $month, $pagedFilters, null, 1, 50);
    expect(count($large['rows']) === 20 && $large['pagination']['pages'] === 1, 'Page size switch failed.');
    echo "PASS: CRUD, combined filters, decimal totals, month boundary and pagination. Test data rolled back.\n";
} finally {
    $pdo->rollBack();
}

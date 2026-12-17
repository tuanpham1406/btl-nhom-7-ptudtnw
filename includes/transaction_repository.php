<?php
declare(strict_types=1);

function monthlySummary(PDO $pdo, string $month): array
{
    $start = new DateTimeImmutable($month . '-01');
    // MySQL DATE ends at 9999-12-31; avoid an out-of-range year 10000.
    $operator = $month === '9999-12' ? '<=' : '<';
    $end = $month === '9999-12' ? '9999-12-31' : $start->modify('+1 month')->format('Y-m-d');
    $statement = $pdo->prepare(
        "SELECT COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS income,
                COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS expense,
                COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END), 0) AS balance
         FROM transactions WHERE date >= ? AND date $operator ?"
    );
    $statement->execute([$start->format('Y-m-d'), $end]);
    return $statement->fetch();
}

function transactionConditions(array $filters): array
{
    $where = [];
    $params = [];
    foreach (['from' => '>=', 'to' => '<='] as $key => $operator) {
        if ($filters[$key] !== '') {
            $where[] = "date $operator ?";
            $params[] = $filters[$key];
        }
    }
    foreach (['type', 'category'] as $key) {
        if ($filters[$key] !== '') {
            $where[] = "$key = ?";
            $params[] = $filters[$key];
        }
    }
    if ($filters['q'] !== '') {
        // Treat LIKE wildcards as literal search text.
        $search = '%' . strtr($filters['q'], ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $where[] = "(description LIKE ? ESCAPE '!' OR category LIKE ? ESCAPE '!')";
        $params[] = $search;
        $params[] = $search;
    }
    return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
}

function countTransactions(PDO $pdo, array $filters): int
{
    [$where, $params] = transactionConditions($filters);
    $statement = $pdo->prepare('SELECT COUNT(*) FROM transactions' . $where);
    $statement->execute($params);
    return (int) $statement->fetchColumn();
}

function findTransactions(PDO $pdo, array $filters, int $limit = 10, int $offset = 0): array
{
    [$where, $params] = transactionConditions($filters);
    $statement = $pdo->prepare('SELECT * FROM transactions' . $where
        . ' ORDER BY date DESC, id DESC LIMIT ? OFFSET ?');
    foreach ($params as $index => $value) $statement->bindValue($index + 1, $value, PDO::PARAM_STR);
    $statement->bindValue(count($params) + 1, $limit, PDO::PARAM_INT);
    $statement->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
    $statement->execute();
    return $statement->fetchAll();
}

function findTransaction(PDO $pdo, int $id): ?array
{
    $statement = $pdo->prepare('SELECT * FROM transactions WHERE id = ?');
    $statement->execute([$id]);
    return $statement->fetch() ?: null;
}

function saveTransaction(PDO $pdo, array $data, ?int $id = null): void
{
    if ($id !== null) {
        $statement = $pdo->prepare('UPDATE transactions SET date = :date, type = :type, category = :category, amount = :amount, description = :description WHERE id = :id');
        $statement->execute($data + ['id' => $id]);
        return;
    }
    $statement = $pdo->prepare('INSERT INTO transactions (date, type, category, amount, description) VALUES (:date, :type, :category, :amount, :description)');
    $statement->execute($data);
}

function deleteTransaction(PDO $pdo, int $id): void
{
    $statement = $pdo->prepare('DELETE FROM transactions WHERE id = ?');
    $statement->execute([$id]);
}

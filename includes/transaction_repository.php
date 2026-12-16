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

function findTransactions(PDO $pdo, array $filters): array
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
    $statement = $pdo->prepare('SELECT * FROM transactions'
        . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY date DESC, id DESC');
    $statement->execute($params);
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

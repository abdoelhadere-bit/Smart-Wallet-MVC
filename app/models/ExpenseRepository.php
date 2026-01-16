<?php
declare(strict_types=1);

require __DIR__ . '/Expense.php';

class ExpenseRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function allByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT id, user_id, category_id, amount, label
            FROM expenses
            WHERE user_id = :uid
            ORDER BY id DESC
        ");
        $stmt->execute(['uid' => $userId]);

        $rows = $stmt->fetchAll();
        $expenses = [];

        foreach ($rows as $r) {
            $expenses[] = new Expense(
                (int)$r['id'],
                (int)$r['user_id'],
                (int)$r['category_id'],
                (float)$r['amount'],
                (string)$r['label']
            );
        }

        return $expenses;
    }

    public function create(int $userId, int $categoryId, float $amount, string $label): void
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO expenses (user_id, category_id, amount, label)
            VALUES (:uid, :cid, :amount, :label)
        ");
        $stmt->execute([
            'uid' => $userId,
            'cid' => $categoryId,
            'amount' => $amount,
            'label' => $label
        ]);
    }

    public function delete(int $userId, int $id): void
    {
        $stmt = $this->pdo->prepare("
            DELETE FROM expenses
            WHERE id = :id AND user_id = :uid
        ");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
    }
}

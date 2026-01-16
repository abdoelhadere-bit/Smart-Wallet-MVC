<?php
declare(strict_types=1);

require __DIR__ . '/Income.php';

class IncomeRepository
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
            FROM incomes
            WHERE user_id = :uid
            ORDER BY id DESC
        ");
        $stmt->execute(['uid' => $userId]);

        $rows = $stmt->fetchAll();
        $incomes = [];

        foreach ($rows as $r) {
            $incomes[] = new Income(
                (int)$r['id'],
                (int)$r['user_id'],
                (int)$r['category_id'],
                (float)$r['amount'],
                (string)($r['label'] ?? '')
            );
        }

        return $incomes;
    }

    public function create(int $userId, int $categoryId, float $amount, string $label): void
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO incomes (user_id, category_id, amount, label)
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
            DELETE FROM incomes
            WHERE id = :id AND user_id = :uid
        ");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
    }
    public function findById(int $userId, int $id): ?Income
    {
        $stmt = $this->pdo->prepare("
            SELECT id, user_id, category_id, amount, label
            FROM incomes
            WHERE id = :id AND user_id = :uid
            LIMIT 1
        ");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        $r = $stmt->fetch();

        if (!$r) return null;

        return new Income(
            (int)$r['id'],
            (int)$r['user_id'],
            (int)$r['category_id'],
            (float)$r['amount'],
            (string)($r['label'] ?? '')
        );
    }

    public function update(int $userId, int $id, int $categoryId, float $amount, string $label): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE incomes
            SET category_id = :cid, amount = :amount, label = :label
            WHERE id = :id AND user_id = :uid
        ");
        $stmt->execute([
            'cid' => $categoryId,
            'amount' => $amount,
            'label' => $label,
            'id' => $id,
            'uid' => $userId
        ]);
    }

    

}

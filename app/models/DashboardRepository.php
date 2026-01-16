<?php
declare(strict_types=1);

class DashboardRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function totalIncomes(int $userId): float
    {
        $stmt = $this->pdo->prepare("SELECT COALESCE(SUM(amount), 0) AS total FROM incomes WHERE user_id = :uid");
        $stmt->execute(['uid' => $userId]);
        return (float) $stmt->fetchColumn();
    }

    public function totalExpenses(int $userId): float
    {
        $stmt = $this->pdo->prepare("SELECT COALESCE(SUM(amount), 0) AS total FROM expenses WHERE user_id = :uid");
        $stmt->execute(['uid' => $userId]);
        return (float) $stmt->fetchColumn();
    }
}

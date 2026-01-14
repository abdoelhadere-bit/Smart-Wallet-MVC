<?php
declare(strict_types=1);

class Category
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function count(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) AS c FROM categories");
        $row = $stmt->fetch();
        return (int) $row['c'];
    }
}

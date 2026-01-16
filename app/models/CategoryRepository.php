<?php
declare(strict_types=1);

require __DIR__ . '/Category.php';

class CategoryRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function allByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare("SELECT id, user_id, name ,type FROM categories WHERE user_id = :uid ORDER BY id DESC");
        $stmt->execute(['uid' => $userId]);
        $rows = $stmt->fetchAll();

        $categories = [];
        foreach ($rows as $r) {
            $categories[] = new Category((int)$r['id'], (int)$r['user_id'], (string)$r['name'], (string)$r['type']);
        }
        return $categories;
    }

    public function create(int $userId, string $name, string $type): Category
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO categories (user_id, name, type)
            VALUES (:uid, :name, :type)
            RETURNING id, user_id, name");
        $stmt->execute(['uid' => $userId, 'name' => $name, 'type' => $type]);
        $r = $stmt->fetch();

        return new Category((int)$r['id'], (int)$r['user_id'], (string)$r['name'], (string)$r['type']);
    }

    public function delete(int $userId, int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM categories WHERE id = :id AND user_id = :uid");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
    }

    public function findById(int $userId, int $id): ?Category
    {
        $stmt = $this->pdo->prepare("SELECT id, user_id, name FROM categories WHERE id = :id AND user_id = :uid LIMIT 1");
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        $r = $stmt->fetch();

        if (!$r) return null;

        return new Category((int)$r['id'], (int)$r['user_id'], (string)$r['name']);
    }

    public function update(int $userId, int $id, string $name, string $type): void
    {
        $stmt = $this->pdo->prepare("UPDATE categories SET name = :name, type = :type WHERE id = :id AND user_id = :uid");
        $stmt->execute(['name' => $name, 'type' => $type, 'id' => $id, 'uid' => $userId]);
    }

}

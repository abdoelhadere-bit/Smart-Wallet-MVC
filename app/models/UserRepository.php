<?php
declare(strict_types=1);

require __DIR__ . '/User.php';

class UserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare("SELECT id, name, email, password_hash FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new User(
            (int)$row['id'],
            (string)$row['name'],
            (string)$row['email'],
            (string)$row['password_hash']
        );
    }

    public function create(string $name, string $email, string $plainPassword): User
    {
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare("
            INSERT INTO users (name, email, password_hash)
            VALUES (:name, :email, :hash)
            RETURNING id, name, email, password_hash
        ");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'hash' => $hash,
        ]);

        $row = $stmt->fetch();

        return new User(
            (int)$row['id'],
            (string)$row['name'],
            (string)$row['email'],
            (string)$row['password_hash']
        );
    }
}

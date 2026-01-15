<?php
declare(strict_types=1);

class Controller
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    protected function db(): PDO
    {
        return Database::getConnection($this->config);
    }

    protected function view(string $path, array $data = []): void
    {
        extract($data);

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/' . $path . '.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    protected function requireLogin(): int
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ?url=auth/showLogin');
            exit;
        }
        return (int) $_SESSION['user_id'];
    }
}

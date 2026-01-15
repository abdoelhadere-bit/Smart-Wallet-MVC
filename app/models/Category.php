<?php
declare(strict_types=1);

class Category
{
    private ?int $id;
    private int $userId;
    private string $name;

    public function __construct(?int $id, int $userId, string $name)
    {
        $this->id = $id;
        $this->userId = $userId;
        $this->name = $name;
    }

    public function getId(): ?int { return $this->id; }
    public function getUserId(): int { return $this->userId; }
    public function getName(): string { return $this->name; }
}

<?php
declare(strict_types=1);

class Category
{
    private ?int $id;
    private int $userId;
    private string $name;
    private string $type;

    public function __construct(?int $id, int $userId, string $name, string $type)
    {
        $this->id = $id;
        $this->userId = $userId;
        $this->name = $name;
        $this->type = $type;
    }

    public function getId(): ?int { return $this->id; }
    public function getUserId(): int { return $this->userId; }
    public function getName(): string { return $this->name; }
    public function getType(): string { return $this->type; }
}

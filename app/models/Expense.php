<?php
declare(strict_types=1);

class Expense
{
    private ?int $id;
    private int $userId;
    private int $categoryId;
    private float $amount;
    private string $label;

    public function __construct(
        ?int $id,
        int $userId,
        int $categoryId,
        float $amount,
        string $label
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->categoryId = $categoryId;
        $this->amount = $amount;
        $this->label = $label;
    }

    public function getId(): ?int { return $this->id; }
    public function getUserId(): int { return $this->userId; }
    public function getCategoryId(): int { return $this->categoryId; }
    public function getAmount(): float { return $this->amount; }
    public function getLabel(): string { return $this->label; }
}

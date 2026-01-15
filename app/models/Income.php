<?php
declare(strict_types=1);

class Income
{
    private float $amount;
    private string $label;

    public function __construct(float $amount, string $label)
    {
        $this->amount = $amount;
        $this->label = $label;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getLabel(): string
    {
        return $this->label;
    }
}

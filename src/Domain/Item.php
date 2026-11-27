<?php
declare(strict_types=1);

namespace App\Domain;

final readonly class Item
{
    public function __construct(public string $name, public Money $unitPrice, public int $quantity)
    {
        if ($quantity < 1) {
            throw new \InvalidArgumentException('Quantité invalide');
        }
    }

    public function lineTotal(): Money { return $this->unitPrice->times($this->quantity); }
}

<?php
declare(strict_types=1);

namespace App\Domain;

final readonly class Order
{
    /** @param Item[] $items */
    public function __construct(public string $email, public array $items, public Money $deliveryFee)
    {
        if ($items === []) {
            throw new \InvalidArgumentException('Commande vide');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Email invalide');
        }
    }

    public function subtotal(): Money
    {
        $total = Money::zero();
        foreach ($this->items as $item) {
            $total = $total->plus($item->lineTotal());
        }
        return $total;
    }
}

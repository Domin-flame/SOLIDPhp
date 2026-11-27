<?php
declare(strict_types=1);

namespace App\Domain;

final readonly class SavedOrder
{
    public function __construct(public int $id, public Order $order, public Money $total) {}
}

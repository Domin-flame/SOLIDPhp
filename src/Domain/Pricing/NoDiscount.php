<?php
declare(strict_types=1);

namespace App\Domain\Pricing;

use App\Domain\{Money, Order};

final class NoDiscount implements DiscountPolicy
{
    public function discountFor(Order $order): Money
    {
        return Money::zero();
    }
}

<?php
declare(strict_types=1);

namespace App\Domain\Pricing;

use App\Domain\{Money, Order};

final class MemberDiscount implements DiscountPolicy
{
    public function discountFor(Order $order): Money
    {
        return $order->subtotal()->percent(5);
    }
}

<?php
declare(strict_types=1);

namespace App\Domain\Pricing;

use App\Domain\{Money, Order};

final class Pricing
{
    public function __construct(private DiscountPolicy $policy) {}

    public function total(Order $order): Money
    {
        return $order->subtotal()
            ->minus($this->policy->discountFor($order))
            ->plus($order->deliveryFee);
    }
}

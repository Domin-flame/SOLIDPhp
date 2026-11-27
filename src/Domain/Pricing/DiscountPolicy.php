<?php
declare(strict_types=1);

namespace App\Domain\Pricing;

use App\Domain\{Money, Order};

// OCP : le contrat autour duquel les remises varient
interface DiscountPolicy
{
    public function discountFor(Order $order): Money;
}

<?php
declare(strict_types=1);

namespace App\Application;

use App\Application\Port\{Notifier, OrderWriter, PaymentAuthorizer};
use App\Domain\{Order, SavedOrder};
use App\Domain\Pricing\Pricing;

// SRP : orchestre le cas d'usage. DIP : ne connaît que des contrats.
final class OrderService
{
    public function __construct(
        private OrderWriter $repo,
        private PaymentAuthorizer $pay,
        private Pricing $pricing,
        private Notifier $notify,
    ) {}

    public function place(Order $order): SavedOrder
    {
        $total = $this->pricing->total($order);
        $saved = $this->repo->add($order, $total);
        $this->pay->authorize($total);
        $this->notify->orderReceived($saved);
        return $saved;
    }
}

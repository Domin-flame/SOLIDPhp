<?php
declare(strict_types=1);

namespace App\Bootstrap;

use App\Application\OrderService;
use App\Application\Port\OrderReader;
use App\Domain\Pricing\{EventDiscount, MemberDiscount, NoDiscount, Pricing};
use App\Infrastructure\{CardGateway, JsonFileOrderRepository, LogNotifier};

// Point de composition (DIP) : le SEUL endroit qui connaît les classes concrètes
final class Container
{
    private ?JsonFileOrderRepository $repo = null;

    public function __construct(private string $storageDir) {}

    public function orderReader(): OrderReader { return $this->repo(); }

    public function orderService(string $customerType): OrderService
    {
        $policy = match ($customerType) {
            'standard' => new NoDiscount(),
            'member' => new MemberDiscount(),
            'event' => new EventDiscount(),
            default => throw new \InvalidArgumentException("customer_type inconnu : $customerType"),
        };
        return new OrderService(
            $this->repo(),
            new CardGateway(),
            new Pricing($policy),
            new LogNotifier($this->storageDir . '/notifications.log'),
        );
    }

    private function repo(): JsonFileOrderRepository
    {
        return $this->repo ??= new JsonFileOrderRepository($this->storageDir . '/orders.json');
    }
}

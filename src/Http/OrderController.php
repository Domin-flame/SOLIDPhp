<?php
declare(strict_types=1);

namespace App\Http;

use App\Application\Port\OrderReader;
use App\Domain\{Item, Money, Order};

// Couche HTTP : convertit JSON <-> domaine, rien d'autre
final class OrderController
{
    public function __construct(private \Closure $serviceFor, private OrderReader $reader) {}

    public function create(array $query, string $rawBody): void
    {
        $data = json_decode($rawBody, true);
        if (!is_array($data)) {
            JsonResponse::send(400, ['error' => 'JSON invalide']);
            return;
        }
        try {
            $service = ($this->serviceFor)((string) ($query['customer_type'] ?? 'standard'));
            $saved = $service->place($this->toDomain($data));
            JsonResponse::send(201, ['id' => $saved->id, 'total' => $saved->total->format()]);
        } catch (\InvalidArgumentException $e) {
            JsonResponse::send(422, ['error' => $e->getMessage()]);
        }
    }

    public function show(int $id): void
    {
        $saved = $this->reader->get($id);
        if ($saved === null) {
            JsonResponse::send(404, ['error' => 'commande introuvable']);
            return;
        }
        JsonResponse::send(200, ['id' => $saved->id, 'total' => $saved->total->format()]);
    }

    private function toDomain(array $d): Order
    {
        $items = array_map(fn(array $l) => new Item(
            (string) ($l['name'] ?? throw new \InvalidArgumentException('name manquant')),
            new Money((int) ($l['unit_price_cents'] ?? throw new \InvalidArgumentException('unit_price_cents manquant'))),
            (int) ($l['quantity'] ?? throw new \InvalidArgumentException('quantity manquant')),
        ), (array) ($d['lines'] ?? []));
        return new Order((string) ($d['email'] ?? ''), $items, new Money((int) ($d['delivery_fee_cents'] ?? 0)));
    }
}

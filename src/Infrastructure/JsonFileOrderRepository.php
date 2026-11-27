<?php
declare(strict_types=1);

namespace App\Infrastructure;

use App\Application\Port\{OrderReader, OrderWriter};
use App\Domain\{Item, Money, Order, SavedOrder};

// Un seul adaptateur implémente OrderWriter ET OrderReader.
// Persistance dans un fichier : le serveur PHP intégré ne garde rien en mémoire entre deux requêtes.
final class JsonFileOrderRepository implements OrderWriter, OrderReader
{
    public function __construct(private string $path) {}

    public function add(Order $order, Money $total): SavedOrder
    {
        $rows = $this->load();
        $id = count($rows) + 1;
        $rows[$id] = [
            'email' => $order->email,
            'delivery_fee_cents' => $order->deliveryFee->cents,
            'total_cents' => $total->cents,
            'items' => array_map(fn(Item $i) => [
                'name' => $i->name,
                'unit_price_cents' => $i->unitPrice->cents,
                'quantity' => $i->quantity,
            ], $order->items),
        ];
        if (!is_dir(dirname($this->path))) {
            mkdir(dirname($this->path), 0777, true);
        }
        file_put_contents($this->path, json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        return new SavedOrder($id, $order, $total);
    }

    public function get(int $id): ?SavedOrder
    {
        $r = $this->load()[$id] ?? null;
        if ($r === null) {
            return null;
        }
        $items = array_map(
            fn(array $i) => new Item($i['name'], new Money($i['unit_price_cents']), $i['quantity']),
            $r['items'],
        );
        return new SavedOrder($id, new Order($r['email'], $items, new Money($r['delivery_fee_cents'])), new Money($r['total_cents']));
    }

    private function load(): array
    {
        if (!is_file($this->path)) {
            return [];
        }
        $data = json_decode((string) file_get_contents($this->path), true);
        return is_array($data) ? $data : [];
    }
}

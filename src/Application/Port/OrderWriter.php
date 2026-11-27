<?php
declare(strict_types=1);

namespace App\Application\Port;

use App\Domain\{Money, Order, SavedOrder};

// ISP : le service de création n'a besoin que d'écrire
interface OrderWriter
{
    public function add(Order $order, Money $total): SavedOrder;
}

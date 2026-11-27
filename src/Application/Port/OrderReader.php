<?php
declare(strict_types=1);

namespace App\Application\Port;

use App\Domain\SavedOrder;

// ISP : la consultation n'a besoin que de lire
interface OrderReader
{
    public function get(int $id): ?SavedOrder;
}

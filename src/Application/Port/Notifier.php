<?php
declare(strict_types=1);

namespace App\Application\Port;

use App\Domain\SavedOrder;

interface Notifier
{
    public function orderReceived(SavedOrder $saved): void;
}

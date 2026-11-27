<?php
declare(strict_types=1);

namespace App\Infrastructure;

use App\Application\Port\Notifier;
use App\Domain\SavedOrder;

final class NullNotifier implements Notifier
{
    public function orderReceived(SavedOrder $saved): void {}
}

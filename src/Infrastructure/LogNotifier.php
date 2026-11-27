<?php
declare(strict_types=1);

namespace App\Infrastructure;

use App\Application\Port\Notifier;
use App\Domain\SavedOrder;

final class LogNotifier implements Notifier
{
    public function __construct(private string $file) {}

    public function orderReceived(SavedOrder $saved): void
    {
        $line = sprintf("[%s] commande %d reçue, total %s\n", date('c'), $saved->id, $saved->total->format());
        file_put_contents($this->file, $line, FILE_APPEND | LOCK_EX);
    }
}

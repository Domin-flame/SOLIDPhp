<?php
declare(strict_types=1);

namespace App\Application\Port;

use App\Domain\Money;

// LSP : ce que TOUS les moyens de paiement savent faire
interface PaymentAuthorizer
{
    public function authorize(Money $amount): string;
}

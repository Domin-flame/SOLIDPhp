<?php
declare(strict_types=1);

namespace App\Infrastructure;

use App\Application\Port\PaymentAuthorizer;
use App\Domain\Money;

// Autorise seulement : il n'implémente pas RefundablePayment, donc aucune promesse trompeuse
final class CashOnDelivery implements PaymentAuthorizer
{
    public function authorize(Money $amount): string { return 'collect-on-delivery'; }
}

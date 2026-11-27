<?php
declare(strict_types=1);

namespace App\Infrastructure;

use App\Application\Port\{PaymentAuthorizer, RefundablePayment};
use App\Domain\Money;

// Paiement simulé : peut autoriser ET rembourser
final class CardGateway implements PaymentAuthorizer, RefundablePayment
{
    public function authorize(Money $amount): string { return 'card-' . $amount->format(); }
    public function refund(string $paymentId): void {}
}

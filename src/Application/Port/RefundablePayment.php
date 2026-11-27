<?php
declare(strict_types=1);

namespace App\Application\Port;

// LSP : seulement certains moyens de paiement
interface RefundablePayment
{
    public function refund(string $paymentId): void;
}

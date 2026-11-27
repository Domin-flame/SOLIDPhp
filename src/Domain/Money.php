<?php
declare(strict_types=1);

namespace App\Domain;

final readonly class Money
{
    public function __construct(public int $cents)
    {
        if ($cents < 0) {
            throw new \InvalidArgumentException('Montant négatif');
        }
    }

    public static function zero(): self { return new self(0); }
    public function plus(Money $o): self { return new self($this->cents + $o->cents); }
    public function minus(Money $o): self { return new self($this->cents - $o->cents); }
    public function times(int $q): self { return new self($this->cents * $q); }
    public function percent(int $p): self { return new self(intdiv($this->cents * $p, 100)); }
    public function format(): string { return number_format($this->cents / 100, 2, '.', ''); }
}

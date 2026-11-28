<?php

declare(strict_types=1);

namespace App\Domain\Academia;

class PlanoAnual extends Plano
{
    public function __construct(float $valorBase = 120.0)
    {
        parent::__construct('Plano Anual', $valorBase);
    }

    public function tipo(): string { return 'anual'; }
    public function duracaoMeses(): int { return 12; }
    public function taxaMatricula(): float { return 0.0; }

    public function calcularMensalidade(): float
    {
        return round($this->getValorBase() * 0.80, 2);
    }
}
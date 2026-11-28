<?php

declare(strict_types=1);

namespace App\Domain\Academia;

class PlanoTrimestral extends Plano
{
    public function __construct(float $valorBase = 120.0)
    {
        parent::__construct('Plano Trimestral', $valorBase);
    }

    public function tipo(): string { return 'trimestral'; }
    public function duracaoMeses(): int { return 3; }
    public function taxaMatricula(): float { return 25.0; }

    public function calcularMensalidade(): float
    {
        return round($this->getValorBase() * 0.90, 2);
    }
}
<?php

declare(strict_types=1);

namespace App\Domain\Academia;

class PlanoMensal extends Plano
{
    public function __construct(float $valorBase = 120.0)
    {
        parent::__construct('Plano Mensal', $valorBase);
    }

    public function tipo(): string { return 'mensal'; }
    public function duracaoMeses(): int { return 1; }
    public function taxaMatricula(): float { return 50.0; }

    public function calcularMensalidade(): float
    {
        return round($this->getValorBase(), 2);
    }
}
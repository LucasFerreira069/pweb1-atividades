<?php

declare(strict_types=1);

namespace App\Domain\Academia;

use InvalidArgumentException;

abstract class Plano
{
    private string $nome;
    private float $valorBase;

    public function __construct(string $nome, float $valorBase)
    {
        if (trim($nome) === '') {
            throw new InvalidArgumentException('O plano precisa ter um nome.');
        }
        if ($valorBase <= 0) {
            throw new InvalidArgumentException('O valor base deve ser maior que zero.');
        }
        $this->nome = trim($nome);
        $this->valorBase = $valorBase;
    }

    public function getNome(): string { return $this->nome; }
    public function getValorBase(): float { return $this->valorBase; }

    abstract public function tipo(): string;
    abstract public function duracaoMeses(): int;
    abstract public function taxaMatricula(): float;
    abstract public function calcularMensalidade(): float;

    public function calcularTotal(): float
    {
        return round(
            $this->calcularMensalidade() * $this->duracaoMeses() + $this->taxaMatricula(),
            2
        );
    }

    public function paraArray(): array
    {
        return [
            'nome' => $this->nome,
            'tipo' => $this->tipo(),
            'valor_base' => $this->valorBase,
            'mensalidade' => $this->calcularMensalidade(),
            'duracao_meses' => $this->duracaoMeses(),
            'taxa_matricula' => $this->taxaMatricula(),
            'total' => $this->calcularTotal(),
        ];
    }
}
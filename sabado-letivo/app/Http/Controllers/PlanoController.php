<?php

namespace App\Http\Controllers;

use App\Domain\Academia\Plano;
use App\Domain\Academia\PlanoAnual;
use App\Domain\Academia\PlanoMensal;
use App\Domain\Academia\PlanoTrimestral;

class PlanoController extends Controller
{
    private function criar(array $dados): Plano
    {
        return match ($dados['tipo']) {
            'mensal' => new PlanoMensal((float) $dados['valor']),
            'trimestral' => new PlanoTrimestral((float) $dados['valor']),
            'anual' => new PlanoAnual((float) $dados['valor']),
        };
    }

    private function itens(): array
    {
        $fixos = [
            new PlanoMensal(120.0),
            new PlanoTrimestral(150.0),
            new PlanoAnual(130.0),
        ];

    
        $cadastrados = array_map(
            fn (array $dados) => $this->criar($dados),
            session('planos', [])
        );

        return array_merge($fixos, $cadastrados);
    }

    public function index()
    {
        return view('planos.index', ['planos' => $this->itens()]);
    }
}
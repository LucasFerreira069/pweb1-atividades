<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use InvalidArgumentException;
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

        public function show(int $indice)
    {
        $planos = $this->itens();

        if (!isset($planos[$indice])) {
            abort(404);
        }

        return view('planos.show', [
            'plano' => $planos[$indice],
            'indice' => $indice,
        ]);
    }

        public function json()
    {
        $dados = array_map(fn ($plano) => $plano->paraArray(), $this->itens());

        return response()->json($this->itens());
    }

        public function create()
    {
        return view('planos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'tipo' => 'required|in:mensal,trimestral,anual',
            'valor' => 'required|numeric',
        ]);

        try {
            $plano = $this->criar($dados);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['valor' => $e->getMessage()])->withInput();
        }

        session()->push('planos', $dados);

        return redirect()->route('planos.index')
            ->with('sucesso', "{$plano->getNome()} cadastrado!");
    }
}
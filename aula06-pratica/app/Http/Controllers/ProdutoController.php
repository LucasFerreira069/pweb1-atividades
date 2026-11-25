<?php

namespace App\Http\Controllers;

class ProdutoController extends Controller
{
    private function produtos(): array
    {
        return [
            1 => ['nome' => 'Queijo coalho', 'preco' => 25.0],
            2 => ['nome' => 'Doce de leite', 'preco' => 12.5],
            3 => ['nome' => 'Mel de abelha', 'preco' => 18.0],
        ];
    }

    public function index()
    {
        return view('produtos.index', ['produtos' => $this->produtos()]);
    }

    public function show(int $id)
    {
        $produtos = $this->produtos();

        if (!isset($produtos[$id])) {
            abort(404);
        }

        return view('produtos.show', ['id' => $id, 'produto' => $produtos[$id]]);
    }
}
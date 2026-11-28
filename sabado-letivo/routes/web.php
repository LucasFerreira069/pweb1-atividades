<?php

use App\Http\Controllers\PlanoController;
use App\Domain\Academia\PlanoTrimestral;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio', [
        'sistema' => 'Iron Force',
        'tema' => 'Tema 07: Academia - planos mensal, trimestral e anual',
    ]);
})->name('inicio');

Route::get('/sobre', function () {
    return 'Sistema de gestão da Academia Força Total: planos mensal, trimestral e anual.';
});

Route::get('/status', function () {
    return [
        'sistema' => 'Academia Iron Force',
        'tema' => 'Tema 07: Academia',
        'autor' => 'Lucas Ferreira da Silva Filho',
        'versao' => '1.0',
    ];
});

Route::get('/simular/{valor}', function (float $valor) {
    try {
        $plano = new PlanoTrimestral($valor);
    } catch (InvalidArgumentException $e) {
        return response($e->getMessage(), 422);
    }

    $mensalidade = number_format($plano->calcularMensalidade(), 2, ',', '.');
    $base = number_format($valor, 2, ',', '.');

    return "{$plano->getNome()} com valor base de R$ $base: mensalidade de R$ $mensalidade.";
})->where('valor', '[0-9]+(\.[0-9]+)?');

Route::get('/manutencao', function () {
    return response('Sistema em manutenção', 503);
});

Route::get('/planos', [PlanoController::class, 'index'])->name('planos.index');

Route::get('/planos/novo', [PlanoController::class, 'create'])->name('planos.create');
Route::post('/planos', [PlanoController::class, 'store'])->name('planos.store');

Route::get('/planos/{indice}', [PlanoController::class, 'show'])
    ->whereNumber('indice')
    ->name('planos.show');

Route::redirect('/inicio', '/', 302);

Route::get('/planos/json', [PlanoController::class, 'json'])->name('planos.json');

Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});
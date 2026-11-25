<?php

use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pagina', ['titulo' => 'Feira Digital', 'texto' => 'Bem-vindo à Feira Digital.'])->name('inicio');

Route::get('/ola', function () {
    return 'Ola, mundo';
});

Route::view('/sobre', 'pagina', ['titulo' => 'Sobre', 'texto' => 'A Feira Digital é um projeto da disciplina de Programação Web I.'])->name('sobre');

Route::view('/contato', 'pagina', ['titulo' => 'Contato', 'texto' => 'Fale com a gente: contato@feiradigital.test'])->name('contato');

Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');

Route::get('/produtos/{id}', [ProdutoController::class, 'show'])
    ->whereNumber('id')
    ->name('produtos.show');

Route::fallback(function () {
    return response('Página não encontrada', 404);
});


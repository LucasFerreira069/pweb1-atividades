<?php

use App\Http\Controllers\CardapioController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InscricaoController;

Route::view('/', 'pagina', ['titulo' => 'Feira Digital', 'texto' => 'Bem-vindo à Feira Digital.'])->name('inicio');

Route::get('/ola', function () {
    return 'Ola, mundo';
});

Route::view('/quem-somos', 'pagina', ['titulo' => 'Sobre', 'texto' => 'A Feira Digital é um projeto da disciplina de Programação Web I.'])->name('sobre');

Route::view('/fale-conosco', 'pagina', ['titulo' => 'Contato', 'texto' => 'Fale com a gente: contato@feiradigital.test'])->name('contato');

Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');

Route::get('/produtos/{id}', [ProdutoController::class, 'show'])
    ->whereNumber('id')
    ->name('produtos.show');

Route::get('/meu-nome', function () {
    return 'Meu nome é Lucas Ferreira da Silva Filho e estudo ADS no IFCE.';
});

Route::get('/cartao', function () {
    return '
        <h2>Lucas Ferreira da Silva Filho</h2>
        <p>4º semestre de ADS no IFCE</p>
        <ul>
            <li>Jogos</li>
            <li>Esportes</li>
            <li>Tecnologia</li>
        </ul>
    ';
});

Route::get('/perfil-json', function () {
    return [
        'nome' => 'Lucas Ferreira da Silva Filho',
        'semestre' => 4,
        'media' => 8.0,
        'bolsista' => false,
        'disciplinas' => ['Programação Web I', 'Ciência de Dados', 'Análise e Projeto de Sistemas', 'Educação Física', 'Gestão de projetos', 'Programação para Dispositivos móveis'],
        'endereco' => ['cidade' => 'Boa Viagem', 'uf' => 'CE'],
    ];
});

Route::get('/perfil-criado', function () {
    return response()->json([
        'nome' => 'Lucas Ferreira da Silva Filho',
        'semestre' => 4,
        'media' => 8.5,
        'bolsista' => false,
        'disciplinas' => ['Programação Web I', 'Ciência de Dados', 'Análise e Projeto de Sistemas', 'Educação Física', 'Gestão de projetos', 'Programação para Dispositivos móveis'],
        'endereco' => ['cidade' => 'Boa Viagem', 'uf' => 'CE'],
    ], 201);
});


Route::get('/tabuada/{numero}', function ($numero) {
    $saida = '';

    for ($i = 1; $i <= 10; $i++) {
        $saida .= "$numero x $i = " . ($numero * $i) . '<br>';
    }

    return $saida;
})->whereNumber('numero');

Route::get('/idade/{ano}', function ($ano) {
    $anoAtual = date('Y');
    $idade = $anoAtual - $ano;

    return "Quem nasceu em $ano tem ou vai fazer $idade anos em $anoAtual.";
})->whereNumber('ano');

Route::get('/boas-vindas-turma/{turma?}', function ($turma = 'ADS') {
    return "Bem-vinda, turma de $turma!";
});


Route::get('/admin', function () {
    return response('Área restrita', 403);
});

Route::get('/em-breve', function () {
    return response('Página em construção', 503);
});

Route::redirect('/loja', '/feira');

Route::permanentRedirect('/produtos-antigos', '/produtos');


Route::get('/cardapio', [CardapioController::class, 'index'])->name('cardapio');

Route::get('/produtos/categoria/{categoria}', [ProdutoController::class, 'categoria'])
    ->whereAlpha('categoria')
    ->name('produtos.categoria');


Route::get('/produtos/{id}/json', [ProdutoController::class, 'showJson'])
    ->whereNumber('id')
    ->name('produtos.show-json');

Route::get('/inscricao', [InscricaoController::class, 'create'])->name('inscricao.create');
Route::post('/inscricao', [InscricaoController::class, 'store'])->name('inscricao.store');



Route::fallback(function () {
    return response('Página não encontrada', 404);
});
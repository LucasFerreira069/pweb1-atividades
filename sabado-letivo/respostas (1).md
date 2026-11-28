# Respostas: sábado letivo (28/11/2026)

Nome: Lucas Ferreira Da Silva Filho
Tema: 07 - academia

## R02: Classes do domínio

### Saída do tinker
```
> $p = new App\Domain\Academia\PlanoTrimestral(150.0);           

= App\Domain\Academia\PlanoTrimestral {#7445}

> $p->calcularMensalidade();                                     

= 135.0

>                                                                
> $p->calcularTotal();                                           

= 430.0

> $p->paraArray();                                               

= [
    "nome" => "Plano Trimestral",
    "tipo" => "trimestral",
    "valor_base" => 150.0,
    "mensalidade" => 135.0,
    "duracao_meses" => 3,
    "taxa_matricula" => 25.0,
    "total" => 430.0,
  ]

> $m = new App\Domain\Academia\PlanoMensal();                    

= App\Domain\Academia\PlanoMensal {#7467}

> $m->calcularMensalidade();                                     

= 120.0

> $a = new App\Domain\Academia\PlanoAnual();                     

= App\Domain\Academia\PlanoAnual {#7427}

> $a->calcularMensalidade();                                     

= 96.0

> new App\Domain\Academia\PlanoAnual(0);                         

   InvalidArgumentException  O valor base deve ser maior que zero
```

a) Saída colada acima.
b) Tabela de classes preenchida no README.md: sim
c) O Laravel usa o autoload PSR-4: o prefixo `App\` aponta para a pasta `app/`. Para achar `App\Domain\Academia\Plano`, ele procura `app/Domain/Academia/Plano.php`. A pasta tem que ser igual ao namespace e o arquivo igual ao nome da classe. Se divergir, o autoload não encontra a classe e dá "Class not found".


## R03: Rotas rápidas

### Saídas
```
(cole aqui o curl.exe -i de /status, /manutencao e /inicio)
```

a) Content-Type do /status: _(responda aqui)_ — Location do /inicio: _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_

## R04: Layout, menu e página inicial

a) _(responda aqui)_
b) _(responda aqui)_

## R05: A lista pelo controller

a) _(responda aqui)_
b) _(responda aqui)_

## R06: Detalhe, abort(404) e fallback

### Saídas
```
(cole aqui o curl.exe -i de /produtos/99 e /qualquer-coisa: primeira linha e Content-Type)
```

a) _(responda aqui)_
b) Saídas coladas acima.

## R07: JSON pelo controller

### Saídas
```
(cole aqui o curl.exe -i de /produtos/json)
```

a) Saída colada acima.
b) _(responda aqui)_

## R08: Formulário de cadastro

a) Testes:
1. Enviar vazio: _(o que apareceu)_
2. Preço `abc`: _(o que apareceu)_
3. Preço `0`: _(o que apareceu)_
4. Cadastro certo: _(o que apareceu)_

b) _(responda aqui)_

c)
```
(cole aqui a primeira linha do curl.exe -i -X POST)
```
_(por que 419?)_

d) _(responda aqui)_

e) _(responda aqui)_

## R10: Testes finais e explicações

### route:list
```
(cole aqui a saída de php artisan route:list --except-vendor)
```

### Caminho de três requisições
1. Closure: _(ex.: GET /simular/2 -> rota (web.php) -> closure -> objeto ProdutoPorPeso -> texto 200)_
2. Controller e view: _(responda aqui)_
3. JSON: _(responda aqui)_

### Perguntas de revisão
1. Qual a diferença entre uma requisição GET e uma POST? Dê um exemplo de cada no seu sistema.
   _(responda aqui)_
2. O que o `declare(strict_types=1);` muda? O que aconteceria ao passar `'12'` (texto) para um parâmetro `float` com ele ligado?
   _(responda aqui)_
3. Por que os atributos das suas classes são `private`? Como a view consegue mostrar o nome do item?
   _(responda aqui)_
4. Qual a diferença entre `{{ $x }}` e `{!! $x !!}` no Blade? Qual é mais seguro e por quê?
   _(responda aqui)_
5. No seu projeto, onde está o Model, a View e o Controller? (Lembre: ainda não usamos banco de dados.)
   _(responda aqui)_
6. O que acontece se uma rota nova for escrita abaixo do `Route::fallback`?
   _(responda aqui)_
7. O que significam os códigos 200, 302, 404, 419 e 503? Em que parte do seu sistema cada um aparece?
   _(responda aqui)_

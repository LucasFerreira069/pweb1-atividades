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

HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Sat, 28 Nov 2026 15:13:16 GMT
Content-Type: application/json
Set-Cookie: XSRF-TOKEN=eyJpdiI6ImZEVVRETVJ4VTBnOU14MHAxeXdTZ1E9PSIsInZhbHVlIjoiQ04zbGhBNkN3QnF6RGo1WHlveVVTeHU4UDdOMXo4ejJReEhiWWhTUDdWK3hGdHBGNEF3Q1RNbEFlQkdNWTIwWm5HaU0zaUY0cUg3ZGlxWkZaSC9NZXZLOXlFT0FJelNEODZRVGR1T3NiQngxbnZVSXNSNUxpbGNmNEZ3aXZCdWEiLCJtYWMiOiJiOTRkMDE4MGI0NmViMmI4MGE5ZTZjNWJjYjUxODMzZTgyZGNiOTYwNTcxODc0ZGQ0NTRlM2UxMDE4N2ZlYTBmIiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 17:13:16 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6Im1oSmgxNDkxWEc4WDFOeWFIUHdjTnc9PSIsInZhbHVlIjoiRGFFUzRBdmdTYTA4WVoyZGpNc3U1VnlJbUNFWFZOVlA2bXlBdTNsUDF3ZHo5QThWUUJBeStRYm5ObTlsRWNzY0JWSGtiV0FMdjlxbCtvNm9XWEdjRzVWV05ZbDFSSm8wcTNOUFRscEZDYTZyUmYxVVhtQUdDb2ZKTURtU3lwNlciLCJtYWMiOiI4MjZhOTdiMmM5NTE4M2U3MmQxMDQ3YjQ5NjJmZjg0Y2E3ZjcxYzhjZTdmYWE0NTM2NmNiODc2NjhhOTA4OWExIiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 17:13:16 GMT; Max-Age=7200; path=/; httponly; samesite=lax

{"sistema":"Academia For\u00e7a Total","tema":"Tema 07: Academia","autor":"Lucas Ferreira da Silva Filho","versao":"1.0"}



HTTP/1.1 503 Service Unavailable
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Sat, 28 Nov 2026 15:14:11 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6IjdnLy9GNXJZbDB1KzN3QTVIVkJwUVE9PSIsInZhbHVlIjoiakl4ZjVUSTRDZ0R4ZFlSR3M0N3RyNGF3eWkrNUVwcWV2dG1nNlFiYldpVTVHMlIyZU5TZXFFSk96V1d4VHJUbHVmQ0ZTZ1djRGFrS3ZVUWtFaVM5L2RoMUNYRDlpTWtGNWVxaVRTd3YyMFc2bFl4L0Q0SStSRlJIZW9La2lyMDEiLCJtYWMiOiJhYTViNmE0NGIwNmIyOWI0NzU4MDQxYWY2OTkwOWVjOWEyYzUyMzUxYjQ0ODBiNTNjMGIwODk0NWYwMDA4MjdlIiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 17:14:11 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImIyTG5USkMxNStQVTR5QmNuSEpCYnc9PSIsInZhbHVlIjoiZld1djJ2ZnExTS9nZU9CR3QycXhDTVY1d3R5blJ3M3hzSWp3Z2lPZzdNaE9scVRxNFdpMmVVaE1XTExKelk4KzFEbFhvY05yR2pFUFRmazNtbWtqOUphTVhrT3Z0WEQ1MnFlMnIvUEIyN0ZkdFJMRFpiSWRhNmhaSWhyQXY3UHUiLCJtYWMiOiI2OTExNzc0NTI1YmU0MDAzNTA5MTljMDEyZDVhYTZhNTg0ZTE0ZDIyYTUzMWVkZmEzYzU5MGQxZjA1YTA5YjI1IiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 17:14:11 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Sistema em manutenção


HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Sat, 28 Nov 2026 15:15:41 GMT
Location: /
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6IkFGTCtNRnQxRFVaSFl1a2lGdXZ3eUE9PSIsInZhbHVlIjoiTysvSlFMMmp5b2xlQmk2bDBML1RacG9lS0RLVkk1b2RzSVZiaUY1cnMwTlVVWERyd1VtQmVydGNMcTcxbkdxeUY3cVF3QXpzZmNHMGZjY1NHVUhtSDlQaDRHVloyU3BDSGZ0TzU2c21EaUxOSHNRenNCOGxRekgxZUZ0Tml5QXIiLCJtYWMiOiIyZjhkZmUyYTczZmRiMDI4OGYwYmRlMGZmZTUxYTg4MTM5ZWQwYTBiZDgwZDk1ZGFjMTUwYTZlM2MxMGY1ZjcyIiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 17:15:41 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IkZWOXNnZGg3K3FVWWp6NzVxZjFXTWc9PSIsInZhbHVlIjoid2R5TkVOTXdaRCtZTkNmSmV6VEFPMjNxcHJ5N2R6ZnZvY1dDUm1lc0VxQ3AvNStzSDB1Z2hqajlOcTNkRE43eEtmM29udEtIT0hob1RTbWplbEF4Z0liUnQydU9ybmpDWXdkbVNNaXJtVTMxS1gwQmVOZUdlVGFlMi83UmxhYXAiLCJtYWMiOiIzZGQxOTE2MGY2MGNjMDUyZGI3OTI3M2NlZTUyN2U5MWEzZDY5ZTVjYmY1YTM3ZTJmMDYxYjVmZjRkZDA4MGRiIiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 17:15:41 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='/'" />

        <title>Redirecting to /</title>
    </head>
    <body>
        Redirecting to <a href="/">/</a>.
    </body>
</html>
```

a) Content-Type do /status: application/json — Location do /inicio: /

b) O status é 404. A rota `/simular/{valor}` tem `->where('valor', '[0-9]+(\.[0-9]+)?')`, e `abc` não casa com essa expressão regular. Como nenhuma rota combinou com o endereço, o Laravel responde 404 sem executar a closure.

c) Na rota `/simular`, o Model é a classe de domínio `PlanoTrimestral` (regra de negócio e cálculo da mensalidade), o Controller é a closure em `routes/web.php` (recebe o valor, monta o objeto e devolve a resposta) e não há View, porque a resposta é texto puro.

## R04: Layout, menu e página inicial

a) O Blade juntou três arquivos: `inicio.blade.php` (a página, que estende o layout), `layouts/app.blade.php` (a estrutura HTML, com `@yield`) e `partials/menu.blade.php` (o menu, incluído pelo layout com `@include`).

b) O `route('inicio')` gera a URL a partir do nome da rota. Se o endereço mudar no `web.php`, os links continuam certos sem editar cada view. Com `href="/"` fixo, qualquer mudança de endereço quebraria os links.


## R05: A lista pelo controller

a) A view chama `$plano->calcularMensalidade()` sempre da mesma forma, mas cada objeto executa a versão da sua própria classe: o mensal não dá desconto, o trimestral dá 10% e o anual dá 20%. Isso é polimorfismo: o mesmo método, com comportamentos diferentes conforme a classe real do objeto, e a view não precisa saber qual é.

b) GET /planos -> rota (`web.php`) -> `PlanoController@index` -> `itens()` monta os objetos da classe de domínio (`PlanoMensal`, `PlanoTrimestral`, `PlanoAnual`) -> view `planos.index` -> HTML 200. A classe de domínio entra no controller, quando ele cria os objetos, e a view só chama os métodos deles.

## R06: Detalhe, abort(404) e fallback

### Saídas
```
(cole aqui o curl.exe -i de /produtos/99 e /qualquer-coisa: primeira linha e Content-Type)


HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
date: Sat, 28 Nov 2026 15:47:24 GMT
Content-Type: text/html; charset=utf-8


HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Sat, 28 Nov 2026 15:48:42 GMT
Content-Type: text/html; charset=utf-8
```

a) `/planos/99` casou com a rota `planos.show`, e quem respondeu foi o controller: o `show()` não achou o índice e chamou `abort(404)`, então a página é a 404 padrão do Laravel. `/qualquer-coisa` não casou com nenhuma rota, então quem respondeu foi o `Route::fallback`, que devolve a view `nao-encontrada` (com o layout do sistema) e status 404.

b) Saídas coladas acima.

## R07: JSON pelo controller

### Saídas
```
(cole aqui o curl.exe -i de /produtos/json)

HTTP/1.1 200 OK
Cache-Control: no-cache, private
Content-Type: application/json
[{"nome":"Plano Mensal","tipo":"mensal","valor_base":120,"mensalidade":120,"duracao_meses":1,"taxa_matricula":50,"total":170},{"nome":"Plano Trimestral","tipo":"trimestral","valor_base":150,"mensalidade":135,"duracao_meses":3,"taxa_matricula":25,"total":430},{"nome":"Plano Anual","tipo":"anual","valor_base":130,"mensalidade":104,"duracao_meses":12,"taxa_matricula":0,"total":1248}]

```

a) Saída colada acima.
b)Sem o `paraArray()` (com `response()->json($this->itens())`), o JSON saiu como `[{},{},{}]`: cada plano aparece como um objeto vazio. O `json_encode` só enxerga propriedades públicas, e os atributos `nome` e `valorBase` são `private`, então ele não tem acesso a nenhum. O `paraArray()` resolve porque é um método da própria classe, que pode ler os atributos privados e devolver um array comum, com os dados que a classe decidiu expor (inclusive os calculados, como `mensalidade` e `total`).


## R08: Formulário de cadastro

a) Testes:
1. Enviar vazio: The valor field is required.
2. Preço `abc`: The valor field must be a number.
3. Preço `0`: O valor base deve ser maior que zero.
4. Cadastro certo: Apareceu plano mensal cadastrado! e adicionou um novo plano nos planso da academia.

b) Quem recusou foi a minha classe, não o `validate`: o `validate` só exige que o valor seja numérico, e `0` é numérico. Quem lançou a `InvalidArgumentException` foi o construtor de `Plano`. O `catch` do controller pegou a exceção e chamou `back()->withErrors(['valor' => $e->getMessage()])->withInput()`, então a mensagem foi para a sessão (flash) e a view a mostrou com `@error('valor')`, mantendo o que foi digitado com `old()`.


c)
```
HTTP/1.1 419 unknown status
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
date: Sat, 28 Nov 2026 17:37:03 GMT
Content-Type: text/html; charset=utf-8
```
O status é 419 porque o POST veio sem o token CSRF. O `@csrf` do formulário coloca o token na requisição; o `curl.exe` não manda o token, e o Laravel recusa a requisição (419, "Page Expired") antes de chegar ao controller. Isso protege contra envios de formulário forjados por outros sites.


d)  A sessão guarda o array `$dados` e não o objeto `$plano` porque, no `config/session.php`, a `serialization` é `json` (Laravel [versão de `php artisan --version`]). O JSON só guarda propriedades públicas, e os atributos do `Plano` são `private`, então o objeto se perderia. Por isso o `criar()` remonta o objeto a partir do array a cada requisição.

e)  Caminho do teste (4): (1) GET /planos/novo, o navegador pede o formulário; o controller `create()` devolve a view `planos.create`. (2) Ao clicar em Cadastrar, POST /planos com `_token`, `tipo` e `valor`; o middleware confere o CSRF, `store()` valida, `criar()` monta o objeto, a classe aceita o valor, `session()->push` guarda os dados e responde com redirect 302 para /planos, com a mensagem de sucesso na sessão. (3) GET /planos, o navegador segue o redirect; `index()` remonta os objetos da sessão e a view mostra a lista com a mensagem. Foram 3 requisições.

## R10: Testes finais e explicações

### route:list
```
 GET|HEAD   / ..................................... inicio › routes/web.php:7
  ANY        inicio .................. Illuminate\Routing › RedirectController
  GET|HEAD   manutencao .................................... routes/web.php:40
  GET|HEAD   planos ..................... planos.index › PlanoController@index
  POST       planos ..................... planos.store › PlanoController@store
  GET|HEAD   planos/json .................. planos.json › PlanoController@json
  GET|HEAD   planos/novo .............. planos.create › PlanoController@create
  GET|HEAD   planos/{indice} .............. planos.show › PlanoController@show
  GET|HEAD   simular/{valor} ............................... routes/web.php:27
  GET|HEAD   sobre ......................................... routes/web.php:14
  GET|HEAD   status ........................................ routes/web.php:18
  GET|HEAD   {fallbackPlaceholder} ......................... routes/web.php:57

                                                           Showing [12] routes
```

### Caminho de três requisições
1. Closure: GET /simular/150 -> rota (web.php, com `where` numérico) -> closure -> objeto PlanoTrimestral (App\Domain\Academia) -> texto "Plano Trimestral com valor base de R$ 150,00: mensalidade de R$ 135,00." com status 200
2. Controller e view: GET /planos -> rota (web.php) -> PlanoController@index -> itens() cria objetos de App\Domain\Academia (os fixos mais os cadastrados na sessão) -> view planos.index (que estende layouts.app e inclui partials.menu) -> HTML 200
3. JSON: GET /planos/json -> rota (web.php) -> PlanoController@json -> array_map com paraArray() em cada objeto de App\Domain\Academia -> response()->json -> JSON com status 200

### Perguntas de revisão
1. Qual a diferença entre uma requisição GET e uma POST? Dê um exemplo de cada no seu sistema.
   O GET pede um recurso e não altera nada no servidor; os parâmetros vão na URL. O POST envia dados no corpo da requisição para criar ou alterar algo, e no Laravel exige o token CSRF. Exemplo de GET: `GET /planos` lista os planos. Exemplo de POST: `POST /planos` cadastra um novo plano.
   
2. O que o `declare(strict_types=1);` muda? O que aconteceria ao passar `'12'` (texto) para um parâmetro `float` com ele ligado?
   Ele desliga a conversão automática de tipos nas chamadas feitas naquele arquivo. Sem ele, o PHP converteria `'12'` para `12.0` sem avisar. Com ele ligado, `new PlanoMensal('12')` lança `TypeError` (o argumento deve ser `float`, e foi passado `string`).

3. Por que os atributos das suas classes são `private`? Como a view consegue mostrar o nome do item?
   Por encapsulamento: só a própria classe altera os dados, então o construtor garante a regra (valor base maior que zero) e o objeto nunca fica em estado inválido. A view mostra o nome chamando o getter público `$plano->getNome()`.

4. Qual a diferença entre `{{ $x }}` e `{!! $x !!}` no Blade? Qual é mais seguro e por quê?
   `{{ $x }}` escapa o HTML antes de imprimir (converte `<` em `&lt;`, por exemplo). `{!! $x !!}` imprime o conteúdo cru, sem escapar. O `{{ }}` é mais seguro, porque impede XSS: se alguém digitar `<script>` num campo, ele aparece como texto em vez de executar.

5. No seu projeto, onde está o Model, a View e o Controller? (Lembre: ainda não usamos banco de dados.)
   Model: as classes de domínio em `app/Domain/Academia` (`Plano`, `PlanoMensal`, `PlanoTrimestral`, `PlanoAnual`). View: os arquivos em `resources/views` (`inicio`, `nao-encontrada`, `layouts/app`, `partials/menu`, `planos/*`). Controller: `app/Http/Controllers/PlanoController.php` (e as closures de `routes/web.php` nas rotas rápidas).

6. O que acontece se uma rota nova for escrita abaixo do `Route::fallback`?
   No Laravel (confirmei no código do framework), o fallback só é usado quando nenhuma outra rota casa com o endereço. Por isso uma rota escrita abaixo dele ainda funciona. Mesmo assim, a convenção é deixar o fallback por último, para que fique claro que ele é a última tentativa.

7. O que significam os códigos 200, 302, 404, 419 e 503? Em que parte do seu sistema cada um aparece?
   200 (OK): a requisição deu certo, como em `/planos` e `/status`. 302 (Found): redirecionamento, como em `/inicio` para `/` e no `store()` depois de cadastrar. 404 (Not Found): recurso inexistente, como em `/planos/99` (`abort(404)`) e `/qualquer-coisa` (fallback). 419 (Page Expired): token CSRF ausente ou inválido, como no POST sem `@csrf` feito com o `curl.exe`. 503 (Service Unavailable): serviço indisponível, como em `/manutencao`.

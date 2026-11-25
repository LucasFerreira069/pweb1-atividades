# Aula 06: Laravel na prática

Nome: Lucas Ferreira Da Silva Filho

Projeto: `aula06-pratica` (Feira Digital)

## A01: Meu cartão de visita

### Saídas
<!-- curl.exe -i de /meu-nome e de /cartao -->
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 25 Nov 2026 22:13:21 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6Ild2WHdSOUxCNXBKclJBeXBUaUNXTXc9PSIsInZhbHVlIjoiRloyYUtnSzNqQkppTjFJRTEzMEtPVUN6NTBWZjJISy9keXNiR0hnQ2RWOTZJZG5hZEh4bUphd3pjUjlYZXp5aStWSEFQeE9VdEw0N0VhMHhydFNPUWdQYWJCNFJCaGxaR1haTzBiMW5ZdGd0YjJkUms4UHRxcExvOXByOXR5NXUiLCJtYWMiOiI5MTkxYTcyZTU0MjNlNTg4YTdmOTNmZTBlZDkyMzM0MjE1MjMxYjA5Y2I4OWI5Mzg1NmRjY2IxYzBkOTRmNTI5IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:13:21 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6Im5mdFlheDhyRkliMEZBOXlydktVdVE9PSIsInZhbHVlIjoiRlk1c2lzM0V6Z0tKUElTcEhUZVdSUGhTYzYxM3BPWk45SUdrRGxockxtQXdJWTNvdjNwc1R6WUF5WjZmVGYxK0tZNENzY1cwWklHMW1lNU9NZCtydGFhMzVndGRpdU8wMnFuU25tbWVpSHRlbXpSbWxFTjJBSjZLU2RHVXBaTCsiLCJtYWMiOiI1YjExMzI2NGZlM2M2ZjM1MzRiMzY1MWY3MmEwNjY0NmVjNjk2MDFjMGExYjY4MGRiYzM0YjhhM2IzZGI4N2UzIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:13:21 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Meu nome é Lucas Ferreira da Silva Filho e estudo ADS no IFCE.




cartao:

HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 25 Nov 2026 22:13:47 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IlVsTFR1clhEOFFGUVg2VE0zUW81U2c9PSIsInZhbHVlIjoidW9MSTNKSTV0bDUvd3hSZzMvWjVib3cwaFpBOXJwL3JnckJTcFZBSVdGdXpOWDlnYU5KQVc0KzdCaThqZnM4M3VaeGQ5QVpmQzNqNXhNeDFwNlhVMytqcDBkaVBCdFRVOVJGNmdYRTVUaDJnUFZ3SkdqL1VFTWFlTndaY0NQUjQiLCJtYWMiOiJlYzZjMDAyY2Q2ZWFkMjUwNjZiZDIyOWY2N2FkNGEyOWI1OWM2NmY0MTViZWE1NDUxZGVlNjVjYzRhOGVlNDg2IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:13:47 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6InZTZVFzdTR5N1l4d20vaHU5UWlYVFE9PSIsInZhbHVlIjoiNCtyUk5EbUN4dkQ0MUtRSHkvVjV2Zm9nMzhKc2tsK2FBNWIrTjZzQ0tpaVBCMFpyeFBwN2J0bkVBN0szY0R2Zm4yQWxlWnp4dWFiaDRLT2YvOVIxNzVRanV5S2Zaelk1UWZQYjFmWjkyL2JXdU9ZeEdhVDAybGNtakUraVBHQXciLCJtYWMiOiIwMDUwZjQzODcxZTI5ZjQyODk2NzU3ZTA2YzZiMDQxY2YzODU0MDdiNDE1NDMyYmY2ZTNmY2FhNzYyZWMzNjY0IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:13:47 GMT; Max-Age=7200; path=/; httponly; samesite=lax


        <h2>Lucas Ferreira da Silva Filho</h2>
        <p>4º semestre de ADS no IFCE</p>
        <ul>
            <li>Jogos</li>
            <li>Esportes</li>
            <li>Tecnologia</li>
        </ul>
```

### Caminho da requisição
_GET /cartao -> rota (web.php) -> closure -> HTML 200_

### Respostas
a) As duas rotas devolveram `Content-Type: text/html; charset=utf-8`. É o mesmo porque o cabeçalho não depende do conteúdo: quando a closure devolve uma string, o Laravel monta uma resposta HTTP com o tipo padrão `text/html`. As tags `<h2>`, `<p>` e `<ul>` são só parte do corpo, e quem as interpreta é o navegador. Em `/meu-nome` o texto é puro, mas o tipo continua sendo HTML.

b) `/meu-nome/` (com barra no fim) funcionou igual a `/meu-nome`: status 200 e o mesmo texto, porque o Laravel ignora a barra final ao comparar o endereço com a rota. `/Meu-Nome` deu 404 com "Página não encontrada", que é a resposta do `Route::fallback`. Então sim: o endereço da rota diferencia maiúsculas de minúsculas, e como só existe `/meu-nome` em minúsculas, `/Meu-Nome` não casa com nenhuma rota.

c) GET /cartao -> rota (web.php) -> closure -> HTML 200. Ficaram de fora o controller e a view: a própria closure no `web.php` monta o HTML e devolve a string direto como resposta.


## A02: Meu perfil em JSON

### Saídas
<!-- curl.exe -i de /perfil-json e de /perfil-criado -->
```
(cole aqui a saída do terminal)
```

### Caminho da requisição
_(ex.: GET /cardapio -> rota (web.php) -> CardapioController@index -> view cardapio -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_


## A03: Tabuada e idade

### Saídas
<!-- curl.exe -i de /tabuada/7, /tabuada/sete, /idade/2005 e /boas-vindas-turma -->
```
(cole aqui a saída do terminal)
```

### Caminho da requisição
_(ex.: GET /cardapio -> rota (web.php) -> CardapioController@index -> view cardapio -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_


## A04: Status e redirecionamentos

### Saídas
<!-- curl.exe -i de /admin, /em-breve, /loja e /produtos-antigos -->
```
(cole aqui a saída do terminal)
```

### Caminho da requisição
_(ex.: GET /cardapio -> rota (web.php) -> CardapioController@index -> view cardapio -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_
d) _(responda aqui)_


## A05: O cardápio da feira

### Saídas
<!-- curl.exe -i de /cardapio e a linha do Ctrl+U com a Panelada -->
```
(cole aqui a saída do terminal)
```

### Caminho da requisição
_(ex.: GET /cardapio -> rota (web.php) -> CardapioController@index -> view cardapio -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_


## A06: Menu completo e rotas com nome

### Saídas
<!-- php artisan route:list --except-vendor e a mensagem de erro do item 4 -->
```
(cole aqui a saída do terminal)
```

### Caminho da requisição
_(ex.: GET /cardapio -> rota (web.php) -> CardapioController@index -> view cardapio -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_


## A07: Do closure ao controller

### Saídas
<!-- trecho da rota antes e depois, curl.exe -i de antes e de depois, mensagem de erro sem o use -->
```
(cole aqui a saída do terminal)
```

### Caminho da requisição
_(ex.: GET /cardapio -> rota (web.php) -> CardapioController@index -> view cardapio -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_
d) _(responda aqui)_


## A08: Estoque e categorias

### Saídas
<!-- curl.exe -i de /produtos/categoria/doces, /produtos/categoria/frutas e /produtos/categoria/123 -->
```
(cole aqui a saída do terminal)
```

### Caminho da requisição
_(ex.: GET /cardapio -> rota (web.php) -> CardapioController@index -> view cardapio -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_


## A09: Um produto em JSON

### Saídas
<!-- curl.exe -i de um produto que existe, de um que não existe e de /produtos/abc/json -->
```
(cole aqui a saída do terminal)
```

### Caminho da requisição
_(ex.: GET /cardapio -> rota (web.php) -> CardapioController@index -> view cardapio -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_


## A10: Inscrição de produtores

### Saídas
<!-- mensagens de erro dos testes (a) e (b), mensagem de sucesso do teste (c), curl.exe -i do teste (d) -->
```
(cole aqui a saída do terminal)
```

### Caminho da requisição
_(ex.: GET /cardapio -> rota (web.php) -> CardapioController@index -> view cardapio -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_
d) _(responda aqui)_


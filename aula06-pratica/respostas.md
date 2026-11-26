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
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Wed, 25 Nov 2026 22:37:05 GMT
Content-Type: application/json
Set-Cookie: XSRF-TOKEN=eyJpdiI6Ilk3Q29WM09UVUJhdndENkVaWE9rQnc9PSIsInZhbHVlIjoieWJFVzdNdDNVOHNKYXhMblBnckVDSGhPNkgxT0tNVVRtVjArY01JNSt3OWR2a1Y4c1FVbTFRcE9TcDFpOGNsODlnUEhpM0FXZVQxYjd3SHVKNzBXRHVwRXdRaWhMRk5VeEtMWndlRkJMVGo5VnF0b3RPRDMyNk9sVXBjWXQ5bzUiLCJtYWMiOiJhNzgxZWQ4ZDc2NWI5N2VkYjk2OWVhZmMwM2ZiNjk2N2IwMWY0MjM3OWY1MDcxZmE2Y2E4NWRkMDM2OTk4NTNjIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:37:05 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IlVtcjk1SldRN01lVVdnVlFnOFNoRXc9PSIsInZhbHVlIjoiNDdFSHRoTEY0dVdlaGVMWXArOWdpVTkvNDJnTGw3d1FySzJZV1VCcjdKQWpjZHpvVWZhanNsUTVSUmhkTEorOEJhOExVQ2xsQzh6WlBtZUc0cEloV0wzVGsrVytVK2lUYmQwZ3dabmZXZzREMlhrdDE1dkR4MkRVM2liM25IcEEiLCJtYWMiOiJlMWQzNDI1ZWEzYWE0ZDViODU5MjE0ZmEzY2QzMzEyOWJjNDRjZGM0OTIzMTE4ODBkMzNhNGVhMzUzNWVhZjVhIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:37:05 GMT; Max-Age=7200; path=/; httponly; samesite=lax

{"nome":"Lucas Ferreira da Silva Filho","semestre":4,"media":8.5,"bolsista":false,"disciplinas":["Programa\u00e7\u00e3o Web I","Ci\u00eancia de Dados","An\u00e1lise e Projeto de Sistemas","Educa\u00e7\u00e3o F\u00edsica","Gest\u00e3o de projetos","Programa\u00e7\u00e3o para Dispositivos m\u00f3veis"],"endereco":{"cidade":"Boa Viagem","uf":"CE"}}



perfil-criado:

HTTP/1.1 201 Created
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Wed, 25 Nov 2026 22:38:06 GMT
Content-Type: application/json
Set-Cookie: XSRF-TOKEN=eyJpdiI6IkZIaG5zdzlmMHlWcm5IRWE1dmd0MkE9PSIsInZhbHVlIjoiVVk5dXJxTnJwZjh6MmxOV0g1MnBRcndYY0NGZmtBSTNzaldscUlDamdhSTJzRjhUOCt2Yjk3VXl6TDFFMVgwQlhCQnJDYWhveFNxVEJJTW50aVBjT29ZcXRsZ0Iwb0lqZGluc0o2dHBtcEoyclJHZU5aeGJ1cXhFRVY1N1hpUnEiLCJtYWMiOiI3MDM4OTgyODc2ZjAwNWE0YTY5YmM5MTI5ZjQzNDBkYThlOGVlMjVhZjg4YzRiZjgxODQzNWE4ZGQwNjE0NGUwIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:38:06 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IjFOUGRNODdXT1NTOEdkODlRdzQ2SUE9PSIsInZhbHVlIjoiOWpyWU9uZlNEczdweDlzMERsTFhtWURabjZJcVJzd3hmdEREMUh5ZHJQYm1naTUzTDJ4S3ZTYlN2T2ErbzE4ZktXTFRPUTZWK3FJbWpaRXNES1QyMWtHb0x0SFoweU55RC9Rb2Z3SUR6NE5jaFUydS94QVF6cU5uVFpWKzNYVTUiLCJtYWMiOiI1ODRmM2M2ZDkzNzMwMTA1OGFhMTEzZDkyY2Y2MTU5ZDMzMGFlOWNhOTMwZmQ1OWIwMGI2NjUwZDkyOTQ4NzJlIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:38:06 GMT; Max-Age=7200; path=/; httponly; samesite=lax

{"nome":"Lucas Ferreira da Silva Filho","semestre":4,"media":7,"bolsista":false,"disciplinas":["Programa\u00e7\u00e3o Web I","Ci\u00eancia de Dados","An\u00e1lise e Projeto de Sistemas","Educa\u00e7\u00e3o F\u00edsica","Gest\u00e3o de projetos","Programa\u00e7\u00e3o para Dispositivos m\u00f3veis"],"endereco":{"cidade":"Boa Viagem","uf":"CE"}}
```

### Caminho da requisição
_GET /perfil-json -> rota (web.php) -> closure devolve array -> Laravel converte em JSON -> JSON 200_
_GET /perfil-criado -> rota (web.php) -> closure com response()->json(..., 201) -> JSON 201_


### Respostas
a) A diferença está na primeira linha: `/perfil-json` respondeu `HTTP/1.1 200 OK` e `/perfil-criado` respondeu `HTTP/1.1 201 Created`. O corpo é o mesmo JSON. Quando a closure devolve só o array, o Laravel converte para JSON com o status padrão 200. Com `response()->json([...], 201)` eu escolho o status, e 201 significa que algo foi criado.

b) O `false` do PHP virou o literal `false` do JSON, sem aspas, porque continua sendo booleano e não texto. O array de disciplinas virou lista `[ ]`, porque tem índices numéricos em sequência (0, 1, 2...). O array de endereço virou objeto `{ }`, porque é associativo, com chaves de texto (`cidade` e `uf`), e no JSON um conjunto de pares chave/valor é um objeto.

c) Com a nota 8.0, o JSON mostrou `"media":8`, sem o `.0`. O JSON só tem o tipo número, sem separar inteiro de decimal, e o PHP por padrão tira o zero final ao converter. O 8.5 continua `8.5` porque a parte decimal é diferente de zero.


## A03: Tabuada e idade

### Saídas
<!-- curl.exe -i de /tabuada/7, /tabuada/sete, /idade/2005 e /boas-vindas-turma -->
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 25 Nov 2026 22:51:01 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IjU0N3RXWjBra05CSUs0OTRmY0hUamc9PSIsInZhbHVlIjoiR0x4Mld6NE01b2M0QjZmM05EWDh1Q3Ztdlp3WDVxVDJsTWlONEdGd2NnZU83eVhJR01RVUJDZUhMb2FZRFczRTZVMXJuTXlpSk91LzRyaThzRnJDKzZFeG5IRmxTblhYTGF4V1JsSWV3K21FSmdQUWNhaEZ2aTZ2VmkvanlzUjgiLCJtYWMiOiJiZDI1NzBiYmU2YjI0YmNhNGYzYWY2OGU3ZDI2MTczYWJlOWRiYjg3OGUyYWExMjBkMWIyNTM0NTBhMTUxNzlhIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:51:01 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IlBwdjZCUktLbFhwUjZNSU1JaG1XRHc9PSIsInZhbHVlIjoiUlp3Rm81YkJvaGZNTmg5RHUrQk81SnA3ODU0YVk0MXpGWmo0cU5FQk1aSEtjN2hxc0UrYmR5VjFaenM3c1dNaUl2K1gyK1h6WUlXeXk0RGVrckVDdmZoM0RhUXlSOXJ3UmhvR3dtTjFlb2VJN21meXFKcWh6RER5QjN4YmJRcDMiLCJtYWMiOiIyZTI1YTYwNmVjNzRlZDMxZjBhODBkMmJhMjFmNjE3NGE0MDY1ODkwNzYyYWJiZjFhYmJhOGI5ZjIzZjRlMzdkIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:51:01 GMT; Max-Age=7200; path=/; httponly; samesite=lax

7 x 1 = 7<br>7 x 2 = 14<br>7 x 3 = 21<br>7 x 4 = 28<br>7 x 5 = 35<br>7 x 6 = 42<br>7 x 7 = 49<br>7 x 8 = 56<br>7 x 9 = 63<br>7 x 10 = 70<br>


HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Wed, 25 Nov 2026 22:52:02 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6Im5hZ1JYZXRsakJPeXJjRW5QRDdxZHc9PSIsInZhbHVlIjoiRGpvSCtKMnBxRzlybzBIQnRFMWN2empTM2hNSjBrM1dqUXVXZWdmTG10Z0FhNUxqYXVoRnhMemp5KzQ2MjJMZkovRkJmek9nT0xScTlwMFFMaDdSdnJkRkZVSWNOdzJEc0JkN1Q3Y0h0c0dIam9KcG95dlAzZWluamxMQ244VlQiLCJtYWMiOiJmZDUwYmY4OWZjMWQwMzk5N2M4ZDIxN2Q5ZjI3OTNlOTdiNmU5NmRjMDg4OTkxNDgxZTdlMDIzNTdjNzZjYTgxIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:52:02 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImdZR0dnSUIrSThwcUlEUGZta1l1YXc9PSIsInZhbHVlIjoiOFp1a2ROaHU5VjArVUY4VG9vQVg5N3F6U0hrVnJzcENBaVdaUXNNcm9tby94WFV0M1VZa0FvK3RSTk01UXo3ZjZ4Y21kbW5HSDlYclpNRWwxVDFIeWV0TUJrZ2pBQ0xXMk9YekFrd3VJUkJGVUd1QVE5KzdKTWJEUmNsb0RYeVgiLCJtYWMiOiIwNTI0NGVjMTg0ZGNmYWQ5NzY0MTIzZjA1YzhkZDQ2OGIzYjZhZDU5MGQwYzViOWMzYjg5YmEyNTI1YTE1N2QzIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:52:02 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Página não encontrada



HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 25 Nov 2026 22:52:48 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6Ilg3NlJUWFVGOE8rbHN3N1JqMHJqaHc9PSIsInZhbHVlIjoiTExET0V0YTI5ZUNEN2kyVTBtTTJobDhLNzM5MEZ4TnlxajVDRHVyOXdacUZrbTk0aGlVWWtTWmtsRHd6d0tDWDlmVFA2eEJrWUt2TTBLT2JBWmY0KzBsNTl1RU55UCsvTHQzMGNDWjJJMnhqWGp6WlVCYzdZeU5wdk5kemlDMjkiLCJtYWMiOiJlYjg5NWY5ZWEzM2Q3YzQ2NWI4MGU2YmY5ZWU4NjAxMjg3YTVlZWMwMzQ1YTFkMjY2Y2MxN2ExYzY4ZDhiZmFhIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:52:48 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IlEwNjVtWkhiZVh6UXBHenUxMk51V3c9PSIsInZhbHVlIjoiQ3FZRXIrS3NEcWlQbjhRcFF6Uzl4TlVNZjNnQ21ONFAwM1BpOGIyUkgwdXM1azVvSUdNRWpIRVFqU1kzbVAvT0QwSUlPNy8zYnJjSDhYSFRiT0xPQnZqSS9XK25MN2JRK2FQTTYyb201OTcwd1ptVmp5clJkWmswczZtemVWaVkiLCJtYWMiOiJlYTIzN2Y5ZjFhZjI5NjRkY2YzNTRmNmMzNWU3ODU5Y2MwNDJhMTE0NGE2MGU2NjBhZGU5ZGZiOGRmNGNjMDY1IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:52:48 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Quem nasceu em 2005 tem ou vai fazer 21 anos em 2026.



HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 25 Nov 2026 22:53:30 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6ImJKcVpUa2J2UzR4RUpMN0FqY3JJQWc9PSIsInZhbHVlIjoiM2lOVWN2cFAxYzJqVllKaTZDOHlkTzh4SEZvWEg2ZTIvSk9WU0FXTmJkdy85a3pCNy9VQU1VUjhoa1o1U0dZZ0dpVGt4VFZaNWdYZ3pGV1gxN041eEJXUXpseU84R3JKNlA1Zkh0RXdocVM3cVliamFyK3hlMkpHM1BQYW5iZDciLCJtYWMiOiI4YjZhZWRlMGI5ZGZlZDZmNWJlMWI2ZThmNmI2MTMxMTAxMGQ3YWU3NzQzMTQzZjE2MzBiZTFkMjFjZGQ0NTBlIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:53:30 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IlQwMmZ1WE9pcFRDTHViQVQrT1FUcFE9PSIsInZhbHVlIjoiek1za3lOMEVJNG9EbjZyT04xa1ZpK3FqU1MyU1ZFWGpNamU2UUd0T2lBUGpVZDZSVVQvREF2Ylh6NHZubzR0U0xmWDRyNHl2MUxZSGN6ZzF1U0hqN252SlptY3VhbU4wSEwyMjRpL2NhQVBGWEtTVnlIZytMbUo4dHdneDlTdFUiLCJtYWMiOiJlYzYwOThmNTg1ZTkzNTY0ZDY5NzFmNGMxNzgzNGZhYmMxMDUwOTAwODdkZmM0M2EzZjYwYTgzOGUxMDQwMjUyIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 00:53:30 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Bem-vinda, turma de ADS!
```

### Caminho da requisição
_GET /tabuada/7 -> rota (web.php) com whereNumber -> closure -> HTML 200_
_GET /tabuada/sete -> rota (web.php) não casa (whereNumber barra) -> Route::fallback -> texto 404_


### Respostas
a) Apareceu a página "Página não encontrada", com status 404. Quem respondeu foi o `Route::fallback`, e não a rota da tabuada. A rota `/tabuada/{numero}` tem a restrição `whereNumber('numero')`, e "sete" não é número, então o Laravel considerou que essa rota não combina com o endereço. Como nenhuma outra rota combinou, caiu no fallback, que é a última do `web.php`.

b) Sem o `whereNumber`, a rota passou a aceitar "sete" e a closure foi executada. Na primeira multiplicação (`"sete" * 1`) o PHP lançou um erro (`TypeError: Unsupported operand types: string * int`) e o Laravel mostrou a página de erro com status 500. Com a restrição, o valor inválido é barrado já na rota, e o usuário recebe um 404 simples, sem executar código que ia quebrar. Isso é melhor porque evita erro 500, protege a closure de entradas inválidas e não mostra detalhes internos da aplicação.

c) O `?` em `{turma?}` torna o parâmetro opcional na URL: `/boas-vindas-turma` passa a ser aceito mesmo sem a turma. O valor padrão `= 'ADS'` na closure é o que usa quando a URL não traz nada. Sem o valor padrão, a rota continuou aceitando o endereço, mas a closure foi chamada sem argumento e deu erro (`ArgumentCountError: Too few arguments to function ...`, status 500). Ou seja, o `?` libera a URL, e o valor padrão garante que a função tenha o que usar.


## A04: Status e redirecionamentos

### Saídas
<!-- curl.exe -i de /admin, /em-breve, /loja e /produtos-antigos -->
```
HTTP/1.1 403 Forbidden
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Wed, 25 Nov 2026 23:05:17 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6IkhvTURHSkM1eDNqajlseUJ5L1pPYnc9PSIsInZhbHVlIjoiMjY4UEZIejRhalI4SVBkRythMU1ldDgxaGdrZmRjV1pDN3VreWVubTRpQUV0T0RSbkxJb21VMDYxdytNRVVocVpYdEdpQWV0Mk5ZYXdBRFVybWhuc2hUYUNrSzBoODNqSnFHS2VtczlFYzRjRzhqZmtSd0FpK1VsbUFTZFQxOGkiLCJtYWMiOiIzOTMyNzBmOGM5YTc5YjBlZWVkZThlYmRjNGRhNjk1NTYxNWE4MTc5ZGRiMGUyZWZlMzk4YTJhMmI1YjRhNjE1IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 01:05:17 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImtBTGZXMW15ZXM4bGZ4M3VsanhDVVE9PSIsInZhbHVlIjoiZlFCaFc1eW1lNzJnZUduT1hCR09XMjg2a2x2em1sdkxCbkNjUlF0Nklwdm1YSm5EQzRCMXczOEhjRXh6d3Q4WVVYbVRSaitPS1dNdWl5SkhMQXJNcHhrSDIyNzBybFVPVHpPcUxJa1RKSmx4RFV1aDNYZkl5MG1kVmQ0TWIzVkEiLCJtYWMiOiI5N2YwM2E5Y2JmOTEwZWRjOGU0MDYyZmMzMTY4NDUzMjBlOWI3ZTU5MjBmMjQ4ZDJmZDA4OGRlN2U4MmIwZTRlIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 01:05:17 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Área restrita



HTTP/1.1 503 Service Unavailable
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Wed, 25 Nov 2026 23:05:27 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6IktSZXRwLzlpTzhNbGRkbEd1eVowdUE9PSIsInZhbHVlIjoib0NVQURDd00yZ2V6blhiUWlrbWhXYWw5TlVManFIeUYxZUdWQ3RCOE8vcmJsSkhnV0pOUHhMTjhMQUM2a3dYVTZZNmdaRmdETE5CM3B5R1hjdVZaVlBoSjFJTlFKbHZVRG80TkI5RUZoNVRwc2VZSU9rRDZTSWdHTHhlanpwbloiLCJtYWMiOiI4YTljYTU4MjlmZDJhMzAyOWMwMGMxZGIwNWIxOWNkNDE1Nzk3ZDFkZWFhNWM5ODZmZWRmNzRkNGM1MWEzZGY3IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 01:05:27 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6Ikd4LzRMbFVrS1c0bkJEUW1Vd3dhcEE9PSIsInZhbHVlIjoidG4xMkIvTm9Cb1U1cmc3RkFFbnhkTkJQc2ZoQ2x2emF5VEs4Kzh5RjQ4c0RheHFGZm5DTlQwV2NNTTRwUVRxNjREekgvdEcxUm10Q21WdFVrd0IwbTFxWHA2NGQxYkFHOHhEQnFVRGhYYnpXVk94TC9Hc0d5TS9wWXJQMzJZZ1IiLCJtYWMiOiIwYzI0YmUwMjRjZTMxYzIxOTI2NDU5MTE2OWRlYjcwNTFmYTQ2NDI1ZTYxMWVjYWI5NDcyNGY4NDhlYjEzZjY4IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 01:05:27 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Página em construção



HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Wed, 25 Nov 2026 23:05:34 GMT
Location: /feira                                   <-- destino do redirecionamento 302
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6ImJHc092ZzdsTDU3cFo4SkU5NDNsTHc9PSIsInZhbHVlIjoiZGl5L1VvdmxMODZIY2RQMFRpRTliTmV6MWtId0UzdHMxdW9XUVNpemNjOXRxaDFLUVpmUVNTNm5tcUc4bkcrOEZNS0N3cEc3SHo4N2tpa1RQOUUvSmFOWDcyVmVTRGRMQ1hPWFhaVHdwWFl2SGxZeFd5cmpHR2Q5Q293WW9NVzgiLCJtYWMiOiI2YTI0NTZjMmM3NzRlZjQ2ZGJjNmYwODViMDdkY2I3NzlhMGIxMmJkNzljYTQ1MTBlNjFkMzY0OGZlNGNmNWU2IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 01:05:34 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6Ii9ndW5rbHNETjZGeWl0bk8zaHV3Nmc9PSIsInZhbHVlIjoicFhMdEpGRmQ1Y1R0eEpOd0tVcnc4T2dFbFdsV3NobWFhUm5xaWEraHN0TmJaUWZJbkgyQmJWYkoyNzRjQlJ2d1dFZjhZZE41TlFYUCs1bXFTVnlaclo2SnM3endqYi9WRXg3Y0xYdUF1Y01BRjVIbzdZWFhhZ0h5S1BaZTFxRW8iLCJtYWMiOiJkOTA3YjA2MTEyOWEzYmQyMTZhYWMzN2RiNmI2MDc1N2I3Nzc1MTA1ODE2ZmQxZjE4OGQ3ZDQ2ODIxMzlhYTEzIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 01:05:34 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='/feira'" />

        <title>Redirecting to /feira</title>
    </head>
    <body>
        Redirecting to <a href="/feira">/feira</a>.
    </body>
</html>


HTTP/1.1 301 Moved Permanently
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Date: Wed, 25 Nov 2026 23:05:46 GMT
Location: /produtos                             <-- destino do redirecionamento 301
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6Ik8vaW55UkR3akZsK0FyZXRCUVNXN2c9PSIsInZhbHVlIjoidzhIQTBkUnhZWXZnNmlMd0FCU1RsNGR4dWNPbEwvY1l3Yi9yZUdxUGV1bkdXOFVndjFrY1NNNlQxcHZwWm9oWU04cHo5cmZpbjl6dXN3eEtVV3JiVnh5cEc3VUgvc3BYYThJYUZzeWlrYUw4UVUvK25HUE5qdVBWMFk1TGxRQnoiLCJtYWMiOiJjZDRiYjdmMTJmZGVmYzg2OGNiNTU3OTJkMGRmZWY5OWY1Yzg1Y2I0Mjk5N2IzNzkwNTcwMjUwMzVjMDVjNzZlIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 01:05:46 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6Im5zS2lwcmw3bXB5UmdTMmIzS25hZkE9PSIsInZhbHVlIjoiVGVjTWIvMkJBQlB1d3BpL2pDWVJBc0FhZTR2N09BT1kxOXNHSllRUWhHTzRMMk0zQi9xbXJ4c1BMYi93MnYySGFSdE1TaTlPdm5CUEkxOG5wcWpHV01pQjRZRHRqT2VXbnN6U1kzME82SEFrczA2S0k2VW5kZ0MxMXV6TG96YXQiLCJtYWMiOiIzZjQ4MDNlMGFmNDU2OWFlNDNjMTQ5ZmRlNmQ2MTExNDRiNzczN2E2YzhmMzU4MTQzNjAzMTZlNDdmOGI0MDFjIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 01:05:46 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='/produtos'" />

        <title>Redirecting to /produtos</title>
    </head>
    <body>
        Redirecting to <a href="/produtos">/produtos</a>.
    </body>
</html>
```

### Caminho da requisição
_GET /admin -> rota (web.php) -> closure -> texto "Área restrita" com status 403_
_GET /loja -> rota (web.php) com Route::redirect -> resposta 302 com `Location: /feira` -> o navegador faz GET /feira -> Route::fallback -> 404_


### Respostas
a) Saídas dos quatro `curl.exe -i` acima. `/admin` respondeu `403 Forbidden` com o texto "Área restrita". `/em-breve` respondeu `503 Service Unavailable` com "Página em construção". `/loja` respondeu `302 Found` com a linha `Location: /feira`. `/produtos-antigos` respondeu `301 Moved Permanently` com a linha `Location: /produtos`. Nos dois redirecionamentos, a linha `Location` indica para onde o navegador deve ir em seguida.

b) Eu abriria o F12 no navegador, na aba Network, e recarregaria `/admin`: a requisição aparece com o status 403 em vermelho e um ícone de erro. Também dá para mostrar com `curl.exe -i http://127.0.0.1:8000/admin`, cuja primeira linha é `HTTP/1.1 403 Forbidden`. A página parece normal porque o navegador exibe o corpo da resposta ("Área restrita") mesmo quando o status é de erro. Quem decide se foi erro é o código de status, e não o texto que aparece na tela.

c) O navegador fez duas requisições: a primeira para `/loja`, que respondeu 302, e a segunda para `/feira`, que ele pediu sozinho seguindo o `Location` (e que deu 404, porque essa rota não existe). Isso aparece na aba Network, com `loja` (302) e `feira` (404). O `curl.exe -i` mostrou só uma porque ele não segue redirecionamentos por padrão (só faria isso com `-L`): ele mostra apenas a primeira resposta, com o 302 e o `Location`.

d) Usa-se 301 quando a mudança é definitiva: o endereço antigo nunca mais vai voltar, e navegadores e buscadores guardam isso e passam a usar o endereço novo. Exemplo da Feira Digital: `/produtos-antigos` foi substituída para sempre por `/produtos`. Usa-se 302 quando a mudança é temporária e o endereço original deve continuar valendo depois. Exemplo: durante um evento, `/loja` leva para `/feira`, e quando o evento acabar o `/loja` volta ao normal.

## A05: O cardápio da feira

### Saídas
<!-- curl.exe -i de /cardapio e a linha do Ctrl+U com a Panelada -->
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 25 Nov 2026 23:19:27 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6Ii9wUXpheVRnbG9SRXF1RmhucHFvcXc9PSIsInZhbHVlIjoiaXB5U3lGbEp4OVJseHpQUUVKaWNUWkZPL05STXNCdFl6YW1RS2pUaVRjazl2c0R3dkdqSDVvRklkSmZyODVJQmZlNnMrTFJ4N1NSV0IwWndkQkp5ZENKenZPbC8rbFFKa25ZdTNrZlBFUzNULzZjYXM5UTB1RmJ5UTdJK2E4R1giLCJtYWMiOiJlODViNWYwMmQzMmZhMmQ5NWQ2ZjFhYmQ5YmEyNjA0NWViMDEwZjdmMWI4M2M2OWYwOWNiZDQ2YWUzYzQwNzY1IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 01:19:27 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6Ikw0aXFrUWNyVDBXdXdxbDZUZXQyK0E9PSIsInZhbHVlIjoiVGRtdVJETXA4OCtEL2FrUjlCV2ZYNDl0RDFka2kvVE5ielhzcC9OaFBXNHljS0wwbGYrVlhKZEhwd09SdzBZUU5LR1ZrM2hXVjVjZXdqblBQNWoxNkRBTE9TaloxU0MwZ3dZSm1IMzhyUGJ3RjJ6a05IS0F3dEtKUFc2R3d5eDUiLCJtYWMiOiIzYWFkMTBjNTNkMzJkZDM3MTc4YWEzMjQwOWM2YmE4NTFlOTM1MjdiNWIzNDQ4Yzk2YTM4Nzg1M2Q5YWFhN2Q0IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 01:19:27 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio | Feira Digital</title>
</head>
<body>
    <nav>
    <a href="http://127.0.0.1:8000">Início</a> |
    <a href="http://127.0.0.1:8000/produtos">Produtos</a>
</nav>
<hr>
    <main>
            <h1>Cardápio da Feira</h1>

    <p>Pratos disponíveis: 3</p>

    <ul>
                    <li>Baião de dois - R$ 18,00</li>
                    <li>Tapioca de queijo - R$ 8,50</li>
                    <li>Cuscuz com ovo - R$ 7,00</li>
            </ul>
    </main>
</body>
</html>



HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 25 Nov 2026 23:36:01 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IjlHQXJVM2FXRDJjcDRLbVcvVllLUEE9PSIsInZhbHVlIjoiT1hiVTFOUVFxVlgxNGdWZmNKaFFCVGFDdjYva2N1UkxKdi9jU3llUExOL0hPL0tJNVNML2wybThkNFMzMGEyR2tlcXlzMmFxY3J3UVRqY1RsNTRaTVNXMWpvekY0MFhidmJ1YWJDSkprSDF3UkV0dUY4RElTam54OC9UQzBpNUUiLCJtYWMiOiI3ZDQ4ZTViMDcyYWFhNGU1ZmM1MDFmMGMyMTU3Y2FmZDdjMmUyYTljYTQ4ZDFlNDgzMjIxMDQ2NmNjODYxZDJkIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 01:36:01 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IkZmSkNJQ1Q1Wms1eGlRMFVvYWx0dGc9PSIsInZhbHVlIjoiTzVSenhMVVJVSzhqbFZXQVVhWWdtWXpZVDkwNmtBSkhrNS9NOURoZWw1U1pGNURaMVBtR3FnY0h5ZlJCTm1CUkxadWVRN3lKcXY1WXM1Ulg4Y0VkTXhqTWlERCtKTjJDWXE1a0FXTlE1YWNHUGw1RDBPc09JV0hFb2FiRmFZWEUiLCJtYWMiOiIyOTQwMmJjNDdlYWI2MzA3OTgwMGJhNTdkMTFjNmNjZmM1MWUwNTUzNWMzODJlZjI2ZmYxYmMwZDE0YzM5OGU5IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 01:36:01 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio | Feira Digital</title>
</head>
<body>
    <nav>
    <a href="http://127.0.0.1:8000">Início</a> |
    <a href="http://127.0.0.1:8000/produtos">Produtos</a>
</nav>
<hr>
    <main>
            <h1>Cardápio da Feira</h1>

    <p>Pratos disponíveis: 1</p>

    <ul>
                    <li>&lt;b&gt;Panelada&lt;/b&gt; - R$ 20,00</li>
            </ul>
    </main>
</body>
</html>

linha do Ctrl+U com a Panelada:
   <ul>
                      <li>&lt;b&gt;Panelada&lt;/b&gt; - R$ 20,00</li>
            </ul>
```

### Caminho da requisição
_GET /cardapio -> rota (web.php) com closure (nome cardapio) -> view cardapio (@extends layouts.app, @include partials.menu) -> HTML 200_




### Respostas
a) GET /cardapio -> rota (web.php) -> closure, que monta o array de pratos e chama `view('cardapio', ['pratos' => $pratos])` -> view cardapio, que usa o layout -> HTML 200.

b) Na página apareceu o texto `<b>Panelada</b>` exatamente assim, com as tags visíveis, e não "Panelada" em negrito. No código-fonte (Ctrl+U) a linha ficou: `<li>&lt;b&gt;Panelada&lt;/b&gt; - R$ 20,00</li>`. O `{{ }}` do Blade escapa os caracteres especiais do HTML: `<` vira `&lt;` e `>` vira `&gt;`, então o navegador mostra como texto e não interpreta como tag. Isso protege o site porque, se o dado viesse de um usuário e tivesse algo como `<script>`, o código não seria executado na página de quem a abre (ataque XSS).

c) O Blade juntou quatro arquivos: `routes/web.php` (onde a closure chama a view), `resources/views/cardapio.blade.php` (a view da página), `resources/views/layouts/app.blade.php` (o layout, trazido pelo `@extends('layouts.app')`, com o HTML base e os `@yield`) e `resources/views/partials/menu.blade.php` (o menu, incluído pelo layout com `@include('partials.menu')`).


## A06: Menu completo e rotas com nome

### Saídas
<!-- php artisan route:list --except-vendor e a mensagem de erro do item 4 -->
```
 GET|HEAD       / .................................................... inicio
  GET|HEAD       admin ..................................... routes/web.php:83
  GET|HEAD       boas-vindas-turma/{turma?} ................ routes/web.php:78
  GET|HEAD       cardapio ....................... cardapio › routes/web.php:96
  GET|HEAD       cartao .................................... routes/web.php:26
  GET|HEAD       em-breve .................................. routes/web.php:87
  GET|HEAD       fale-conosco ........................................ contato
  GET|HEAD       idade/{ano} ............................... routes/web.php:71
  ANY            loja ................ Illuminate\Routing › RedirectController
  GET|HEAD       meu-nome .................................. routes/web.php:22
  GET|HEAD       ola ........................................ routes/web.php:8
  GET|HEAD       perfil-criado ............................. routes/web.php:49
  GET|HEAD       perfil-json ............................... routes/web.php:38
  GET|HEAD       produtos ........... produtos.index › ProdutoController@index
  ANY            produtos-antigos .... Illuminate\Routing › RedirectController
  GET|HEAD       produtos/{id} ........ produtos.show › ProdutoController@show
  GET|HEAD       quem-somos ............................................ sobre
  GET|HEAD       tabuada/{numero} .......................... routes/web.php:61
  GET|HEAD       {fallbackPlaceholder} .................... routes/web.php:108

                                                           Showing [19] routes






```

### Caminho da requisição
_GET /quem-somos -> rota (web.php), Route::view com nome `sobre` -> view pagina (@extends layouts.app, @include partials.menu, links gerados com route()) -> HTML 200_

### Respostas
a) Pelo `route:list`, as rotas atendidas por **closure** mostram `routes/web.php:linha` na coluna da ação: `admin`, `boas-vindas-turma/{turma?}`, `cardapio`, `cartao`, `em-breve`, `idade/{ano}`, `meu-nome`, `ola`, `perfil-criado`, `perfil-json`, `tabuada/{numero}` e o `{fallbackPlaceholder}`. As atendidas por **controller** mostram `Classe@método`: `produtos` (`produtos.index › ProdutoController@index`) e `produtos/{id}` (`produtos.show › ProdutoController@show`). Eu sei porque a closure não tem nome de classe, então o Laravel mostra o arquivo e a linha onde ela foi escrita, e o controller aparece como `NomeDoController@metodo`. As rotas `inicio`, `fale-conosco` e `quem-somos` são `Route::view`, e os redirecionamentos `loja` e `produtos-antigos` aparecem com `Illuminate\Routing › RedirectController`; nenhuma delas usa closure minha nem controller meu.

b) Porque os links do menu usam `route('nome')` e não o endereço escrito à mão. Eu mudei só o endereço (`/sobre` virou `/quem-somos` e `/contato` virou `/fale-conosco`) e mantive os nomes `sobre` e `contato`. Quando a página é montada, o `route('sobre')` consulta o nome, encontra a rota e gera o endereço atual (`/quem-somos`). Por isso o menu continuou funcionando sem mexer em nenhuma view.

c) A mensagem foi `Route [sobree] not defined.` (`RouteNotFoundException`, status 500). Ela aparece em todas as páginas porque o menu fica no `partials/menu.blade.php`, que é incluído pelo layout, e todas as páginas usam esse layout.


## A07: Do closure ao controller

### Saídas
<!-- trecho da rota antes e depois, curl.exe -i de antes e de depois, mensagem de erro sem o use -->
```
Route::get('/cardapio', function () {
    $pratos = [
        ['nome' => '<b>Panelada</b>', 'preco' => 20.0],
        ['nome' => 'Baião de dois', 'preco' => 18.0],
        ['nome' => 'Tapioca de queijo', 'preco' => 8.5],
        ['nome' => 'Cuscuz com ovo', 'preco' => 7.0],
    ];

    return view('cardapio', ['pratos' => $pratos]);
})->name('cardapio');

curl exe antes:
 HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 00:13:02 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IjN3dkF6Rm9wYjJCNHhFbXY5SjNRV2c9PSIsInZhbHVlIjoiL0gxSm5GL0RJZXdKckRySGhhWVJQWk1wNU9FY1E3YWtvcXdyK2V4ZlJ0N1FTU1U4VTRmM1k2NHVDYkQ0VzFYSFJtK0F0Y1poMTNTV29xWnB1TEtQV0VzMmwxUUd2TW5wMkpHcE0xemlBcGxjcWlCUXlpMzd3ZGIveVEvLzdnMFIiLCJtYWMiOiI2YTA1NzI5Zjg0OWRjNzU2Y2NjN2QxNzFkODcwMWU1NDJiZTk0ZDg5ZDMyMGE5ODI3YmMzODZiYWFkNmJhM2EwIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 02:13:02 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IjROeVBzVlhGc2lqejYxYzQwb0RwVkE9PSIsInZhbHVlIjoiaktqVzVHVUxmT29DWlJnd0ZPMW9qWEhxNTdCRnpJTU5UTHd3RCtXN2dCTTgrSXUrNlVYQzVRTlNPUURUelpQZGJoMnJYbmVSSGFPZzJTdjROQVd2UU9sNU5xRDVqenN2U25sdW96UVoxdTloalN4MHA2dE1JQ3BXb0krUW8wUGciLCJtYWMiOiI5YjBjODYzOTA5NzZiM2JiNDNiOWE1MjMwNDkwNWM5YWU4MWM5YzdhMjYyODJjNTUzNDkzMmI3NTMwZGU2N2Y4IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 02:13:02 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Card├ípio | Feira Digital</title>
</head>
<body>
    <nav>
    <a href="http://127.0.0.1:8000">In├¡cio</a> |
    <a href="http://127.0.0.1:8000/produtos">Produtos</a> |
    <a href="http://127.0.0.1:8000/cardapio">Card├ípio</a> |
    <a href="http://127.0.0.1:8000/quem-somos">Sobre</a> |
    <a href="http://127.0.0.1:8000/fale-conosco">Contato</a>
</nav>

    <main>
            <h1>Card├ípio da Feira</h1>

    <p>Pratos dispon├¡veis: 4</p>

    <ul>
                    <li>&lt;b&gt;Panelada&lt;/b&gt; - R$ 20,00</li>
                    <li>Bai├úo de dois - R$ 18,00</li>
                    <li>Tapioca de queijo - R$ 8,50</li>
                    <li>Cuscuz com ovo - R$ 7,00</li>
            </ul>
    </main>
</body>
</html>

curl exe depois:
  HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 00:36:52 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IlJSTEV4VytDbnhSYTg2QUJ0QmpKU1E9PSIsInZhbHVlIjoiLzRlZnBYa0RTM1JoZWVIOTEwbVQ1emlCdzBlTVoxVTNleDVLYlNqeHlYZ3VMeTlKOGNneGNlNUt4ODFkTE1va29tZU1mYllpQ2RXRWlwTWxyNktuMXlLSW5lWDFlTnlBbXRQaVRLakZINFQ5bmdGdXJQV0ZwUHJDTytHQ29xUXAiLCJtYWMiOiJjOTM2NDVhMTdjOWM2ZWJkOGQwZjIxYWUzZGU1YmM2NDk3YjA0YjhmYzQ3MTZhOTQzODA4ZTVmNDFhMzdlM2M1IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 02:36:52 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IkNXWW44YWV0U3o0WHRvb1d0RmZ3UUE9PSIsInZhbHVlIjoiNmxqSW9wUTBxMjRLSGRvQ0J1L0xBOXU0UTBZWFpMM2xPVEpPUklMVm5UNy92QjlhS09IQlEzK0xJNjNUSS90Zkc4ZFgxSkhCM3gzRi93dGFlT212Wk5mU2xTWWFHbE51VEVScDB4RG9BME91SCsxSHNRZmdsZWpFTkRnRGszQjkiLCJtYWMiOiIzNDUyZTlmYWQxOGViZTc0YWQxOWI1YzViMDMzNTI5NDM2ZmFmMWFiNzM1ZTRlYjY5YTI0YjMyOGU5ZjE0MWIzIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 02:36:52 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Card├ípio | Feira Digital</title>
</head>
<body>
    <nav>
    <a href="http://127.0.0.1:8000">In├¡cio</a> |
    <a href="http://127.0.0.1:8000/produtos">Produtos</a> |
    <a href="http://127.0.0.1:8000/cardapio">Card├ípio</a> |
    <a href="http://127.0.0.1:8000/quem-somos">Sobre</a> |
    <a href="http://127.0.0.1:8000/fale-conosco">Contato</a>
</nav>

    <main>
            <h1>Card├ípio da Feira</h1>

    <p>Pratos dispon├¡veis: 4</p>

    <ul>
                    <li>Bai├úo de dois - R$ 18,00</li>
                    <li>Tapioca de queijo - R$ 8,50</li>
                    <li>Cuscuz com ovo - R$ 7,00</li>
                    <li>&lt;b&gt;Panelada&lt;/b&gt; - R$ 20,00</li>
            </ul>
    </main>
</body>
</html>





mensageem de erro:
Illuminate\Contracts\Container\BindingResolutionException
Target class [CardapioController] does not exist.
GET http://127.0.0.1:8000/cardapio  (status 500)
```

### Caminho da requisição
_GET /cardapio -> rota (web.php) -> CardapioController@index -> view cardapio (@extends layouts.app, @include partials.menu) -> HTML 200_

### Respostas
a) Antes, a rota era um closure com o array de pratos dentro do `web.php`: `Route::get('/cardapio', function () { $pratos = [...]; return view('cardapio', ['pratos' => $pratos]); })->name('cardapio');`. Depois ficou só `Route::get('/cardapio', [CardapioController::class, 'index'])->name('cardapio');`. Saiu do `web.php` o array de pratos e o `return view(...)`, e foi para o `CardapioController`: o array virou o método `private function pratos(): array` e o `return view(...)` virou o método `index()`.

b) Agora o caminho é: GET /cardapio -> rota (web.php) -> CardapioController@index -> view cardapio -> HTML 200. Entrou no desenho o **Controller** (o "C" do MVC): a rota só aponta para o controller, o controller prepara os dados e chama a view, e a view monta o HTML.

c) A mensagem foi `Target class [CardapioController] does not exist.` (`BindingResolutionException`, status 500). Sem o `use App\Http\Controllers\CardapioController;`, o PHP não sabe que `CardapioController` é a classe da pasta `app/Http/Controllers`. A rota guarda apenas o nome curto, e o Laravel não encontra nenhuma classe com esse nome para executar. Ao devolver a linha `use`, o erro sumiu.

d) A página que o usuário vê é a mesma, mas o código fica mais organizado. O `web.php` passa a só ligar endereços a ações e não fica cheio de lógica e de dados. A lógica fica em um lugar próprio (o controller), mais fácil de achar, mudar e reaproveitar (por exemplo, o método `pratos()` pode ser usado por outras ações do mesmo controller), e o arquivo de rotas continua pequeno quando o projeto cresce.


## A08: Estoque e categorias

### Saídas
<!-- curl.exe -i de /produtos/categoria/doces, /produtos/categoria/frutas e /produtos/categoria/123 -->
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 20:57:41 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6InlTelgrR2ZDMXkwRERnY09Lb09nV0E9PSIsInZhbHVlIjoieDcySVB5V0xhLzJ4MU1lcTRacjZZMGFlekdxYVYyaUtmbUpvanprU2h6SzJlREdJUWZqNjJ2QmtvS2dZTnYvSWlYOW0zYVRHQndCUnlFTjZ0RWVNQWZTcmxzR3llMVNMWVJXTmlMcHMyeWczVURzVGpxbnA3d1phTy8vZ1dFVFUiLCJtYWMiOiI1OTEyMWYxYjc5MjQxMDJiNmE2YzMwOGVkNWI1OGFjNDllM2FkOGJhYWJiYWJjYjNhNzA5YTFmMDhjNjFmOTViIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 22:57:41 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6InRONmpHbHlvTGRXcWJiMEpNN0wxTXc9PSIsInZhbHVlIjoiK1YyZmt5eG5zNkorSlJKQUFmSEpsUWRNeWV3N08wZTZsZjBwK3k1ZHRwalJ1QVpMK0tKazBaa1JseDFtSVRCMURRT1lJSWdSQmh3QmMyeDZaUlpqRWc5M3J6aVJLVUNSSmtVSmFPWnVsSjRaenU0Yy9UTmllNmZXcTFOWmM2bXoiLCJtYWMiOiIyMDc2Njg3Njk2YzIzMjNiNWViMjNlOThmMTgzMGJjMTYyYWFiYTAzNGY2ZjJkZDI5YmEzNjhkNzlmYzI1ZDQzIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 22:57:41 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos | Feira Digital</title>
</head>
<body>
    <nav>
    <a href="http://127.0.0.1:8000">Início</a> |
    <a href="http://127.0.0.1:8000/produtos">Produtos</a> |
    <a href="http://127.0.0.1:8000/cardapio">Cardápio</a> |
    <a href="http://127.0.0.1:8000/quem-somos">Sobre</a> |
    <a href="http://127.0.0.1:8000/fale-conosco">Contato</a>
</nav>

    <main>
            <h1>Produtos</h1>

    <ul>
                    <li>
                <a href="http://127.0.0.1:8000/produtos/2">Doce de leite</a>
                - R$ 12,50
                                    <strong>Esgotado</strong>
                            </li>
                    <li>
                <a href="http://127.0.0.1:8000/produtos/4">Rapadura</a>
                - R$ 6,00
                                    (20 em estoque)
                            </li>
            </ul>
    </main>
</body>
</html>



HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
date: Thu, 26 Nov 2026 20:57:52 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6Ik9rd3hrenB6RHZwNVZCYlhnZjFQUVE9PSIsInZhbHVlIjoidmFDVE1nYXVlenNTdVJzeE80Zkg4cmdTTUU4NHJBc2tjdFJrTC90azJQM3ZBZHQyOFY2b2MxeUVTNUhCM3E4RXRqWVhKWHpHUTNHS1hYZkc4emdNbEpSek1TR0dLMXVxMkxyWlBlYkN1RmlQY2JYMjkyOEdwYWREckdpRVVtNlYiLCJtYWMiOiIzNjcwNjBjOTY5NTMyOTk3NWE4YWU4OWMzZGYwOTJjM2EyNzIxNDVhYjUxYjc4NzE4NjMwNzZmODcwMDU4Zjg2IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 22:57:52 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IkN3RGYzRGtOelc2RHc5RkhWT1djQmc9PSIsInZhbHVlIjoibmk2b3c1aWlreHRvWnE4cGhSV0lpNWo2SWlLUm9UQU16VjEzYk9kanJvd2U3UGRlR3hqdUZ5UWNGVnA5cUhGQ25wN2k2eXlKT2ZiTnl1TmpEaXphV21jYndqQ0xFK0JMcGRBdEgvbERlMm81SThON3pCZE9VbW5FY0FpQmVLNWgiLCJtYWMiOiI5OTZlMDJhY2QxNWFjZmU3NTNjNGEwODgxNjQwNmU3MTQ5NmQ2ZTFlODlhMjg3NmFkNzhkM2RiZmU0MTNiZGMwIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 22:57:52 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Not Found</title>

        <style>
            /*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */html{line-height:1.15;-webkit-text-size-adjust:100%}body{margin:0}a{background-color:transparent}code{font-family:monospace,monospace;font-size:1em}[hidden]{display:none}html{font-family:system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol,Noto Color Emoji;line-height:1.5}*,:after,:before{box-sizing:border-box;border:0 solid #e2e8f0}a{color:inherit;text-decoration:inherit}code{font-family:Menlo,Monaco,Consolas,Liberation Mono,Courier New,monospace}svg,video{display:block;vertical-align:middle}video{max-width:100%;height:auto}.bg-white{--bg-opacity:1;background-color:#fff;background-color:rgba(255,255,255,var(--bg-opacity))}.bg-gray-100{--bg-opacity:1;background-color:#f7fafc;background-color:rgba(247,250,252,var(--bg-opacity))}.border-gray-200{--border-opacity:1;border-color:#edf2f7;border-color:rgba(237,242,247,var(--border-opacity))}.border-gray-400{--border-opacity:1;border-color:#cbd5e0;border-color:rgba(203,213,224,var(--border-opacity))}.border-t{border-top-width:1px}.border-r{border-right-width:1px}.flex{display:flex}.grid{display:grid}.hidden{display:none}.items-center{align-items:center}.justify-center{justify-content:center}.font-semibold{font-weight:600}.h-5{height:1.25rem}.h-8{height:2rem}.h-16{height:4rem}.text-sm{font-size:.875rem}.text-lg{font-size:1.125rem}.leading-7{line-height:1.75rem}.mx-auto{margin-left:auto;margin-right:auto}.ml-1{margin-left:.25rem}.mt-2{margin-top:.5rem}.mr-2{margin-right:.5rem}.ml-2{margin-left:.5rem}.mt-4{margin-top:1rem}.ml-4{margin-left:1rem}.mt-8{margin-top:2rem}.ml-12{margin-left:3rem}.-mt-px{margin-top:-1px}.max-w-xl{max-width:36rem}.max-w-6xl{max-width:72rem}.min-h-screen{min-height:100vh}.overflow-hidden{overflow:hidden}.p-6{padding:1.5rem}.py-4{padding-top:1rem;padding-bottom:1rem}.px-4{padding-left:1rem;padding-right:1rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.pt-8{padding-top:2rem}.fixed{position:fixed}.relative{position:relative}.top-0{top:0}.right-0{right:0}.shadow{box-shadow:0 1px 3px 0 rgba(0,0,0,.1),0 1px 2px 0 rgba(0,0,0,.06)}.text-center{text-align:center}.text-gray-200{--text-opacity:1;color:#edf2f7;color:rgba(237,242,247,var(--text-opacity))}.text-gray-300{--text-opacity:1;color:#e2e8f0;color:rgba(226,232,240,var(--text-opacity))}.text-gray-400{--text-opacity:1;color:#cbd5e0;color:rgba(203,213,224,var(--text-opacity))}.text-gray-500{--text-opacity:1;color:#a0aec0;color:rgba(160,174,192,var(--text-opacity))}.text-gray-600{--text-opacity:1;color:#718096;color:rgba(113,128,150,var(--text-opacity))}.text-gray-700{--text-opacity:1;color:#4a5568;color:rgba(74,85,104,var(--text-opacity))}.text-gray-900{--text-opacity:1;color:#1a202c;color:rgba(26,32,44,var(--text-opacity))}.uppercase{text-transform:uppercase}.underline{text-decoration:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.tracking-wider{letter-spacing:.05em}.w-5{width:1.25rem}.w-8{width:2rem}.w-auto{width:auto}.grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}@-webkit-keyframes spin{0%{transform:rotate(0deg)}to{transform:rotate(1turn)}}@keyframes spin{0%{transform:rotate(0deg)}to{transform:rotate(1turn)}}@-webkit-keyframes ping{0%{transform:scale(1);opacity:1}75%,to{transform:scale(2);opacity:0}}@keyframes ping{0%{transform:scale(1);opacity:1}75%,to{transform:scale(2);opacity:0}}@-webkit-keyframes pulse{0%,to{opacity:1}50%{opacity:.5}}@keyframes pulse{0%,to{opacity:1}50%{opacity:.5}}@-webkit-keyframes bounce{0%,to{transform:translateY(-25%);-webkit-animation-timing-function:cubic-bezier(.8,0,1,1);animation-timing-function:cubic-bezier(.8,0,1,1)}50%{transform:translateY(0);-webkit-animation-timing-function:cubic-bezier(0,0,.2,1);animation-timing-function:cubic-bezier(0,0,.2,1)}}@keyframes bounce{0%,to{transform:translateY(-25%);-webkit-animation-timing-function:cubic-bezier(.8,0,1,1);animation-timing-function:cubic-bezier(.8,0,1,1)}50%{transform:translateY(0);-webkit-animation-timing-function:cubic-bezier(0,0,.2,1);animation-timing-function:cubic-bezier(0,0,.2,1)}}@media (min-width:640px){.sm\:rounded-lg{border-radius:.5rem}.sm\:block{display:block}.sm\:items-center{align-items:center}.sm\:justify-start{justify-content:flex-start}.sm\:justify-between{justify-content:space-between}.sm\:h-20{height:5rem}.sm\:ml-0{margin-left:0}.sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}.sm\:pt-0{padding-top:0}.sm\:text-left{text-align:left}.sm\:text-right{text-align:right}}@media (min-width:768px){.md\:border-t-0{border-top-width:0}.md\:border-l{border-left-width:1px}.md\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (min-width:1024px){.lg\:px-8{padding-left:2rem;padding-right:2rem}}@media (prefers-color-scheme:dark){.dark\:bg-gray-800{--bg-opacity:1;background-color:#2d3748;background-color:rgba(45,55,72,var(--bg-opacity))}.dark\:bg-gray-900{--bg-opacity:1;background-color:#1a202c;background-color:rgba(26,32,44,var(--bg-opacity))}.dark\:border-gray-700{--border-opacity:1;border-color:#4a5568;border-color:rgba(74,85,104,var(--border-opacity))}.dark\:text-white{--text-opacity:1;color:#fff;color:rgba(255,255,255,var(--text-opacity))}.dark\:text-gray-300 { --text-opacity: 1; color: #e2e8f0; color: rgba(226,232,240,var(--text-opacity)) }}
        </style>

        <style>
            body {
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            }
        </style>
    </head>
    <body class="antialiased bg-white text-black">
        <div class="relative flex items-top justify-center min-h-screen bg-white text-black sm:items-center sm:pt-0" role="main">
            <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center pt-8 sm:justify-start sm:pt-0">
                    <h1 class="px-4 text-lg text-black border-r border-gray-400">
                        404                    </h1>

                    <div class="ml-4 text-lg text-black">
                        Not Found                    </div>
                </div>
            </div>
        </div>
    </body>
</html>

HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 20:58:02 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6IkNHamYvR1l0VVhvb3dMUjNDeUhqdXc9PSIsInZhbHVlIjoiV1dpKzVYMElJWWdjU2dST3hZTk1CTS9CTjJiVSs1YllYeG5temRBcUJEcEZFanNRcWozV3FlREUxcllsQTlNK3VKcll2NldGQ2tMUENvcm1wdjZYeWVlRHc4WEZidGNNUng3RTRPYXBvelpsNk05cFJ6Q1NxbDB1eUxXTTQ4Um0iLCJtYWMiOiIyNWMyZTJhYWNlZGE4NWY3ZmM3M2ZhMTRlMDY0ZmJiY2FlOWMxNzJhZmM4MTc0MDZkMzFhM2M3OWE0MjI2ZDMzIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 22:58:02 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6InVIQkRWRk5JOExKL1VZWnhKMnlTZkE9PSIsInZhbHVlIjoiOWhxQjg2cjZ6ajdxY0tuUEdvakRoaFA4aitGV1h2QUZLbXZ0WHBXdlpnODVnVDhZTGNpZkRub0l6OWtlazV4VHBVUFJwWlBXTlRkUE5GUy9MbWRSMzdCdm5remFnVFZZSXFSMjQreUI5dXQ4Y1VaaHVNK0NGT1dkNkJMb3dPTTYiLCJtYWMiOiJkNmJmNWQxMjRlZjE2ODgxMGQ3MDQ5ZGE5MzM3MDY2NDZhMGVmMTQxNTExYzliNzgxYzQ2MTAxMDMyMzBhNTA2IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 22:58:02 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Página não encontrada

```

### Caminho da requisição
_GET /produtos/categoria/doces -> rota (web.php, com whereAlpha) -> ProdutoController@categoria -> view produtos.index -> HTML 200_


### Respostas
a) Em `/produtos/categoria/frutas`, quem respondeu 404 foi o **controller**. O `frutas` só tem letras, então passou pelo `whereAlpha`, a rota casou e o método `categoria()` foi executado. Como o `array_filter` não encontrou nenhum produto dessa categoria, ele chamou `abort(404)`, e a página que apareceu foi a padrão do Laravel ("404 | Not Found"). Em `/produtos/categoria/123`, quem respondeu foi o **`Route::fallback`**. O `123` não é só letras, então a restrição `whereAlpha` barrou a rota, nenhuma rota casou, o controller nem foi executado, e a página que apareceu foi "Página não encontrada".

b) O `route('produtos.show', $id)` usa a chave do array como id do produto na URL. Como o `array_filter` mantém as chaves originais (o Doce de leite continua com a chave 2 e a Rapadura com a 4), os links da lista filtrada apontam para `/produtos/2` e `/produtos/4`, que são os produtos certos. Se as chaves fossem reiniciadas (0, 1, ...), os links apontariam para `/produtos/0` e `/produtos/1`, que são produtos errados ou nem existem.

c) A view `produtos.index` só precisa receber uma variável `$produtos` com um array de produtos (a chave é o id e o valor são os dados do produto). Ela não sabe de onde esse array veio. O método `index()` manda a lista completa e o método `categoria()` manda a lista filtrada, ambos com `view('produtos.index', ['produtos' => ...])`. Como a estrutura dos dados é a mesma, a mesma view serve aos dois, e eu não preciso duplicar o HTML.

## A09: Um produto em JSON

### Saídas
<!-- curl.exe -i de um produto que existe, de um que não existe e de /produtos/abc/json -->
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 21:12:42 GMT
Content-Type: application/json
Set-Cookie: XSRF-TOKEN=eyJpdiI6IjNOU2hPZGtvV3JWK0tXNDFOS0lUNVE9PSIsInZhbHVlIjoiMTlFeHR5d3hzOWNscW01ZDJyZE5aanlHV0dzV2FyQzJLUDhoQlAyejBLaEg4VzV5Tkx5b0gvSHBCc1lxS29ScDdKQVowNHhudmVJeW4wdGpFdVZrRGsvR1k5U1VpRU5ZbTRZdzR2SkhkVVdPcTcrSjJUMFhUOTZQeWtMNmd2Q04iLCJtYWMiOiI4NzkxYmEyM2JmMDAyNTY5Mjg1ZmUwNGNhOTUxNzViZmU2OWU0MmY2YTkwNTUxOWEzYWIxMTBjZDVmZjU1MzQ0IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 23:12:42 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IlNRbVlORG5jK01SMjhoYmdEN2xFemc9PSIsInZhbHVlIjoiT2E5S2lJdFJoQXVDdXVPK0llbUt5Tk5oaUw0dXAzVkxvSDhNK0RTRVh2eVE0d1N2dDd6YkNFWUhCZUw0K2E4d3pGNkdTM01IbnhlU2NWa2dkMzlGcUFONzE4cXpWKzVnZzlwSVBqQjRuTmZpOEc5UVZhM2IvRzZnRmdvN0liMEwiLCJtYWMiOiI0YzM4ZTdjYTQzOTY4NThiOTMxMjkwZDhhZTE4MzQ3Y2U2Y2FiMWFlYzQ0OTVmZjk0MWE1NTljM2ZkZjA3ZDY4IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 23:12:42 GMT; Max-Age=7200; path=/; httponly; samesite=lax

{"id":2,"nome":"Doce de leite","preco":12.5,"categoria":"doces","estoque":0}



HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 21:13:21 GMT
Content-Type: application/json
Set-Cookie: XSRF-TOKEN=eyJpdiI6ImhkRGh4RnluR1VLVzhuTjR2dlJ4dHc9PSIsInZhbHVlIjoiUmpISE5yRTl2dCtDQlZDTkFrd2tFS2kxM2VlcHIvQ0lXN1pWeCtDVVJTYXVtcjI2NmoxeFF3RW4rS3l3OXVyL3EwWkMreUl6bkM2Vjk0Y3BjVEE0cCtjTkVVSC9UVFU1TCs5Tm9ST1Q0M0k2dDZZVzRMejFiS0Z5WVd3OWp0OW4iLCJtYWMiOiI0YmFmZjc0OTNlOTMxNzVkMTNlYzY5MGIxNjcxZDU1YzkwYThmNDdiOGJlZjFmZTQwMDZkMDE2MjM2NjdiYzA4IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 23:13:21 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IkJ4N2NEUU1uTm9HdmhHNmw0SXVqQVE9PSIsInZhbHVlIjoiRTZZbGdBZ1ZGY2FJcnRXcDlQRjJGT01GY3VZTFJzRkQ2SGw1L1NaUmRPQ0xhTXhSK3o0OE93UVg5TGF5eWdyb29ra3o1TU9aWVJNaHVkN2ZhWVdJNUJSV1pwZVBrbWdMNlh4eWQyWW5XcVNHMkxrL1NCaGpiRHNGcDBFOG9VV2wiLCJtYWMiOiJmNjlkNDRlMDM5Y2MxYjJhYWQzN2RlODI2NjJlZmYxNTg4OWQ3OTc5M2UwMzhlYTVmNDU0MjZhMDE3OWVkMTFlIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 23:13:21 GMT; Max-Age=7200; path=/; httponly; samesite=lax

{"erro":"Produto 99 n\u00e3o encontrado"}



HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 21:13:30 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6ImdpUWpjbmdEWmdEa0kwa0c3QkRHbXc9PSIsInZhbHVlIjoiWkx3QVNGdHJ3UUsvZUU2cFgrZDZZZ2lRMHZyQUlQNkxjdTFoK0JKRUUyTFFRZGtkMFF0STRjUFM2TThiSHhGalRORUVzYzZuWU50aVRZejdrNUhtbnN2ZmhKMExhLzBmNHQ4dGNDVUpTZ00vQnhFSWtXR1l6WWxKZDl2aEFZUHAiLCJtYWMiOiIzZjAwNzE2OTE5MzE3MTg1NmQxOWE5MWUyMGY3MDdjNTgyN2U4MWVlYTU3ZjEzZTVhODQ5NDk1Yzg5YWJjMTY3IiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 23:13:30 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IlR4VWk3ZEFKWURZTWZjQ1h6ZGdWUlE9PSIsInZhbHVlIjoidWdmS3JJS2d1QmRTTXlOemdqRGQ2cGpNdDRYV2crbW1yU09ORzlweUNoaytoSkRZKy9Nd1MrWUpzNFdiSExIVHNGSGNYODBMSSthTUM3cHhpdXVTT2h0Q3IyTk1pTStNTmVQV2lxbWgrbmVwbEQvemhxVUVwWDByUTI0c3R3Wm0iLCJtYWMiOiI0ZmY5ZTZmNzgzYmY2Y2E2YjZmMDc1NWRmZjMwM2JmNWMzMGRlMDUyZDAxYjIxN2EwYWI3OGZlMWViMDMwYTRlIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 23:13:30 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Página não encontrada
```

### Caminho da requisição
_GET /produtos/2/json -> rota (web.php, com whereNumber) -> ProdutoController@showJson -> JSON 200_

### Respostas
a) `/produtos/2/json` respondeu `200 OK` com `Content-Type: application/json` e o produto em JSON, com o campo `id`. `/produtos/99/json` respondeu `404 Not Found` também com `Content-Type: application/json` e o corpo `{"erro":"Produto 99 n\u00e3o encontrado"}`, montado por mim no controller (o `\u00e3` é o `ã` escrito no formato do JSON). Já `/produtos/abc/json` respondeu `404 Not Found` com `Content-Type: text/html; charset=utf-8` e o texto "Página não encontrada". Nesse caso o `abc` não é número, então a restrição `whereNumber` barrou a rota, o controller nem foi executado e quem respondeu foi o `Route::fallback`. Os dois são 404, mas o do item 3 é JSON com uma mensagem útil, e o do `abc` é um texto HTML genérico.

b) Porque quem lê uma resposta JSON normalmente é um programa (um front-end em JavaScript, um app ou outra API) e não uma pessoa olhando a tela. Esse programa precisa receber o erro no mesmo formato das respostas de sucesso, para ler o campo `erro` e tratar o status 404. O `abort(404)` devolveria uma página de erro em HTML, que o programa teria dificuldade de interpretar.

c) GET /produtos/2/json -> rota (web.php) com `whereNumber` -> ProdutoController@showJson -> JSON 200. A view ficou de fora porque a resposta é só dado, e não uma página: o controller devolve o array direto com `response()->json(...)`, sem passar pelo Blade, pelo layout ou pelo menu.


## A10: Inscrição de produtores

### Saídas
<!-- mensagens de erro dos testes (a) e (b), mensagem de sucesso do teste (c), curl.exe -i do teste (d) -->
```
mensagem de ero do teste a:
The nome field is required.
The email field is required.
The produto field is required.
The quantidade field is required.

mensagem de erro do teste b:
The quantidade field must be at least 1.
The telefone field must be 11 digits


mensagem de sucesso do teste c:
Inscrição recebida: Lucas Ferreira vai trazer 2 de Doce de Leite.



HTTP/1.1 419 unknown status
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
date: Thu, 26 Nov 2026 21:47:38 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: laravel-session=eyJpdiI6Ii9mK0RMb3ZaNEFSUUZHUksxZExrelE9PSIsInZhbHVlIjoiUlVMTHdxWDIya0VFZWtVV3ROdnQ5aXRJK2pDSVVVd0kxRHZYcHRIWEZEREpWZjc1NXZPbi9kTlJlaTBIQitFakdkd0Q5U2wzT01RaVdmSTdRZWMzSllPdHZFR3JITk9CK09ya09VOW5tUzdweXRoVmFjZ1k5NEI1Y3ZuTkM5aGYiLCJtYWMiOiIyYTRjYzIyOGYxNWY1ZWNlZjliMDVjZjMzMTgwY2Y1ZGFkOWZhZjE0MGZjOTJlODhkMTdhMzYzMzc4N2Q3YzNkIiwidGFnIjoiIn0%3D; expires=Thu, 26 Nov 2026 23:47:38 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Page Expired</title>

        <style>
            /*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */html{line-height:1.15;-webkit-text-size-adjust:100%}body{margin:0}a{background-color:transparent}code{font-family:monospace,monospace;font-size:1em}[hidden]{display:none}html{font-family:system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol,Noto Color Emoji;line-height:1.5}*,:after,:before{box-sizing:border-box;border:0 solid #e2e8f0}a{color:inherit;text-decoration:inherit}code{font-family:Menlo,Monaco,Consolas,Liberation Mono,Courier New,monospace}svg,video{display:block;vertical-align:middle}video{max-width:100%;height:auto}.bg-white{--bg-opacity:1;background-color:#fff;background-color:rgba(255,255,255,var(--bg-opacity))}.bg-gray-100{--bg-opacity:1;background-color:#f7fafc;background-color:rgba(247,250,252,var(--bg-opacity))}.border-gray-200{--border-opacity:1;border-color:#edf2f7;border-color:rgba(237,242,247,var(--border-opacity))}.border-gray-400{--border-opacity:1;border-color:#cbd5e0;border-color:rgba(203,213,224,var(--border-opacity))}.border-t{border-top-width:1px}.border-r{border-right-width:1px}.flex{display:flex}.grid{display:grid}.hidden{display:none}.items-center{align-items:center}.justify-center{justify-content:center}.font-semibold{font-weight:600}.h-5{height:1.25rem}.h-8{height:2rem}.h-16{height:4rem}.text-sm{font-size:.875rem}.text-lg{font-size:1.125rem}.leading-7{line-height:1.75rem}.mx-auto{margin-left:auto;margin-right:auto}.ml-1{margin-left:.25rem}.mt-2{margin-top:.5rem}.mr-2{margin-right:.5rem}.ml-2{margin-left:.5rem}.mt-4{margin-top:1rem}.ml-4{margin-left:1rem}.mt-8{margin-top:2rem}.ml-12{margin-left:3rem}.-mt-px{margin-top:-1px}.max-w-xl{max-width:36rem}.max-w-6xl{max-width:72rem}.min-h-screen{min-height:100vh}.overflow-hidden{overflow:hidden}.p-6{padding:1.5rem}.py-4{padding-top:1rem;padding-bottom:1rem}.px-4{padding-left:1rem;padding-right:1rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.pt-8{padding-top:2rem}.fixed{position:fixed}.relative{position:relative}.top-0{top:0}.right-0{right:0}.shadow{box-shadow:0 1px 3px 0 rgba(0,0,0,.1),0 1px 2px 0 rgba(0,0,0,.06)}.text-center{text-align:center}.text-gray-200{--text-opacity:1;color:#edf2f7;color:rgba(237,242,247,var(--text-opacity))}.text-gray-300{--text-opacity:1;color:#e2e8f0;color:rgba(226,232,240,var(--text-opacity))}.text-gray-400{--text-opacity:1;color:#cbd5e0;color:rgba(203,213,224,var(--text-opacity))}.text-gray-500{--text-opacity:1;color:#a0aec0;color:rgba(160,174,192,var(--text-opacity))}.text-gray-600{--text-opacity:1;color:#718096;color:rgba(113,128,150,var(--text-opacity))}.text-gray-700{--text-opacity:1;color:#4a5568;color:rgba(74,85,104,var(--text-opacity))}.text-gray-900{--text-opacity:1;color:#1a202c;color:rgba(26,32,44,var(--text-opacity))}.uppercase{text-transform:uppercase}.underline{text-decoration:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.tracking-wider{letter-spacing:.05em}.w-5{width:1.25rem}.w-8{width:2rem}.w-auto{width:auto}.grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}@-webkit-keyframes spin{0%{transform:rotate(0deg)}to{transform:rotate(1turn)}}@keyframes spin{0%{transform:rotate(0deg)}to{transform:rotate(1turn)}}@-webkit-keyframes ping{0%{transform:scale(1);opacity:1}75%,to{transform:scale(2);opacity:0}}@keyframes ping{0%{transform:scale(1);opacity:1}75%,to{transform:scale(2);opacity:0}}@-webkit-keyframes pulse{0%,to{opacity:1}50%{opacity:.5}}@keyframes pulse{0%,to{opacity:1}50%{opacity:.5}}@-webkit-keyframes bounce{0%,to{transform:translateY(-25%);-webkit-animation-timing-function:cubic-bezier(.8,0,1,1);animation-timing-function:cubic-bezier(.8,0,1,1)}50%{transform:translateY(0);-webkit-animation-timing-function:cubic-bezier(0,0,.2,1);animation-timing-function:cubic-bezier(0,0,.2,1)}}@keyframes bounce{0%,to{transform:translateY(-25%);-webkit-animation-timing-function:cubic-bezier(.8,0,1,1);animation-timing-function:cubic-bezier(.8,0,1,1)}50%{transform:translateY(0);-webkit-animation-timing-function:cubic-bezier(0,0,.2,1);animation-timing-function:cubic-bezier(0,0,.2,1)}}@media (min-width:640px){.sm\:rounded-lg{border-radius:.5rem}.sm\:block{display:block}.sm\:items-center{align-items:center}.sm\:justify-start{justify-content:flex-start}.sm\:justify-between{justify-content:space-between}.sm\:h-20{height:5rem}.sm\:ml-0{margin-left:0}.sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}.sm\:pt-0{padding-top:0}.sm\:text-left{text-align:left}.sm\:text-right{text-align:right}}@media (min-width:768px){.md\:border-t-0{border-top-width:0}.md\:border-l{border-left-width:1px}.md\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (min-width:1024px){.lg\:px-8{padding-left:2rem;padding-right:2rem}}@media (prefers-color-scheme:dark){.dark\:bg-gray-800{--bg-opacity:1;background-color:#2d3748;background-color:rgba(45,55,72,var(--bg-opacity))}.dark\:bg-gray-900{--bg-opacity:1;background-color:#1a202c;background-color:rgba(26,32,44,var(--bg-opacity))}.dark\:border-gray-700{--border-opacity:1;border-color:#4a5568;border-color:rgba(74,85,104,var(--border-opacity))}.dark\:text-white{--text-opacity:1;color:#fff;color:rgba(255,255,255,var(--text-opacity))}.dark\:text-gray-300 { --text-opacity: 1; color: #e2e8f0; color: rgba(226,232,240,var(--text-opacity)) }}
        </style>

        <style>
            body {
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            }
        </style>
    </head>
    <body class="antialiased bg-white text-black">
        <div class="relative flex items-top justify-center min-h-screen bg-white text-black sm:items-center sm:pt-0" role="main">
            <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center pt-8 sm:justify-start sm:pt-0">
                    <h1 class="px-4 text-lg text-black border-r border-gray-400">
                        419                    </h1>

                    <div class="ml-4 text-lg text-black">
                        Page Expired                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
```

### Caminho da requisição
_GET /inscricao -> rota (web.php) -> InscricaoController@create -> view inscricao -> HTML 200 (formulário)_
_POST /inscricao -> rota (web.php) -> InscricaoController@store -> validação -> redirect 302 para /inscricao -> GET /inscricao -> InscricaoController@create -> view inscricao -> HTML 200 com a mensagem_

### Respostas
a) No teste (a) apareceram os erros `The nome field is required.`, `The email field is required.`, `The produto field is required.` e `The quantidade field is required.`. No teste (b) apareceram `The quantidade field must be at least 1.` e `The telefone field must be 11 digits.`. O que eu já tinha digitado continuou nos campos (nome, e-mail e produto no teste b). Quem fez isso foi a diretiva/função `old()`, usada no `value="{{ old('nome') }}"` de cada campo: quando a validação falha, o Laravel guarda os dados enviados na sessão, e o `old()` os devolve ao formulário.

b) O curl recebeu 419 (`Page Expired`) mesmo com o `@csrf` na view porque o curl não abre o formulário: ele manda o POST direto, sem o token e sem o cookie de sessão que o navegador teria. O Laravel confere o token antes de executar o controller e, como não veio, bloqueou a requisição. O `@csrf` coloca no formulário um campo escondido, `<input type="hidden" name="_token" value="...">`, que no Ctrl+U aparece logo no começo do `<form>`. O navegador envia esse token de volta no POST, junto com o cookie da sessão, e o Laravel confere os dois. Isso impede que outro site envie um formulário em nome do usuário (ataque CSRF).

c) 1) O usuário abre GET /inscricao: rota -> InscricaoController@create -> view inscricao -> HTML 200 com o formulário. 2) Ele preenche e clica em Enviar: POST /inscricao -> rota `inscricao.store` -> InscricaoController@store -> a validação passa -> o controller responde com um redirect 302 e `Location: /inscricao`, guardando a mensagem de sucesso na sessão. 3) O navegador segue o redirect: GET /inscricao -> InscricaoController@create -> view inscricao, que mostra a mensagem com `session('sucesso')` -> HTML 200. Do clique em Enviar até a mensagem aparecer foram 2 requisições (o POST e o GET depois do redirect), ou 3 se contar o carregamento inicial do formulário.

d) Para evitar que o formulário seja reenviado sem querer (padrão Post/Redirect/Get). Se o `store()` devolvesse a view direto, a página que está na tela seria a resposta de um POST, e ao apertar F5 o navegador perguntaria se quer reenviar o formulário e, se o usuário confirmasse, enviaria os mesmos dados de novo, duplicando a inscrição. Com o redirect, a página atual passa a ser um GET de `/inscricao`, e o F5 só recarrega o formulário.


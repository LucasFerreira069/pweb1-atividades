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


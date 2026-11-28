# Diário do LLM (R09)

LLM(s) usado(s): Claude (Anthropic)

Classificação:
- **A** Funcionou de primeira
- **B** Funcionou com ajuste (diga o que corrigiu)
- **C** Não funcionou (cole o erro)
- **D** Inventou algo (arquivo, método, comando ou versão que não existe)

---

## Interação 1

- **Item:** R01
- **LLM:** Claude
- **Prompt:**
  > por que deu este erro ? (print do terminal com `composer create-project laravel/laravel sabado-letivo` e a mensagem "Project directory ... is not empty")
- **Resumo da resposta:** Explicou que o `create-project` só funciona em pasta vazia ou inexistente, e a pasta `sabado-letivo` já tinha os arquivos da atividade. Sugeriu criar o projeto com outro nome ou mover os arquivos antes de criar na pasta atual.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** A explicação estava correta e o comando sugerido funcionou sem mudanças.
- **O que aprendi:** O Composer não cria projeto em pasta com arquivos. Convém criar o projeto primeiro e copiar os arquivos do modelo depois.

## Interação 2

- **Item:** R01 (repetido no R10)
- **LLM:** Claude
- **Prompt:**
  > php artisan serve — Could not open input file: artisan o que é este erro agora ?
  > (depois, o mesmo erro com `php artisan route:list --except-vendor`)
- **Resumo da resposta:** O comando precisa rodar dentro da pasta do projeto Laravel, onde fica o arquivo `artisan`. Eu estava em `pweb1-atividades`. Mandou entrar na pasta e conferir com `dir`.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** Dei `cd sabado-letivo` e o comando funcionou.
- **O que aprendi:** Antes de rodar `php artisan`, confirmar a pasta atual. O `artisan` só existe na raiz do projeto Laravel.

## Interação 3

- **Item:** R01
- **LLM:** Claude
- **Prompt:**
  > quero fazer um commit somente com os arquivos que estão na pasta sabado letivo como faço ?
- **Resumo da resposta:** `git add sabado-letivo/`, depois commit e push. Se houver outros arquivos já adicionados, usar `git restore --staged .` antes. Conferir com `git status`.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** Usei sem mudar nada.
- **O que aprendi:** Dá para limitar o `git add` a uma pasta, e o `git status` mostra o que vai entrar no commit.

## Interação 4

- **Item:** R02
- **LLM:** Claude
- **Prompt:**
  > o que é o tinker e para que serve
- **Resumo da resposta:** O Tinker é o console interativo do Laravel (`php artisan tinker`). Executa PHP com acesso ao autoload, models e banco, sem criar rota ou view. Serve para testar classes, queries e depurar.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** A explicação bateu com o que o enunciado diz sobre o tinker. Usei para testar as classes do domínio.
- **O que aprendi:** Com o tinker dá para testar as classes de `app/Domain` direto, sem `require`, e ver as exceções na hora.

## Interação 5

- **Item:** R03
- **LLM:** Claude
- **Prompt:**
  > quero que me der dicas para fazer a questão 3
  > quero que me dê apenas dicas não o codigo completo
- **Resumo da resposta:** Na primeira resposta veio o código completo das rotas com o tema 01 (Feira). Na segunda, só dicas adaptadas ao tema Academia: `response()` com status 503, `Route::redirect` para o 302, `whereNumber`, `use` no topo e fallback por último.
- **Classificação:** B
- **O que aconteceu / o que corrigi:** A primeira resposta usava o tema errado e o código completo que eu não tinha pedido. Precisei repetir o pedido dizendo meu tema e que queria só dicas. Depois adaptei tudo para `Plano`.
- **O que aprendi:** Dizer o tema e o formato desejado (dicas ou código) logo no primeiro prompt evita retrabalho.

## Interação 6

- **Item:** R08
- **LLM:** Claude
- **Prompt:**
  > quero que me ajude com a questão 8, por que ela precisa de varias partes em conjunto para funcionar, me diga quais os arquivos que devo mexer e me ajude com o codigo de cada um
- **Resumo da resposta:** Listou os cinco arquivos (web.php, controller, view create, layout, menu) e deu o código de cada um: rotas `planos.create` e `planos.store`, `create()` e `store()` com validate, try/catch e `session()->push`, formulário com `@csrf`, `old()` e `@error`, mensagem de sucesso no layout.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** Ele me mandou o codigo dos cinco arquivos e disse onde colocar cada arquivo, testei e deu certo, mas teve um conteúdo duplicado no layout, ficou o nome da academia duplicado e tema também.
- **O que aprendi:** Aprendi que um erro qualquer ponto quebra o resto por isso pedi ao claude para criar os arquivos.

## Interação 7

- **Item:** R02
- **LLM:** Claude
- **Prompt:**
  > este é meu plano.php ele está ok ou tem como melhorar ele (colei a classe `Plano`)
- **Resumo da resposta:** Disse que a classe atendia todos os requisitos do R02. Sugeriu proteger o total com `max($total, 0)`, testar `paraArray()` de cada filha no tinker e descrever o método polimórfico de cada filha na tabela do README.
- **Classificação:** A
- **O que aconteceu / o que corrigi:**  Fiz as alterações que ele mandou para proteger o total, com isso o codigo ficou mais seguro.

- **O que aprendi:** O `paraArray()` chama métodos das filhas, então um erro em uma filha quebra o JSON do R07. Vale testar cada filha no tinker.

---

## Tarefa obrigatória 1: casos de teste da minha regra

**Prompt usado:**
> Sugira 5 casos de teste para esta classe PHP, com entrada e resultado esperado. (colei a classe `Plano` e a filha `PlanoMensal`)

| Nº | Entrada (o que criei/chamei no tinker) | Resultado que o LLM esperava | Resultado real | Acertou? |
|---|---|---|---|---|
| 1 | `new PlanoMensal(120.0)` e `calcularMensalidade()` | 120.0 | 120.0 | Sim |
| 2 | `new PlanoMensal(0)` | InvalidArgumentException "O valor base deve ser maior que zero." | InvalidArgumentException "O valor base deve ser maior que zero." | Sim |
| 3 | `new PlanoMensal(-50)` | InvalidArgumentException | InvalidArgumentException "O valor base deve ser maior que zero." | Sim |
| 4 | `new PlanoTrimestral(150.0)` e `calcularMensalidade()` | 135.0 (10% de desconto) | 135.0 | Sim |
| 5 | `new PlanoAnual(100.0)` e `calcularTotal()` | 960.0 (80 x 12, matrícula isenta) | 960.0 | Sim |
| 6 (meu) | `new PlanoMensal(0.001)`: `calcularMensalidade()` e `calcularTotal()` | — | mensalidade 0.0 e total 50.0 | — |

**Saída do tinker:**
```
> (new App\Domain\Academia\PlanoMensal(120.0))->calcularMensalida
de();                                                            

= 120.0

> new App\Domain\Academia\PlanoMensal(0);                        

   InvalidArgumentException  O valor base deve ser maior que zero.

> new App\Domain\Academia\PlanoMensal(-50);                      

   InvalidArgumentException  O valor base deve ser maior que zero.

> (new App\Domain\Academia\PlanoTrimestral(150.0))->calcularMensa
lidade();                                                        

= 135.0

> (new App\Domain\Academia\PlanoAnual(100.0))->calcularTotal();  

= 960.0

> (new App\Domain\Academia\PlanoMensal(0.001))->calcularMensalida
de();                                                            

= 0.0

> (new App\Domain\Academia\PlanoMensal(0.001))->calcularTotal(); 

= 50.0
```

## Tarefa obrigatória 2: verificação de uma explicação

- **Pergunta feita ao LLM:** Qual a diferença entre `abort(404)` e `Route::fallback`?
- **Resumo da explicação do LLM:** O `abort(404)` é chamado dentro do controller quando a rota casou mas o recurso não existe (ex.: `/planos/99`), e gera a página 404 padrão do Laravel. O `Route::fallback` só roda quando nenhuma rota casa com o endereço (ex.: `/qualquer-coisa`), e permite devolver uma página 404 própria, com o layout do sistema.
- **Trecho da documentação oficial (com o link):**
  - Rotas (https://laravel.com/docs/routing#fallback-routes): "Using the `Route::fallback` method, you may define a route that will be executed when no other route matches the incoming request. Typically, unhandled requests will automatically render a "404" page via your application's exception handler."
  
  - Erros (https://laravel.com/framework/docs/errors#http-exceptions): "In order to generate such a response from anywhere in your application, you may use the `abort` helper: `abort(404);`"

- **Veredito:** incompleta — **por quê:** a explicação está correta (a documentação confirma que o fallback só roda quando nenhuma outra rota casa, e que o `abort` pode ser chamado de qualquer lugar da aplicação), mas não disse duas coisas que a documentação traz: o fallback passa pelo grupo de middleware `web`, e é possível personalizar a página de qualquer 404 criando `resources/views/errors/404.blade.php`, o que cobriria tanto o `abort(404)` quanto os endereços inexistentes.

---

## Resumo

| Classificação | Quantidade |
|---|---|
| A. Funcionou de primeira | 5 |
| B. Funcionou com ajuste | 2 |
| C. Não funcionou | 0 |
| D. Inventou algo | 0 |
| **Total** | 7 |

**Conclusão (3 a 5 linhas): quando o LLM ajudou e quando atrapalhou?**
O LLM ajudou mais nos erros de terminal (composer, artisan) e em dúvidas de conceito (tinker, git), onde a resposta era curta e fácil de conferir. Atrapalhou quando o prompt foi vago: sem dizer o tema e o formato, veio código do tema errado e completo demais. No R08, que tem várias partes, o código precisou de adaptação aos nomes das minhas classes. Concluí que o LLM funciona melhor com prompts específicos, e que devo testar cada resposta antes de confiar.
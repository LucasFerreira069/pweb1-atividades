# Sábado letivo (28/11/2026): do PHP ao Laravel com apoio de LLM

**Aluno(a):** Lucas Ferreira Da Silva Filho
**Tema:** 07 - Academia

**Problema que o sistema resolve:** Esse sistema resolve a bagunça de controlar uma academia no papel ou na planilha: ele calcula certinho a mensalidade de cada plano e não deixa cadastrar aluno repetido nem treino batendo no mesmo dia

**Versão do Laravel:** Laravel Framework 13.44.1

## Como rodar

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Classes do domínio (R02)

Pasta: `app/Domain/Academia`

| Classe | Mãe ou filha | O que o método polimórfico faz nela |
|---|---|---|
| Plano | mãe (abstrata) | declara `calcularMensalidade`, sem implementar |
| PlanoMensal | filha | mensalidade igual ao valor base, sem desconto (matrícula R$ 50) |
| PlanoTrimestral | filha | valor base com 10% de desconto (3 meses, matrícula R$ 25) |
| PlanoAnual | filha | valor base com 20% de desconto (12 meses, matrícula isenta) |

## Rotas (R10)

| Verbo | Endereço | Nome | Quem atende |
|---|---|---|---|
| GET | / | inicio | closure + view inicio |
| | | | |

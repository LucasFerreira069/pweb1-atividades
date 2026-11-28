<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') - Academia Força Total</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f4f4f5; color: #18181b; }
        nav { background: #18181b; padding: 12px 24px; }
        nav a { color: #fff; text-decoration: none; margin-right: 20px; font-weight: 600; }
        nav a:hover { color: #f97316; }
        main { max-width: 800px; margin: 24px auto; padding: 0 24px; }
        footer { text-align: center; padding: 24px; color: #71717a; font-size: 14px; }
    </style>
</head>
<body>
     @include('partials.menu')

    <main>
        @if (session('sucesso'))
            <p style="background:#dcfce7; padding:10px; border-radius:6px;">{{ session('sucesso') }}</p>
        @endif

        @yield('conteudo')
    </main>

    <footer>Academia Força Total &middot; Lucas Ferreira da Silva Filho</footer>
</body>
</html>
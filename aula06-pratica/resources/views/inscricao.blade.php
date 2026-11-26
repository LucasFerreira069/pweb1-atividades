@extends('layouts.app')

@section('titulo', 'Inscrição')

@section('conteudo')
    <h1>Inscrição de produtores</h1>

    @if (session('sucesso'))
        <p style="color: green;">{{ session('sucesso') }}</p>
    @endif

    <form method="POST" action="{{ route('inscricao.store') }}">
        @csrf

        <p>
            <label for="nome">Nome</label><br>
            <input type="text" id="nome" name="nome" value="{{ old('nome') }}">
            @error('nome')
                <br><small style="color: red;">{{ $message }}</small>
            @enderror
        </p>

        <p>
            <label for="email">E-mail</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
            @error('email')
                <br><small style="color: red;">{{ $message }}</small>
            @enderror
        </p>

        <p>
            <label for="produto">Produto</label><br>
            <input type="text" id="produto" name="produto" value="{{ old('produto') }}">
            @error('produto')
                <br><small style="color: red;">{{ $message }}</small>
            @enderror
        </p>

        <p>
            <label for="quantidade">Quantidade</label><br>
            <input type="number" id="quantidade" name="quantidade" value="{{ old('quantidade') }}">
            @error('quantidade')
                <br><small style="color: red;">{{ $message }}</small>
            @enderror
        </p>

        <p>
            <label for="telefone">Telefone (11 dígitos, opcional)</label><br>
            <input type="text" id="telefone" name="telefone" value="{{ old('telefone') }}">
            @error('telefone')
                <br><small style="color: red;">{{ $message }}</small>
            @enderror
        </p>

        <button type="submit">Enviar</button>
    </form>
@endsection
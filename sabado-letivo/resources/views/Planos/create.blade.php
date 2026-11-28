@extends('layouts.app')

@section('titulo', 'Cadastrar plano')

@section('conteudo')
    <h1>Cadastrar plano</h1>

    <form method="POST" action="{{ route('planos.store') }}">
        @csrf

        <p>Tipo:
            <select name="tipo">
                <option value="mensal" @selected(old('tipo') === 'mensal')>Mensal</option>
                <option value="trimestral" @selected(old('tipo') === 'trimestral')>Trimestral</option>
                <option value="anual" @selected(old('tipo') === 'anual')>Anual</option>
            </select>
        </p>
        @error('tipo') <small>{{ $message }}</small> @enderror

        <p>Valor base (R$): <input name="valor" value="{{ old('valor') }}"></p>
        @error('valor') <small>{{ $message }}</small> @enderror

        <p><button>Cadastrar</button></p>
    </form>
@endsection
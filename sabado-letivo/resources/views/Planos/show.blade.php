@extends('layouts.app')

@section('titulo', $plano->getNome())

@section('conteudo')
    <h1>{{ $plano->getNome() }}</h1>
    <ul>
        <li>Tipo: {{ $plano->tipo() }}</li>
        <li>Valor base: R$ {{ number_format($plano->getValorBase(), 2, ',', '.') }}</li>
        <li>Mensalidade: R$ {{ number_format($plano->calcularMensalidade(), 2, ',', '.') }}</li>
        <li>Duração do plano: {{ $plano->duracaoMeses() }} mês(es)</li>
        <li>Taxa de matrícula: R$ {{ number_format($plano->taxaMatricula(), 2, ',', '.') }}</li>
        <li>Total do plano: R$ {{ number_format($plano->calcularTotal(), 2, ',', '.') }}</li>
    </ul>

    <h2>Quanto custaria por período</h2>
    <ul>
        @foreach ([1, 6, 12] as $meses)
            <li>
                {{ $meses }} mês(es): R$
                {{ number_format($plano->calcularMensalidade() * $meses + $plano->taxaMatricula(), 2, ',', '.') }}
            </li>
        @endforeach
    </ul>

    <p><a href="{{ route('planos.index') }}">Voltar para a lista</a></p>
@endsection
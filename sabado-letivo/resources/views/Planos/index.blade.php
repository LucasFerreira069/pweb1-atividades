@extends('layouts.app')

@section('titulo', 'Planos')

@section('conteudo')
    <h1>Planos da academia</h1>
    <ul>
        @forelse ($planos as $indice => $plano)
            <li>
                <a href="{{ route('planos.show', $indice) }}">{{ $plano->getNome() }}</a>
                ({{ $plano->tipo() }}):
                mensalidade de R$ {{ number_format($plano->calcularMensalidade(), 2, ',', '.') }},
                total de R$ {{ number_format($plano->calcularTotal(), 2, ',', '.') }}
                em {{ $plano->duracaoMeses() }} mês(es)
            </li>
        @empty
            <li>Nenhum plano cadastrado.</li>
        @endforelse
    </ul>
@endsection
@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')
    <h1>{{ $titulo }}</h1>
    <p>{{ $texto }}</p>
@endsection
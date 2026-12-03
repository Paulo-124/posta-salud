@extends('layouts.app')

@section('titulo', 'Editar usuario')

@section('contenido')
    <h1>Editar usuario</h1>

    <p>Modifica los datos de la cuenta de {{ $usuario->name }}.</p>

    <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
        @csrf
        @method('PUT')

        @include('usuarios._form')
    </form>

    <p>
        <a href="{{ route('usuarios.index') }}">
            Volver a usuarios
        </a>
    </p>
@endsection
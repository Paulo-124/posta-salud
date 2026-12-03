@extends('layouts.app')

@section('titulo', 'Nuevo usuario')

@section('contenido')
    <h1>Registrar usuario</h1>

    <p>Completa los datos para crear una cuenta en el sistema.</p>

    <form method="POST" action="{{ route('usuarios.store') }}">
        @csrf

        @include('usuarios._form')

    </form>

    <p>
        <a href="{{ route('usuarios.index') }}">
            Volver a usuarios
        </a>
    </p>
@endsection
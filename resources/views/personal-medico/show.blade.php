
@extends('layouts.app')

@section('titulo', $medico->apellidos . ', ' . $medico->nombres)

@section('contenido')
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h1>{{ $medico->apellidos }}, {{ $medico->nombres }}</h1>

        <div class="acciones">
            <a href="{{ route('personal-medico.edit', $medico) }}" role="button">Editar datos</a>

            <form method="POST" action="{{ route('personal-medico.estado', $medico) }}" style="margin: 0;">
                @csrf
                @method('PATCH')
                <button type="submit" class="outline {{ $medico->activo ? 'contrast' : '' }}">
                    {{ $medico->activo ? 'Desactivar' : 'Reactivar' }}
                </button>
            </form>

            <a href="{{ route('personal-medico.index') }}" role="button" class="secondary">Volver</a>
        </div>
    </div>

    <article>
        <p><strong>Estado:</strong> <x-estado :activo="$medico->activo" /></p>
        <p><strong>Especialidad:</strong> {{ $medico->especialidad }}</p>
        <p><strong>Colegiatura:</strong> {{ $medico->colegiatura }}</p>
        <p><strong>DNI:</strong> {{ $medico->dni }}</p>
        <p><strong>Total de citas registradas:</strong> {{ $medico->citas_count }}</p>

        <p><strong>Cuenta de usuario:</strong>
            @if ($medico->user)
                {{ $medico->user->name }} ({{ $medico->user->email }})
            @else
                Sin cuenta vinculada
            @endif
        </p>
    </article>

    <h2>Próximas citas</h2>

    @if ($proximasCitas->isEmpty())
        <article>
            Este profesional no tiene citas pendientes o confirmadas próximas.
        </article>
    @else
        <table>
            <thead>
                <tr>
                    <th>Fecha y hora</th>
                    <th>Paciente</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($proximasCitas as $cita)
                    <tr>
                        <td>{{ $cita->fecha_hora->format('d/m/Y H:i') }}</td>
                        <td>{{ $cita->paciente->apellidos }}, {{ $cita->paciente->nombres }}</td>
                        <td>{{ $cita->motivo }}</td>
                        <td>{{ ucfirst($cita->estado) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection

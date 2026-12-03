<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') | Posta de Salud</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">

    <style>
        .aviso-ok {
            border-left: 6px solid #2f7d52;
        }

        .aviso-error {
            border-left: 6px solid #b3261e;
        }

        .aviso-advertencia {
            border-left: 6px solid #b7791f;
        }

        .acciones {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .estado-activo {
            background: #e6f2ea;
            color: #2f7d52;
        }

        .estado-inactivo {
            background: #f6e3e3;
            color: #b3261e;
        }

        nav form {
            margin: 0;
        }

        nav button {
            margin: 0;
            padding: .35rem .9rem;
        }
    </style>
</head>

<body>


    <header class="container">
        <nav>
            <ul>
                <li><strong>Posta de Salud Comunitaria</strong></li>
            </ul>

            <ul>
                <li><a href="{{ route('inicio') }}">Inicio</a></li>

                @auth
                <li><a href="{{ route('pacientes.index') }}">Pacientes</a></li>
                @if (auth()->user()->tieneRol('administrador'))
                <li><a href="{{ route('personal-medico.index') }}">Personal médico</a></li>
                <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
                @endif
                <li><a href="#">Citas</a></li>
                <li><a href="#">Atenciones</a></li>

                <li>
                    <small>
                        {{ auth()->user()->name }}
                        ({{ auth()->user()->nombreRol() }})
                    </small>
                </li>

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="secondary">
                            Cerrar sesión
                        </button>
                    </form>
                </li>
                @else
                <li>
                    <a href="{{ route('login') }}">Iniciar sesión</a>
                </li>
                @endauth
            </ul>
        </nav>
    </header>


    <main class="container">

        @if (session('ok'))
        <article class="aviso-ok">
            {{ session('ok') }}
        </article>
        @endif

        @if (session('error'))
        <article class="aviso-error">
            {{ session('error') }}
        </article>
        @endif

        @if (session('advertencia'))
        <article class="aviso-advertencia">
            {{ session('advertencia') }}
        </article>
        @endif

        @yield('contenido')

    </main>

    <footer class="container">
        <small>Sistema Web de la Posta de Salud Comunitaria</small>
    </footer>

</body>

</html>
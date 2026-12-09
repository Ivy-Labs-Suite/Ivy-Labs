<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ivy Labs</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:600|figtree:400,600" rel="stylesheet">

    <style>
        :root {
            --fondo: #081230;
            --fondo-brillo: #14307a;
            --azulejo: #8fa8dc;
            --oro: #e8a91e;
            --oro-hover: #f2bb3f;
            --texto: #f4f6fc;
            --texto-suave: #b9c4e2;
        }

        * { box-sizing: border-box; margin: 0; }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
            font-family: 'Figtree', system-ui, sans-serif;
            color: var(--texto);
            background:
                radial-gradient(ellipse 60% 50% at 50% 38%, var(--fondo-brillo) 0%, transparent 70%),
                var(--fondo);
        }

        main {
            width: 100%;
            max-width: 26rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .logo {
            width: min(15rem, 62vw);
            height: auto;
            filter: drop-shadow(0 1.5rem 2.5rem rgba(0, 0, 0, .45));
            animation: aparecer 900ms ease-out both;
        }

        h1 {
            margin-top: 2.25rem;
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: clamp(2.5rem, 9vw, 3.25rem);
            line-height: 1.1;
            letter-spacing: .01em;
        }

        .eslogan {
            margin-top: .75rem;
            font-size: 1.125rem;
            line-height: 1.5;
            color: var(--texto-suave);
        }

        .acciones {
            margin-top: 2.5rem;
            width: 100%;
            display: flex;
            gap: .875rem;
        }

        .boton {
            flex: 1;
            padding: .85rem 1.25rem;
            border-radius: .75rem;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: background-color .2s, border-color .2s, color .2s;
        }

        .boton:focus-visible {
            outline: 3px solid var(--texto);
            outline-offset: 3px;
        }

        .boton-primario {
            background: var(--oro);
            color: var(--fondo);
            border: 2px solid var(--oro);
        }
        .boton-primario:hover { background: var(--oro-hover); border-color: var(--oro-hover); }

        .boton-secundario {
            color: var(--texto);
            border: 2px solid var(--azulejo);
        }
        .boton-secundario:hover { border-color: var(--texto); background: rgba(255, 255, 255, .06); }

        @keyframes aparecer {
            from { opacity: 0; transform: translateY(.75rem) scale(.97); }
            to   { opacity: 1; transform: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            .logo { animation: none; }
            .boton { transition: none; }
        }

        @media (max-width: 24rem) {
            .acciones { flex-direction: column; }
        }
    </style>
</head>
<body>
    <main>
        <img class="logo" src="{{ asset('images/logo.png') }}" alt="Logo de Ivy Labs">

        <h1>Ivy Labs</h1>
        <p class="eslogan">Let's make it bloom.</p>

        <nav class="acciones" aria-label="Acceso">
            @auth
                <a href="{{ url('/dashboard') }}" class="boton boton-primario">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="boton boton-primario">Log in</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="boton boton-secundario">Register</a>
                @endif
            @endauth
        </nav>
    </main>
</body>
</html>

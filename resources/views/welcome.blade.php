<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    
    <title>Bienvenido - Mi Biblioteca</title>
</head>

<body>
    <img src="{{ asset('images/baltazar.png') }}" alt="Isaac B Baltazar" class="baltazar-n">

    <nav class="buttons-xd">
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}">
                    <button class="classic-button">Dashboard</button>
                </a>
            @else
                <a href="{{ url('/google-auth/redirect') }}">
                    <button class="google-button">
                        Login with 
                        <iconify-icon icon="logos:google" width="80"></iconify-icon>
                    </button>
                </a>

                <a href="{{ route('login') }}">
                    <button class="classic-button">Login</button>
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}">
                        <button class="classic-button">Sign Up</button>
                    </a>
                @endif
            @endauth
        @endif
    </nav>

    <div class="texto-1">
        <h1>Bienvenido a mi biblioteca</h1>
        <p>Bienvenido a mi proyecto de biblioteca virtual sin fines de lucro, deslindándome de todo mal uso que se le pueda dar a esto.</p>
    </div>

</body>
</html>
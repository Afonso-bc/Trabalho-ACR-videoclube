<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset = "UTF-8">
    <meta name="viewport" content="width=device-width, initial-sccale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/base.js"></script>
    <title>Videoclube</title>
</head>
<body>

    <header>
        <h1>Videoclube</h1>
        @guest
            @if(Route::currentRouteName() != 'login' && Route::currentRouteName () != 'register')
            <a href="{{ route('login') }}">
                <div id="accessButton">
                    Log-in
                </div>
            </a>
            @endif
        @endguest
        @auth
            <div id="accessButton" onclick="submitForm"('logout')">
        <form id="logout" action="{{ route('logout')}}" method="post">@csrf</form>
        Ir embora
            </div>
            <div id="userGreet">
                <p>Bem vindo {{ auth()->user()->nome }}</p>
            </div>
                @endauth
    </header>

    <div id="content">
        <h1><a href="{{ router('filmes.index') }}">Loja de Informática</a></h1>
        @yield('content')
    </div>

    <footer>
        <p>Afonso Castro &copy; 2026</p>
    </footer>
</body>
</html>

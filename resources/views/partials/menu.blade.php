<header>
    <nav>
        <a href="{{ route('welcome') }}"> {{ config('app.name') }}</a>
        <ul>
            <li><a href="{{ route('welcome') }}" @class(['ativo' => request()->routeIs('welcome')])>Início</a></li>
            <li><a href="{{ route('animals.index') }}" @class(['ativo' => request()->routeIs('animals.*')])>Animais</a></li>
        </ul>
    </nav>
</header>
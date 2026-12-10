<header>
    <nav>
        <a href="{{ route('welcome') }}"> {{ config('app.name') }}</a>
        <ul>
            <li><a href="{{ route('animals.index') }}" @class(['ativo' => request()->routeIs('animals.*')])>Animals</a></li>
            <li><a href="{{ route('shelters.index') }}" @class(['ativo' => request()->routeIs('shelters.*')])>Shelters</a></li>
        </ul>
    </nav>
</header>
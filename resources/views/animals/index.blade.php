<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>Animais para adoção</h1>
<nav>
    <a href="{{ route('animals.index') }}" @class(['ativo' => ! $species])>Todas</a>
    @foreach ($species_type as $e)
        <a href="{{ route('animals.index', ['species' => $e]) }}" @class(['ativo' => $e === $species])>{{ $e }}</a>
    @endforeach
</nav>

 <div>
    @forelse ($animals as $animal)
        <article>
        <span>{{ $animal->specie }}</span>
        <h3><a href="{{ route('animals.show', $animal) }}">{{ $animal->name }}</a></h3>
        <p class="meta">
            {{ $animal->race ?? 'Not defined' }} ·
            {{ $animal->sex === 'M' ? 'Male' : 'Female' }} ·
            {{ $animal->age??'Age not specified' }}

        </p>
    @if ($animal->adotado)
        <p>This baby has met his family</p>
    @endif

</article>
    @empty
        <p>Não há animais para a espécie «{{ $species }}».</p>
    @endforelse
</div>
    
</body>
</html>
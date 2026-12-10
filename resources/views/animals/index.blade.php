@extends ('layouts.app')
@section ('title', 'Animals')
@section ('content')
<h1>Animais para adoção</h1>
<nav>
    <a href="{{ route('animals.index') }}" @class(['ativo' => ! $species])>All</a>
    @foreach ($species_type as $e)
        <a href="{{ route('animals.index', ['species' => $e]) }}" @class(['ativo' => $e === $species])>{{ $e }}</a>
    @endforeach
</nav>

 <div>
    @forelse ($animals as $animal)
        <article>
        <span>{{ $animal->specie }}</span>
        <h3><a href="{{ route('animals.show', $animal) }}">{{ $animal->name }}</a></h3>
        <p>
            {{ $animal->race ?? 'Not defined' }} ·
            {{ $animal->sex === 'M' ? 'Male' : 'Female' }} ·
            {{ $animal->age??'Age not specified' }}

        </p>
        @if ($animal->adopted)
            <p>This baby has met his family</p>
        @else
            <p>This baby is available for adoption</p>
        @endif
        </article>
    @empty
        <p>Não há animais para a espécie «{{ $species }}».</p>
    @endforelse
</div>
@endsection
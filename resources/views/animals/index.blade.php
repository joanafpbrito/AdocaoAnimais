@extends ('layouts.app')
@section ('title', 'Animals')
@section ('content')

<h1>Animals</h1>
<nav>
    <a href="{{ route('animals.index') }}" @class(['ativo' => ! $species])>All</a>
    @foreach ($species_type as $e)
        <a href="{{ route('animals.index', ['species' => $e]) }}" @class(['ativo' => $e === $species])>{{ $e }}</a>
    @endforeach
</nav>

<div class="grid">
    @forelse ($animals as $animal)
        <x-card-animalsId :animal="$animal" />
    @empty 
        <x-card-alert type="warning">
            <p>There are no animals for the species «{{ $species }}».</p> 
        </x-card-alert>
    @endforelse
</div>

@endsection
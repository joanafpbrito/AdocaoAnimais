@extends ('layouts.app')
@section ('title', 'Animals')
@section ('content')

<h1>Animals</h1>
<nav>
    <form action="{{ route('animals.index') }}" method="GET">
        <select name="species" id="species" onchange="this.form.submit()">
            <option value="">All</option>
            @foreach ($species_type as $e)
                <option value="{{ $e }}" @selected($e === $species)>
                    {{ $e }}
                </option>
            @endforeach
        </select>
    </form>
</nav>

<div class="grid">
    @forelse ($animals as $animal)
        <x-card-animalsId :animal="$animal" />
    @empty 
        <x-card-alert type="warning">
            There are no animals for the species «{{ $species }}».
        </x-card-alert>
    @endforelse
</div>

@endsection
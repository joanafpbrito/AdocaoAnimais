@props(['animal', 'detailed' => false])

<article class="{{ $detailed ? '' : 'card-grid'}}">
    <h3>
        @if ($detailed)
            {{ $animal->name }}
        @else
            <a href="{{ route('animals.show', $animal) }}">{{ $animal->name }}</a>
        @endif
    </h3>
    <p>{{ $animal->species }}</p>
    <p>{{ $animal->race ?? 'Not defined' }}</p>
    @if ($detailed)
    <p>{{ $animal->gender === 'M' ? 'Male' : 'Female' }}</p>
    @endif
    <p>{{ $animal->age !== null ? $animal->age . ' years old' : 'Age not specified' }}</p>
    @if ($detailed)
    <p>{{ $animal->adopted ? 'This baby has met his family' : 'This baby is available for adoption' }}</p>
    @endif

    @if ($detailed)
        <p>{{ $animal->description ?? 'No description available.' }}</p>

        @if ($animal->shelter)
            <p>
                Shelter:
                <a href="{{ route('shelters.show', $animal->shelter) }}">{{ $animal->shelter->name }}</a>
            </p>
        @else
            <x-card-alert type="warning">
                Shelter not specified.
            </x-card-alert>
        @endif
    @endif
</article>
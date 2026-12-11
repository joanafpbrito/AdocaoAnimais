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
    <p>{{ $animal->gender_label}}</p>
    @endif
    <p>{{ $animal->age_label}}</p>
    @if ($detailed)
    <p>{{ $animal->adoption_status_label}}</p>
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
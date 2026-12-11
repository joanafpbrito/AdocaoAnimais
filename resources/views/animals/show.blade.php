@extends ('layouts.app')
@section ('title', 'Animal Details')
@section ('content')
 <div>
    <p><a href="{{ route('animals.index') }}">Back to Animals</a></p>
    <article>
        <h3>{{ $animal->name }}</h3>
        <p>{{ $animal->species }}</p>
        <p>{{ $animal->age }} years old</p>
        <p>{{ $animal->race }}</p>
        <p>{{ $animal->gender === 'M' ? 'Male' : 'Female' }}</p>
        <p>{{ $animal->description }}</p>
        <a href="{{ route('shelters.show', $animal->shelter) }}">{{ $animal->shelter->name }}</a>
    </article>
</div>
@endsection
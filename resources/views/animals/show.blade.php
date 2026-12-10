@extends ('layouts.app')
@section ('title', 'Animal Details')
@section ('content')
 <div>
    <article>
        <p><a href="{{ route('animals.index') }}">Back to Animals</a></p>
        <h3>{{ $animal->name }}</h3>
        <p>{{ $animal->species }}</p>
        <p>{{ $animal->age }}</p>
        <p>{{ $animal->race }}</p>
        <p>{{ $animal->gender }}</p>
        <p>{{ $animal->description }}</p>
        <a href="{{ route('shelters.show', $animal->shelter) }}">{{ $animal->shelter->name }}</a>
    </article>
</div>
@endsection
@extends ('layouts.app')
@section ('title', 'Welcome')
@section ('content')
<div>
    <h1>{{ config('app.name') }}</h1>
    <button><a href="{{ route('animals.index') }}">Animals</a></button>
    <button><a href="{{ route('shelters.index') }}">Shelters</a></button>
</div>

<x-card-alert type="info">
    This card is type info.
</x-card-alert>

<x-card-alert type="warning">
    This card is type warning.
</x-card-alert>

<x-card-alert type="error">
    This card is type error.
</x-card-alert>

<div>
    @include('partials.project')
</div>
@endsection
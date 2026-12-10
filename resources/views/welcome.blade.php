@extends ('layouts.app')
@section ('title', 'Welcome')
@section ('content')
<div>
    <h1>{{ config('app.name') }}</h1>
    <button><a href="{{ route('animals.index') }}">Animals</a></button>
    <button><a href="{{ route('shelters.index') }}">Shelters</a></button>
</div>
@endsection
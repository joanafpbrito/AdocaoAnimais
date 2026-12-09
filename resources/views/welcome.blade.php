@extends ('layouts.app')
@section ('title', 'Welcome')
@section ('content')
<div>
    <h1>{{ config('app.name') }}</h1>
    <button><a href="{{ route('animals.index') }}">Animais para adoção</a></button>
</div>
@endsection
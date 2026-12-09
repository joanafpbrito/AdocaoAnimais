@extends ('layouts.app')
@section ('title', 'Page Not Found')
@section ('content')
<h1>404 - Página não encontrada</h1>
<p>Get back where we started.</p>
<a href="{{ route('welcome') }}">Home</a>
@endsection
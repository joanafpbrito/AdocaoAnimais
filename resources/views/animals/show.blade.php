@extends ('layouts.app')
@section ('title', 'Animal Details')
@section ('content')
<div>
    <x-card-animalsId :animal="$animal" detailed />
</div>
<div>
    <p><a href="{{ route('animals.index') }}">Back to Animals</a></p>
</div>
@endsection
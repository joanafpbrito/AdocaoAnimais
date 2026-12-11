@extends ('layouts.app')
@section ('title', 'Animal Details')
@section ('content')
 <div>
    <p><a href="{{ route('animals.index') }}">Back to Animals</a></p>
    <x-card-animalsId :animal="$animal" detailed />
</div>
@endsection
@extends ('layouts.app')
@section ('title', $shelter['name'])
@section ('content')
 <div>
    <article>
        <p><a href="{{ route('shelters.index') }}">Back to Shelters</a></p>
        <h3>{{ $shelter->name }}</h3>
        <p>{{ $shelter->address??'Address not specified' }}</p>
        <p>{{ $shelter->zip_code??'' }}</p>
        <p>{{ $shelter->city??'' }}</p>
        <p>{{ $shelter->phone??'Phone not specified' }}</p>
        <p>{{ $shelter->email??'Email not specified' }}</p>
    </article>
</div>
@endsection
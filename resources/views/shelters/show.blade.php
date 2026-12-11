@extends('layouts.app')
@section('title', $shelter->name)
@section('content')
<div>
    <a href="{{ route('shelters.index') }}">Back to shelters</a>
    <x-card-sheltersId :shelter="$shelter" detailed/>
    <hr>
    <section>
        <h2>Our Animals</h2>
        @forelse ($shelter->animals as $animal)
            <x-card-animalsId :animal="$animal" />
        @empty
            <x-card-alert type="warning">
                <p>There are no animals registered in this shelter.</p> 
            </x-card-alert>
        @endforelse
    </section>
</div>
@endsection
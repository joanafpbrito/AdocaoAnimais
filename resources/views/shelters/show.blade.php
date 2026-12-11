@extends('layouts.app')
@section('title', $shelter->name)
@section('content')
    <h1>{{ $shelter->name }}</h1>
    <section>
        <h2>Contact Information</h2>
        <p><strong>Address:</strong>{{ $shelter->address }}</p>
        <p><strong>City:</strong>{{ $shelter->city ?? 'City not specified' }}</p>
        <p><strong>Phone:</strong>{{ $shelter->phone ?? 'Phone not specified' }}</p>
        <p><strong>Email:</strong>{{ $shelter->email ?? 'Email not specified' }}</p>
    </section>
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
    <a href="{{ route('shelters.index') }}">Back to shelters</a>
@endsection
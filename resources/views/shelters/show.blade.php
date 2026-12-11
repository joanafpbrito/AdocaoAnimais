@extends('layouts.app')
@section('title', $shelter->name)
@section('content')
<div>
    <h1> {{ $shelter->name}}</h1>
</div>
<div>
    <x-card-sheltersId :shelter="$shelter" detailed/>
    <hr>
    <section>
        <h2>Our Animals</h2>
            <div class="grid">
                @forelse ($shelter->animals as $animal)
                    <x-card-animalsId :animal="$animal" />
                @empty
                    <x-card-alert type="warning">
                        There are no animals registered in this shelter.
                    </x-card-alert>
                @endforelse
            </div>
    </section>
</div>
<div>
    <a href="{{ route('shelters.index') }}">Back to shelters</a>
</div>
@endsection
@extends ('layouts.app')
@section ('title', 'Shelters')
@section ('content')
<h1>Shelters</h1>
 <div class="grid">
    @forelse ($shelters as $shelter)
        <x-card-sheltersId :shelter="$shelter"/>
    @empty
    <x-card-alert type="warning">
        <p> There are no shelters registered. </p>
    </x-card-alert>
    @endforelse
</div>
@endsection
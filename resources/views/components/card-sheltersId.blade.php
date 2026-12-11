@props(['shelter', 'detailed' => false])

<article class="{{ $detailed ? '' : 'card-grid'}}">
    <h3>
         @if ($detailed)
            {{ $shelter->name }}
         @else
            <a href="{{ route('shelters.show', $shelter) }}">{{ $shelter->name }}</a>
        @endif
    </h3>
    @if ($detailed)
        <p><strong>Address:</strong></p>
        <p>{{ $shelter->address }}</p>
        <p>{{ $shelter->zip_code ?? 'Zip Code not specified' }}</p>
    @endif
        <p>{{ $shelter->city ?? 'City not specified' }}</p>
    @if ($detailed)
        <p><strong>Contacts:</strong></p>
        <p>{{ $shelter->phone ?? 'Phone not specified' }}</p>
        <p>{{ $shelter->email ?? 'Email not specified' }}</p>
    @endif
</article>
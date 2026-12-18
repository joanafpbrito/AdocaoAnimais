@props(['shelter', 'detailed' => false])

<article class="{{ $detailed ? '' : 'card-grid'}}">
    
    @if ($detailed)
        <span></span>
    @else
        <h3><a href="{{ route('shelters.show', $shelter) }}">{{ $shelter->name }}</a></h3>
    @endif
    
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
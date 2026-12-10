<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>Shelters</h1>

 <div>
    @foreach ($shelters as $shelter)
        <article>
        <h3><a href="{{ route('shelters.show', $shelter) }}">{{ $shelter->name }}</a></h3>
        <p class="meta">
            {{ $shelter->city??'City not specified' }}
            {{ $shelter->phone??'Phone not specified' }}
            {{ $shelter->email??'Email not specified' }}
        </p>
</article>
    @endforeach
</div>
    
</body>
</html>
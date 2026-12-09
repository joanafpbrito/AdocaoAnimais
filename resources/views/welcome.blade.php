<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name')}}</title>
    </head>
    <body>
        <div>
            <h1>{{ config('app.name') }}</h1>
            <button><a href="{{ route('animals.index') }}">Animais para adoção</a></button>
        </div>
    </body>
</html>

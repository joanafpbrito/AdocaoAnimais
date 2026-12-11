@props(['type' => 'info'])

<div {{ $attributes->class(['card-alert', "card-alert--{$type}"]) }} role="status">
    {{ $slot }}
</div>
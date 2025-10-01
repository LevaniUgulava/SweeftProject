@props(['type' => 'info', 'message'])

@if($message)
<div {{ $attributes->merge(['class' => "message $type"]) }}>
    {{ $message }}
</div>
@endif
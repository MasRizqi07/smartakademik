@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-xs text-text-primary']) }}>
    {{ $value ?? $slot }}
</label>

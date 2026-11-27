@props([
    'label' => 'Navigation',
])

<nav aria-label="{{ $label }}" {{ $attributes->merge(['class' => 'space-y-5']) }}>
    {{ $slot }}
</nav>

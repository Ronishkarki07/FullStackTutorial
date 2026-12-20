@props([
'type' => 'button',
'variant' => 'primary'
])

@php
    $variantClasses = match ($variant) {
        'outline' => 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50',
        'secondary' => 'bg-slate-200 text-slate-800 hover:bg-slate-300',
        default => 'bg-blue-600 text-white hover:bg-blue-700',
    };
@endphp

<button type="{{ $type }}"
    {{ $attributes->merge(['class' => 'inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-blue-300 ' . $variantClasses]) }}>

    {{ $slot }}

</button>
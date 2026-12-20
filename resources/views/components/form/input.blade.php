@props([
'label',
'name',
'type' => 'text',
'value' => ''
])

<div class="mb-5">

    <label for="{{ $name }}" class="mb-2 block text-sm font-semibold text-slate-700">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->class(['w-full rounded-md border bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:ring-2', 'border-red-300 focus:border-red-500 focus:ring-red-100' => $errors->has($name), 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' => ! $errors->has($name)]) }}>

    @error($name)
    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
    @enderror

</div>
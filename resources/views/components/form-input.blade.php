@props([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium text-gray-700">{{ $label }}</label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        @class([
            'block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:outline-none focus:ring-2',
            'border-red-300 focus:border-red-500 focus:ring-red-200' => $errors->has($name),
            'border-gray-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has($name),
        ])
        {{ $attributes }}
    >

    @error($name)
        <span class="mt-1.5 block text-sm text-red-600">{{ $message }}</span>
    @enderror
</div>
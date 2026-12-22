@props(['value'])

<label {{ $attributes->merge(['class' => ' font-medium text-sm text-gray-100/50 dark:bg-gray-800/50 text-gray-800 dark:text-white']) }}>
    {{ $value ?? $slot }}
</label>

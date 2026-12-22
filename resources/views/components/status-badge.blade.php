@php
    $classes = [
        'waiting' => 'bg-yellow-800 text-yellow-100',
        'processing' => 'bg-blue-800 text-blue-100',
        'done' => 'bg-green-800 text-green-100',
    ];
     $status = strtolower($status ?? 'unknown'); // Default to 'unknown' if not set
    $label = ucfirst($status);
    $colorClass = $classes[$status] ?? 'bg-gray-100 text-gray-800';
@endphp

<span class="inline-block text-sm font-medium px-3 py-1 rounded-full {{ $colorClass }}">
    {{ $label }}
</span>

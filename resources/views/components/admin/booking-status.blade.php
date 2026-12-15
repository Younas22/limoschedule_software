@props(['status'])

@php
    // One consistent color per booking status across the admin (limo-admin.css .la-badge--*).
    $tone = [
        'pending' => 'amber',
        'confirmed' => 'blue',
        'assigned' => 'violet',
        'in_progress' => 'blue',
        'completed' => 'green',
        'cancelled' => 'red',
    ][$status] ?? 'gray';
@endphp

<span {{ $attributes->merge(['class' => 'la-badge la-badge--'.$tone]) }}>{{ __(\App\Models\Booking::STATUSES[$status] ?? ucfirst(str_replace('_', ' ', (string) $status))) }}</span>

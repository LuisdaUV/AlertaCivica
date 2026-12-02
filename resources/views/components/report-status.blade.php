@props(['status'])

@php
    [$label, $tone] = match ($status) {
        'pending' => ['Pendiente', 'bg-amber-50 text-amber-900'],
        'in_progress' => ['En proceso', 'bg-blue-50 text-blue-900'],
        'resolved' => ['Resuelta', 'bg-emerald-50 text-emerald-900'],
        'rejected' => ['Rechazada', 'bg-red-50 text-red-900'],
        default => [filled($status) ? ucfirst($status) : 'Sin estado', 'bg-slate-100 text-slate-700'],
    };
@endphp

<span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $tone }}">{{ $label }}</span>

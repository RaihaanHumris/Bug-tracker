@props(['status'])

@php
    $map = [
        'open' => ['Open', 'bg-[#FEF2F2] text-[#B91C1C] border border-[#FECACA]'],
        'on_progress' => ['On Progress', 'bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]'],
        'fixed' => ['Fixed', 'bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0]'],
    ];
    [$label, $classes] = $map[$status] ?? [ucfirst($status), 'bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0]'];
@endphp

<span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-md whitespace-nowrap {{ $classes }}">
    {{ $label }}
</span>

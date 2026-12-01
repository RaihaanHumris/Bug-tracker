@props(['severity'])

@php
    $map = [
        'high' => ['High', 'bg-[#DC2626]', 'text-[#0F172A] font-medium'],
        'medium' => ['Medium', 'bg-[#D97706]', 'text-[#475569]'],
        'low' => ['Low', 'bg-[#64748B]', 'text-[#475569]'],
    ];
    [$label, $dot, $text] = $map[$severity] ?? [ucfirst($severity), 'bg-[#64748B]', 'text-[#475569]'];
@endphp

<span class="inline-flex items-center gap-2 text-xs whitespace-nowrap {{ $text }}">
    <span class="h-2 w-2 rounded-full shrink-0 {{ $dot }}" aria-hidden="true"></span>
    <span>{{ $label }}</span>
</span>

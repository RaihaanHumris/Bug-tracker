@php
    $user = auth()->user();
    $isAdmin = $user && $user->isAdmin();
@endphp

<div class="flex h-16 items-center justify-between border-b border-[#E2E8F0] px-5">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 whitespace-nowrap shrink-0">
        <span class="flex h-8 w-8 items-center justify-center rounded-md bg-[#0F172A] text-white text-xs font-mono font-semibold">QA</span>
        <span class="text-sm font-semibold tracking-[-0.01em] text-[#0F172A]">QA Bug Tracker</span>
    </a>
    @if(!empty($mobile))
        <button type="button" data-drawer-close class="rounded-md p-1.5 text-[#475569] hover:bg-[#F1F5F9]" aria-label="Tutup menu">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    @endif
</div>

<nav class="flex-1 space-y-1 px-3 py-4" aria-label="Menu Utama">
    <a href="{{ route('dashboard') }}"
       class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-white text-[#2563EB] border border-[#E2E8F0]' : 'text-[#475569] border border-transparent hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
        <span>Dashboard</span>
    </a>
    <a href="{{ route('bugs.index') }}"
       class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('bugs.*') ? 'bg-white text-[#2563EB] border border-[#E2E8F0]' : 'text-[#475569] border border-transparent hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
        <span>Laporan Bug</span>
    </a>
    <a href="{{ route('projects.index') }}"
       class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('projects.*') ? 'bg-white text-[#2563EB] border border-[#E2E8F0]' : 'text-[#475569] border border-transparent hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
        <span>Proyek / Aplikasi</span>
    </a>

    @if($isAdmin)
        <a href="{{ route('users.index') }}"
           class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('users.*') ? 'bg-white text-[#2563EB] border border-[#E2E8F0]' : 'text-[#475569] border border-transparent hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
            <span>Pengguna</span>
        </a>
        <a href="{{ route('reports.index') }}"
           class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('reports.*') ? 'bg-white text-[#2563EB] border border-[#E2E8F0]' : 'text-[#475569] border border-transparent hover:bg-[#F1F5F9] hover:text-[#0F172A]' }}">
            <span>Ekspor Laporan</span>
        </a>
    @endif
</nav>

<div class="border-t border-[#E2E8F0] p-3">
    <div class="mb-2 px-3 py-1">
        <div class="truncate text-xs font-semibold text-[#0F172A]">{{ $user->name }}</div>
        <div class="truncate font-mono text-[11px] text-[#94A3B8]">{{ $user->email }}</div>
    </div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm font-medium text-[#475569] hover:bg-[#FEF2F2] hover:text-[#B91C1C] transition-colors">
            Keluar
        </button>
    </form>
</div>

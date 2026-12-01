@extends('layouts.app')

@section('title', 'Laporan Bug')
@section('breadcrumb', 'Laporan Bug')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-[-0.02em] text-[#0F172A]">Laporan Bug</h1>
            <p class="mt-1 text-sm text-[#475569]">Daftar seluruh temuan bug lintas proyek dengan pencarian dan filter lengkap.</p>
        </div>
        <a href="{{ route('bugs.create') }}"
           class="inline-flex items-center justify-center rounded-md bg-[#0F172A] px-4 py-2 text-sm font-medium text-white hover:bg-[#1E293B] transition-colors whitespace-nowrap shrink-0">
            + Tambah Bug
        </a>
    </div>

    {{-- Pencarian & Filter --}}
    <form method="GET" action="{{ route('bugs.index') }}" class="rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] p-4">
        <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
            <div class="md:col-span-4">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode (BUG-001) atau judul..."
                    class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:outline-none"
                />
            </div>
            <div class="md:col-span-3">
                <select name="project_id" class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                    <option value="">Semua Proyek</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" @selected((string) request('project_id') === (string) $project->id)>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="status" class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="open" @selected(request('status') === 'open')>Open</option>
                    <option value="on_progress" @selected(request('status') === 'on_progress')>On Progress</option>
                    <option value="fixed" @selected(request('status') === 'fixed')>Fixed</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="severity" class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                    <option value="">Semua Severity</option>
                    <option value="high" @selected(request('severity') === 'high')>High</option>
                    <option value="medium" @selected(request('severity') === 'medium')>Medium</option>
                    <option value="low" @selected(request('severity') === 'low')>Low</option>
                </select>
            </div>
            <div class="md:col-span-1 flex gap-2">
                <button type="submit" class="w-full rounded-md bg-[#0F172A] px-3 py-2 text-xs font-medium text-white hover:bg-[#1E293B]">
                    Filter
                </button>
            </div>
        </div>
    </form>

    {{-- Desktop Table --}}
    <div class="hidden lg:block overflow-hidden rounded-lg border border-[#E2E8F0] bg-white">
        <table class="w-full border-collapse text-left">
            <thead>
                <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-xs font-medium text-[#475569]">
                    <th class="px-4 py-3 w-[110px]">Kode</th>
                    <th class="px-4 py-3">Judul &amp; Pelapor</th>
                    <th class="px-4 py-3 w-[180px]">Proyek</th>
                    <th class="px-4 py-3 w-[95px]">Severity</th>
                    <th class="px-4 py-3 w-[124px]">Status</th>
                    <th class="px-4 py-3 w-[112px]">Tanggal</th>
                    <th class="px-4 py-3 w-[150px] text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0] text-sm">
                @forelse($bugs as $bug)
                    @php
                        $canEdit = auth()->user()->isAdmin() || $bug->user_id === auth()->id();
                    @endphp
                    <tr class="hover:bg-[#F1F5F9]/70 transition-colors">
                        <td class="px-4 py-3 font-mono text-xs font-medium text-[#0F172A] tabular-nums whitespace-nowrap">{{ $bug->bug_code }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('bugs.show', $bug) }}" class="font-medium text-[#0F172A] hover:text-[#2563EB] line-clamp-1">
                                {{ $bug->title }}
                            </a>
                            <div class="mt-0.5 text-xs text-[#94A3B8]">{{ $bug->reporter->name }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs text-[#475569]">{{ $bug->project->name }}</td>
                        <td class="px-4 py-3"><x-severity-indicator :severity="$bug->severity" /></td>
                        <td class="px-4 py-3"><x-status-badge :status="$bug->status" /></td>
                        <td class="px-4 py-3 font-mono text-xs text-[#475569] tabular-nums whitespace-nowrap">{{ $bug->reported_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-3 text-xs font-medium">
                                <a href="{{ route('bugs.show', $bug) }}" class="text-[#2563EB] hover:underline">Detail</a>
                                @if($canEdit)
                                    <a href="{{ route('bugs.edit', $bug) }}" class="text-[#475569] hover:text-[#0F172A]">Edit</a>
                                @endif
                                @if(auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('bugs.destroy', $bug) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[#B91C1C] hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-sm text-[#94A3B8]">Tidak ada laporan bug yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Stacked Cards --}}
    <div class="space-y-3 lg:hidden">
        @forelse($bugs as $bug)
            <div class="rounded-lg border border-[#E2E8F0] bg-white p-4 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-xs font-semibold text-[#0F172A] tabular-nums">{{ $bug->bug_code }}</span>
                    <x-status-badge :status="$bug->status" />
                </div>
                <div class="text-sm font-medium text-[#0F172A] leading-snug">{{ $bug->title }}</div>
                <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs text-[#475569]">
                    <span>{{ $bug->project->name }}</span>
                    <span>·</span>
                    <x-severity-indicator :severity="$bug->severity" />
                    <span>·</span>
                    <span class="font-mono text-[#94A3B8]">{{ $bug->reported_at->format('Y-m-d') }}</span>
                </div>
                <div class="flex items-center gap-2 border-t border-[#E2E8F0] pt-3">
                    <a href="{{ route('bugs.show', $bug) }}" class="flex-1 rounded-md bg-[#0F172A] px-3 py-2 text-center text-xs font-medium text-white">Detail</a>
                    @if(auth()->user()->isAdmin() || $bug->user_id === auth()->id())
                        <a href="{{ route('bugs.edit', $bug) }}" class="rounded-md border border-[#E2E8F0] px-3 py-2 text-xs font-medium text-[#0F172A]">Edit</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-lg border border-[#E2E8F0] bg-white p-8 text-center text-sm text-[#94A3B8]">Tidak ada laporan bug.</div>
        @endforelse
    </div>

    <div>{{ $bugs->links() }}</div>
</div>
@endsection

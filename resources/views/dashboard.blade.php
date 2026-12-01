@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-[-0.02em] text-[#0F172A]">Dashboard</h1>
            <p class="mt-1 text-sm text-[#475569]">Ringkasan status pengujian aplikasi dan laporan bug terbaru.</p>
        </div>
        <a href="{{ route('bugs.create') }}"
           class="inline-flex items-center justify-center rounded-md bg-[#0F172A] px-4 py-2 text-sm font-medium text-white hover:bg-[#1E293B] transition-colors whitespace-nowrap shrink-0">
            + Laporkan Bug
        </a>
    </div>

    {{-- 4 Kartu Statistik Horizontal --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @php
            $cards = [
                ['label' => 'Total Bug', 'value' => $stats['total'], 'bar' => 'bg-[#0F172A]', 'note' => 'Seluruh laporan tercatat'],
                ['label' => 'Open', 'value' => $stats['open'], 'bar' => 'bg-[#DC2626]', 'note' => 'Menunggu penanganan'],
                ['label' => 'On Progress', 'value' => $stats['on_progress'], 'bar' => 'bg-[#D97706]', 'note' => 'Sedang diperbaiki'],
                ['label' => 'Fixed', 'value' => $stats['fixed'], 'bar' => 'bg-[#047857]', 'note' => 'Terverifikasi selesai'],
            ];
        @endphp

        @foreach($cards as $card)
            <div class="overflow-hidden rounded-lg border border-[#E2E8F0] bg-white">
                <div class="h-[3px] w-full {{ $card['bar'] }}"></div>
                <div class="p-5">
                    <div class="text-xs font-medium text-[#475569]">{{ $card['label'] }}</div>
                    <div class="mt-2 font-mono text-3xl font-semibold tracking-tight text-[#0F172A] tabular-nums">
                        {{ $card['value'] }}
                    </div>
                    <div class="mt-1.5 text-xs text-[#94A3B8]">{{ $card['note'] }}</div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- 5 Laporan Bug Terbaru --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-[#0F172A]">5 Laporan Bug Terbaru</h2>
                <p class="text-xs text-[#475569]">Akses cepat ke temuan terakhir yang dilaporkan tim QA.</p>
            </div>
            <a href="{{ route('bugs.index') }}" class="text-xs font-medium text-[#2563EB] hover:underline whitespace-nowrap">
                Lihat Semua &rarr;
            </a>
        </div>

        {{-- Tabel Desktop --}}
        <div class="hidden lg:block overflow-hidden rounded-lg border border-[#E2E8F0] bg-white">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-xs font-medium text-[#475569]">
                        <th class="px-4 py-3 w-[112px]">Kode</th>
                        <th class="px-4 py-3">Judul Bug</th>
                        <th class="px-4 py-3 w-[190px]">Proyek</th>
                        <th class="px-4 py-3 w-[100px]">Severity</th>
                        <th class="px-4 py-3 w-[124px]">Status</th>
                        <th class="px-4 py-3 w-[114px]">Tanggal</th>
                        <th class="px-4 py-3 w-[84px] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-sm">
                    @forelse($recentBugs as $bug)
                        <tr class="hover:bg-[#F1F5F9]/70 transition-colors">
                            <td class="px-4 py-3 font-mono text-xs font-medium text-[#0F172A] tabular-nums whitespace-nowrap">{{ $bug->bug_code }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('bugs.show', $bug) }}" class="font-medium text-[#0F172A] hover:text-[#2563EB] line-clamp-1">
                                    {{ $bug->title }}
                                </a>
                                <div class="mt-0.5 text-xs text-[#94A3B8]">Pelapor: {{ $bug->reporter->name }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-[#475569]">{{ $bug->project->name }}</td>
                            <td class="px-4 py-3"><x-severity-indicator :severity="$bug->severity" /></td>
                            <td class="px-4 py-3"><x-status-badge :status="$bug->status" /></td>
                            <td class="px-4 py-3 font-mono text-xs text-[#475569] tabular-nums whitespace-nowrap">{{ $bug->reported_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('bugs.show', $bug) }}" class="text-xs font-medium text-[#2563EB] hover:underline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-sm text-[#94A3B8]">Belum ada laporan bug.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Stacked Cards --}}
        <div class="space-y-3 lg:hidden">
            @forelse($recentBugs as $bug)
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
                    <a href="{{ route('bugs.show', $bug) }}"
                       class="block w-full rounded-md border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-center text-xs font-medium text-[#0F172A] hover:bg-[#F1F5F9]">
                        Lihat Detail Bug
                    </a>
                </div>
            @empty
                <div class="rounded-lg border border-[#E2E8F0] bg-white p-6 text-center text-sm text-[#94A3B8]">Belum ada laporan bug.</div>
            @endforelse
        </div>
    </section>

    {{-- Ringkasan Proyek --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-[#0F172A]">Ringkasan Proyek Diuji</h2>
            <a href="{{ route('projects.index') }}" class="text-xs font-medium text-[#2563EB] hover:underline">Lihat Proyek &rarr;</a>
        </div>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach($projects as $proj)
                <div class="rounded-lg border border-[#E2E8F0] bg-white p-4 flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="text-sm font-semibold text-[#0F172A]">{{ $proj->name }}</h3>
                            <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-md {{ $proj->status === 'active' ? 'bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0]' : 'bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0]' }}">
                                {{ $proj->status === 'active' ? 'Aktif' : 'Selesai' }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-[#475569]">{{ $proj->client_name }}</p>
                    </div>
                    <div class="flex items-center justify-between border-t border-[#E2E8F0] pt-3 text-xs text-[#475569]">
                        <span>Total Bug: <strong class="font-mono text-[#0F172A]">{{ $proj->bug_reports_count }}</strong></span>
                        <span>Open: <strong class="font-mono text-[#B91C1C]">{{ $proj->open_bugs_count }}</strong></span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection

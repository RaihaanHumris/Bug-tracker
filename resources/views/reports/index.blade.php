@extends('layouts.app')

@section('title', 'Ekspor Laporan')
@section('breadcrumb', 'Ekspor Laporan')

@section('content')
@php
    $queryParams = request()->only(['start_date', 'end_date', 'project_id', 'status']);
@endphp

<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-[-0.02em] text-[#0F172A]">Cetak &amp; Ekspor Laporan</h1>
            <p class="mt-1 text-sm text-[#475569]">Filter laporan bug dan unduh ke dokumen PDF formal (DomPDF) atau Excel (.xlsx).</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('reports.export.excel', $queryParams) }}"
               class="rounded-md border border-[#E2E8F0] bg-white px-4 py-2 text-sm font-medium text-[#0F172A] hover:bg-[#F1F5F9] whitespace-nowrap">
                Export Excel (.xlsx)
            </a>
            <a href="{{ route('reports.export.pdf', $queryParams) }}"
               class="rounded-md bg-[#0F172A] px-4 py-2 text-sm font-medium text-white hover:bg-[#1E293B] whitespace-nowrap">
                Export PDF
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('reports.index') }}" class="rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] p-4">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label class="block text-xs font-medium text-[#475569] mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 font-mono text-xs" />
            </div>
            <div>
                <label class="block text-xs font-medium text-[#475569] mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 font-mono text-xs" />
            </div>
            <div>
                <label class="block text-xs font-medium text-[#475569] mb-1">Proyek</label>
                <select name="project_id" class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-xs">
                    <option value="">Semua Proyek</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" @selected((string) request('project_id') === (string) $project->id)>{{ $project->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-[#475569] mb-1">Status</label>
                <select name="status" class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-xs">
                    <option value="">Semua Status</option>
                    <option value="open" @selected(request('status') === 'open')>Open</option>
                    <option value="on_progress" @selected(request('status') === 'on_progress')>On Progress</option>
                    <option value="fixed" @selected(request('status') === 'fixed')>Fixed</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full rounded-md bg-[#0F172A] px-3 py-2 text-xs font-medium text-white hover:bg-[#1E293B]">Terapkan</button>
                <a href="{{ route('reports.index') }}" class="rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-xs font-medium text-[#475569] hover:bg-[#F1F5F9]">Reset</a>
            </div>
        </div>
    </form>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div class="rounded-lg border border-[#E2E8F0] bg-white p-4">
            <div class="text-xs text-[#475569]">Total Data</div>
            <div class="mt-1 font-mono text-xl font-semibold text-[#0F172A]">{{ $summary['total'] }}</div>
        </div>
        <div class="rounded-lg border border-[#E2E8F0] bg-white p-4">
            <div class="text-xs text-[#475569]">Open</div>
            <div class="mt-1 font-mono text-xl font-semibold text-[#B91C1C]">{{ $summary['open'] }}</div>
        </div>
        <div class="rounded-lg border border-[#E2E8F0] bg-white p-4">
            <div class="text-xs text-[#475569]">On Progress</div>
            <div class="mt-1 font-mono text-xl font-semibold text-[#B45309]">{{ $summary['on_progress'] }}</div>
        </div>
        <div class="rounded-lg border border-[#E2E8F0] bg-white p-4">
            <div class="text-xs text-[#475569]">Fixed</div>
            <div class="mt-1 font-mono text-xl font-semibold text-[#047857]">{{ $summary['fixed'] }}</div>
        </div>
    </div>

    <div class="overflow-x-auto rounded-lg border border-[#E2E8F0] bg-white">
        <table class="w-full border-collapse text-left text-xs">
            <thead>
                <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] font-medium text-[#475569]">
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Proyek</th>
                    <th class="px-4 py-3">Judul Bug</th>
                    <th class="px-4 py-3">Severity</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Pelapor</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($bugs as $bug)
                    <tr>
                        <td class="px-4 py-3 font-mono font-medium text-[#0F172A] whitespace-nowrap">{{ $bug->bug_code }}</td>
                        <td class="px-4 py-3 font-mono text-[#475569] whitespace-nowrap">{{ $bug->reported_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-[#475569]">{{ $bug->project->name }}</td>
                        <td class="px-4 py-3 text-[#0F172A]">{{ $bug->title }}</td>
                        <td class="px-4 py-3"><x-severity-indicator :severity="$bug->severity" /></td>
                        <td class="px-4 py-3"><x-status-badge :status="$bug->status" /></td>
                        <td class="px-4 py-3 text-[#475569]">{{ $bug->reporter->name }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-[#94A3B8]">Tidak ada data untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

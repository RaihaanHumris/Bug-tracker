@extends('layouts.app')

@section('title', $bug->bug_code . ' — ' . $bug->title)
@section('breadcrumb', 'Laporan Bug / ' . $bug->bug_code)

@section('content')
@php
    $canEdit = auth()->user()->isAdmin() || $bug->user_id === auth()->id();
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('bugs.index') }}" class="text-sm font-medium text-[#475569] hover:text-[#0F172A]">&larr; Kembali ke Daftar Bug</a>

        <div class="flex items-center gap-2">
            @if($canEdit)
                <a href="{{ route('bugs.edit', $bug) }}" class="rounded-md border border-[#E2E8F0] bg-white px-3.5 py-2 text-xs font-medium text-[#0F172A] hover:bg-[#F1F5F9]">
                    Edit Laporan
                </a>
            @endif
            @if(auth()->user()->isAdmin())
                <form method="POST" action="{{ route('bugs.destroy', $bug) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-md border border-[#FECACA] bg-[#FEF2F2] px-3.5 py-2 text-xs font-medium text-[#B91C1C] hover:bg-[#FEE2E2]">
                        Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Detail Utama & Bukti Screenshot --}}
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-lg border border-[#E2E8F0] bg-white p-6">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="font-mono text-sm font-semibold text-[#0F172A] tabular-nums">{{ $bug->bug_code }}</span>
                    <x-status-badge :status="$bug->status" />
                    <x-severity-indicator :severity="$bug->severity" />
                </div>

                <h1 class="mt-3 text-xl sm:text-2xl font-semibold tracking-[-0.02em] text-[#0F172A]">{{ $bug->title }}</h1>

                <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-[#E2E8F0] pt-4 text-xs text-[#475569]">
                    <span>Proyek: <strong class="text-[#0F172A]">{{ $bug->project->name }}</strong> ({{ $bug->project->client_name }})</span>
                    <span>Pelapor: <strong class="text-[#0F172A]">{{ $bug->reporter->name }}</strong></span>
                    <span class="font-mono">Tanggal: {{ $bug->reported_at->format('Y-m-d') }}</span>
                </div>

                <div class="mt-6 space-y-6 border-t border-[#E2E8F0] pt-6">
                    <div>
                        <h2 class="text-sm font-semibold text-[#0F172A]">Deskripsi Temuan</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#475569]">{{ $bug->description }}</p>
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-[#0F172A]">Langkah Reproduksi (Steps to Reproduce)</h2>
                        <div class="mt-2 rounded-md border border-[#E2E8F0] bg-[#F8FAFC] p-4 font-mono text-xs leading-relaxed text-[#0F172A] whitespace-pre-line">{{ $bug->steps_to_reproduce }}</div>
                    </div>
                </div>
            </div>

            {{-- Bukti Screenshot + Lightbox Modal --}}
            <div class="rounded-lg border border-[#E2E8F0] bg-white p-6">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-semibold text-[#0F172A]">Bukti Screenshot</h2>
                        <p class="text-xs text-[#475569]">Klik thumbnail untuk memperbesar gambar pada modal lightbox.</p>
                    </div>
                    @if($bug->screenshot_path)
                        <button type="button" onclick="document.getElementById('lightbox-modal').classList.remove('hidden')"
                                class="rounded-md border border-[#E2E8F0] px-3 py-1.5 text-xs font-medium text-[#0F172A] hover:bg-[#F1F5F9]">
                            Perbesar
                        </button>
                    @endif
                </div>

                @if($bug->screenshot_path)
                    <button type="button" onclick="document.getElementById('lightbox-modal').classList.remove('hidden')"
                            class="mt-4 block w-full overflow-hidden rounded-md border border-[#E2E8F0] bg-[#F8FAFC]">
                        <img src="{{ asset('storage/' . $bug->screenshot_path) }}" alt="Bukti {{ $bug->bug_code }}" class="max-h-[380px] w-full object-contain" />
                    </button>
                @else
                    <div class="mt-4 rounded-md border border-dashed border-[#E2E8F0] bg-[#F8FAFC] px-4 py-8 text-center text-xs text-[#94A3B8]">
                        Tidak ada gambar bukti screenshot yang diunggah.
                    </div>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Ubah Status Cepat + Timeline Activity Logs --}}
        <div class="space-y-6">
            <div class="rounded-lg border border-[#E2E8F0] bg-white p-5 space-y-4">
                <div>
                    <h2 class="text-base font-semibold text-[#0F172A]">Ubah Status Cepat</h2>
                    <p class="mt-0.5 text-xs text-[#475569]">Perubahan status otomatis tercatat di riwayat aktivitas.</p>
                </div>

                <form method="POST" action="{{ route('bugs.update-status', $bug) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-medium text-[#475569] mb-1">Status Baru</label>
                        <select name="status" class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-xs text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                            <option value="open" @selected($bug->status === 'open')>Open</option>
                            <option value="on_progress" @selected($bug->status === 'on_progress')>On Progress</option>
                            <option value="fixed" @selected($bug->status === 'fixed')>Fixed</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-[#475569] mb-1">Catatan (Opsional)</label>
                        <input type="text" name="note" maxlength="300" placeholder="Catatan progres perbaikan..."
                               class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-xs text-[#0F172A] focus:border-[#2563EB] focus:outline-none" />
                    </div>

                    <button type="submit" class="w-full rounded-md bg-[#0F172A] px-4 py-2 text-xs font-medium text-white hover:bg-[#1E293B]">
                        Perbarui Status
                    </button>
                </form>
            </div>

            <div class="rounded-lg border border-[#E2E8F0] bg-white p-5">
                <h2 class="text-base font-semibold text-[#0F172A]">Riwayat Aktivitas</h2>
                <p class="mt-0.5 text-xs text-[#475569]">Timeline log perubahan otomatis ({{ $bug->activityLogs->count() }} entri).</p>

                <ol class="mt-5 space-y-5 border-l border-[#E2E8F0] pl-4">
                    @foreach($bug->activityLogs as $log)
                        <li class="relative">
                            <span class="absolute -left-[21px] top-1.5 h-2.5 w-2.5 rounded-full border-2 border-white bg-[#0F172A]"></span>
                            <div class="text-xs">
                                <span class="font-semibold text-[#0F172A]">{{ $log->user->name }}</span>
                                <span class="text-[#94A3B8]">({{ $log->user->isAdmin() ? 'Admin' : 'QA Tester' }})</span>
                            </div>
                            <p class="mt-1 text-xs leading-relaxed text-[#475569]">{{ $log->action_note }}</p>
                            <div class="mt-1 font-mono text-[11px] text-[#94A3B8]">{{ $log->created_at?->format('Y-m-d H:i:s') }}</div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</div>

{{-- Lightbox Modal --}}
@if($bug->screenshot_path)
    <div id="lightbox-modal" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#0F172A]/85 p-4 sm:p-8"
         onclick="this.classList.add('hidden')">
        <div class="relative flex max-h-[92vh] w-full max-w-5xl flex-col overflow-hidden rounded-lg border border-[#E2E8F0] bg-white" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-[#E2E8F0] px-5 py-3">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="font-mono text-xs font-semibold text-[#0F172A]">{{ $bug->bug_code }}</span>
                    <span class="truncate text-xs text-[#475569]">{{ $bug->title }}</span>
                </div>
                <button type="button" onclick="document.getElementById('lightbox-modal').classList.add('hidden')"
                        class="rounded-md px-2 py-1 text-xs font-medium text-[#475569] hover:bg-[#F1F5F9]">Tutup (Esc)</button>
            </div>
            <div class="flex-1 overflow-auto bg-[#F8FAFC] p-4 flex items-center justify-center">
                <img src="{{ asset('storage/' . $bug->screenshot_path) }}" alt="Full {{ $bug->bug_code }}" class="max-h-[78vh] max-w-full rounded border border-[#E2E8F0] bg-white object-contain" />
            </div>
        </div>
    </div>
@endif
@endsection

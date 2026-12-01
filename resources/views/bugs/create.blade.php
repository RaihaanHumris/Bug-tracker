@extends('layouts.app')

@section('title', 'Tambah Laporan Bug')
@section('breadcrumb', 'Laporan Bug / Tambah')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <a href="{{ route('bugs.index') }}" class="text-xs font-medium text-[#475569] hover:text-[#0F172A]">&larr; Kembali ke Laporan Bug</a>
        <h1 class="mt-2 text-2xl font-semibold tracking-[-0.02em] text-[#0F172A]">Buat Laporan Bug Baru</h1>
        <p class="mt-1 text-sm text-[#475569]">Kode bug (misal BUG-010) akan dibuat otomatis oleh sistem.</p>
    </div>

    <form method="POST" action="{{ route('bugs.store') }}" enctype="multipart/form-data"
          class="rounded-lg border border-[#E2E8F0] bg-white p-6 space-y-5">
        @csrf

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-medium text-[#475569] mb-1.5">Proyek / Aplikasi *</label>
                <select name="project_id" required class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                    <option value="">-- Pilih Proyek --</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" @selected((string) old('project_id') === (string) $project->id)>
                            {{ $project->name }} ({{ $project->client_name }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-[#475569] mb-1.5">Tanggal Ditemukan *</label>
                <input type="date" name="reported_at" required value="{{ old('reported_at', now()->format('Y-m-d')) }}"
                       class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 font-mono text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none" />
            </div>
        </div>

        <div>
            <label class="block text-xs font-medium text-[#475569] mb-1.5">Judul Laporan Bug *</label>
            <input type="text" name="title" required maxlength="220" value="{{ old('title') }}"
                   placeholder="Ringkasan singkat temuan bug..."
                   class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none" />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-medium text-[#475569] mb-1.5">Tingkat Keparahan (Severity) *</label>
                <select name="severity" required class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                    <option value="low" @selected(old('severity') === 'low')>Low — Minor / Kosmetik</option>
                    <option value="medium" @selected(old('severity', 'medium') === 'medium')>Medium — Fungsional Sebagian</option>
                    <option value="high" @selected(old('severity') === 'high')>High — Kritis / Blocker</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-[#475569] mb-1.5">Status Awal *</label>
                <select name="status" required class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">
                    <option value="open" @selected(old('status', 'open') === 'open')>Open</option>
                    <option value="on_progress" @selected(old('status') === 'on_progress')>On Progress</option>
                    <option value="fixed" @selected(old('status') === 'fixed')>Fixed</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-medium text-[#475569] mb-1.5">Deskripsi Bug *</label>
            <textarea name="description" rows="4" required class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 text-sm text-[#0F172A] focus:border-[#2563EB] focus:outline-none">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-medium text-[#475569] mb-1.5">Langkah Reproduksi (Steps to Reproduce) *</label>
            <textarea name="steps_to_reproduce" rows="4" required class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2 font-mono text-xs text-[#0F172A] focus:border-[#2563EB] focus:outline-none">{{ old('steps_to_reproduce', "1. \n2. \n3. ") }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-medium text-[#475569] mb-1.5">Bukti Screenshot (JPG/PNG, maks. 2MB)</label>
            <input type="file" name="screenshot" accept="image/jpeg,image/png"
                   class="block w-full rounded-md border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-xs text-[#475569]" />
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-[#E2E8F0] pt-4">
            <a href="{{ route('bugs.index') }}" class="rounded-md border border-[#E2E8F0] px-4 py-2 text-sm font-medium text-[#0F172A] hover:bg-[#F1F5F9]">Batal</a>
            <button type="submit" class="rounded-md bg-[#0F172A] px-4 py-2 text-sm font-medium text-white hover:bg-[#1E293B]">Simpan Laporan</button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Proyek / Aplikasi')
@section('breadcrumb', 'Proyek / Aplikasi')

@section('content')
@php $isAdmin = auth()->user()->isAdmin(); @endphp

<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-[-0.02em] text-[#0F172A]">Master Proyek / Aplikasi</h1>
            <p class="mt-1 text-sm text-[#475569]">Daftar aplikasi dan klien yang diuji oleh tim QA &amp; Implementator.</p>
        </div>
        @if($isAdmin)
            <button type="button" onclick="openProjectModal()"
                    class="rounded-md bg-[#0F172A] px-4 py-2 text-sm font-medium text-white hover:bg-[#1E293B] whitespace-nowrap shrink-0">
                + Tambah Proyek
            </button>
        @endif
    </div>

    <div class="overflow-x-auto rounded-lg border border-[#E2E8F0] bg-white">
        <table class="w-full border-collapse text-left">
            <thead>
                <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-xs font-medium text-[#475569]">
                    <th class="px-4 py-3">Nama Aplikasi / Proyek</th>
                    <th class="px-4 py-3">Klien / Instansi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Total Bug</th>
                    <th class="px-4 py-3 text-right">Open</th>
                    @if($isAdmin)
                        <th class="px-4 py-3 text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0] text-sm">
                @forelse($projects as $project)
                    <tr class="hover:bg-[#F1F5F9]/60">
                        <td class="px-4 py-3.5">
                            <div class="font-medium text-[#0F172A]">{{ $project->name }}</div>
                            @if($project->description)
                                <div class="mt-0.5 text-xs text-[#475569] line-clamp-1">{{ $project->description }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-xs text-[#475569]">{{ $project->client_name }}</td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-md {{ $project->status === 'active' ? 'bg-[#ECFDF5] text-[#047857] border border-[#A7F3D0]' : 'bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0]' }}">
                                {{ $project->status === 'active' ? 'Aktif' : 'Selesai' }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right font-mono text-xs text-[#0F172A]">{{ $project->bug_reports_count }}</td>
                        <td class="px-4 py-3.5 text-right font-mono text-xs text-[#B91C1C]">{{ $project->open_bugs_count }}</td>
                        @if($isAdmin)
                            <td class="px-4 py-3.5 text-right whitespace-nowrap text-xs font-medium space-x-3">
                                <button type="button"
                                        onclick='openProjectModal(@json($project))'
                                        class="text-[#2563EB] hover:underline">Edit</button>
                                <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[#B91C1C] hover:underline">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 6 : 5 }}" class="px-4 py-10 text-center text-sm text-[#94A3B8]">Belum ada proyek.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($isAdmin)
    <div id="project-modal" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#0F172A]/40 p-4">
        <div class="w-full max-w-lg rounded-lg border border-[#E2E8F0] bg-white">
            <div class="flex items-center justify-between border-b border-[#E2E8F0] px-6 py-4">
                <h2 id="project-modal-title" class="text-base font-semibold text-[#0F172A]">Tambah Proyek Baru</h2>
                <button type="button" onclick="document.getElementById('project-modal').classList.add('hidden')" class="text-xs text-[#475569]">Tutup</button>
            </div>
            <form id="project-form" method="POST" action="{{ route('projects.store') }}" class="p-6 space-y-4">
                @csrf
                <input type="hidden" id="project-method" name="_method" value="POST" disabled />

                <div>
                    <label class="block text-xs font-medium text-[#475569] mb-1">Nama Proyek *</label>
                    <input id="p-name" name="name" type="text" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#475569] mb-1">Nama Klien / Instansi *</label>
                    <input id="p-client" name="client_name" type="text" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#475569] mb-1">Status</label>
                    <select id="p-status" name="status" class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm">
                        <option value="active">Aktif</option>
                        <option value="completed">Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#475569] mb-1">Deskripsi</label>
                    <textarea id="p-desc" name="description" rows="3" class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm"></textarea>
                </div>

                <div class="flex justify-end gap-2 border-t border-[#E2E8F0] pt-4">
                    <button type="button" onclick="document.getElementById('project-modal').classList.add('hidden')" class="rounded-md border border-[#E2E8F0] px-4 py-2 text-sm">Batal</button>
                    <button type="submit" class="rounded-md bg-[#0F172A] px-4 py-2 text-sm font-medium text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openProjectModal(project = null) {
            const modal = document.getElementById('project-modal');
            const form = document.getElementById('project-form');
            const method = document.getElementById('project-method');
            const title = document.getElementById('project-modal-title');

            if (project) {
                title.textContent = 'Edit Proyek';
                form.action = '/projects/' + project.id;
                method.disabled = false;
                method.value = 'PUT';
                document.getElementById('p-name').value = project.name;
                document.getElementById('p-client').value = project.client_name;
                document.getElementById('p-status').value = project.status;
                document.getElementById('p-desc').value = project.description || '';
            } else {
                title.textContent = 'Tambah Proyek Baru';
                form.action = '{{ route('projects.store') }}';
                method.disabled = true;
                form.reset();
            }
            modal.classList.remove('hidden');
        }
    </script>
    @endpush
@endif
@endsection

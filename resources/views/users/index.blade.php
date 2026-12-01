@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('breadcrumb', 'Pengguna')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-[-0.02em] text-[#0F172A]">Manajemen Pengguna</h1>
            <p class="mt-1 text-sm text-[#475569]">Kelola akun Admin (Lead QA / PM) dan Staff (QA Tester / Implementator).</p>
        </div>
        <button type="button" onclick="openUserModal()"
                class="rounded-md bg-[#0F172A] px-4 py-2 text-sm font-medium text-white hover:bg-[#1E293B] whitespace-nowrap shrink-0">
            + Tambah Pengguna
        </button>
    </div>

    <div class="overflow-x-auto rounded-lg border border-[#E2E8F0] bg-white">
        <table class="w-full border-collapse text-left">
            <thead>
                <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-xs font-medium text-[#475569]">
                    <th class="px-4 py-3">Nama Lengkap</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Hak Akses</th>
                    <th class="px-4 py-3 text-right">Laporan Dibuat</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0] text-sm">
                @foreach($users as $u)
                    <tr class="hover:bg-[#F1F5F9]/60">
                        <td class="px-4 py-3.5 font-medium text-[#0F172A]">
                            {{ $u->name }}
                            @if($u->id === auth()->id())
                                <span class="ml-1 text-xs font-normal text-[#94A3B8]">(Anda)</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 font-mono text-xs text-[#475569]">{{ $u->email }}</td>
                        <td class="px-4 py-3.5">
                            @if($u->isAdmin())
                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-md bg-[#0F172A] text-white">Admin</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-md bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0]">QA Tester</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right font-mono text-xs text-[#0F172A]">{{ $u->bug_reports_count }}</td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap text-xs font-medium space-x-3">
                            <button type="button" onclick='openUserModal(@json($u))' class="text-[#2563EB] hover:underline">Edit</button>
                            @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('users.destroy', $u) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[#B91C1C] hover:underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="user-modal" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#0F172A]/40 p-4">
    <div class="w-full max-w-md rounded-lg border border-[#E2E8F0] bg-white">
        <div class="flex items-center justify-between border-b border-[#E2E8F0] px-6 py-4">
            <h2 id="user-modal-title" class="text-base font-semibold text-[#0F172A]">Tambah Pengguna Baru</h2>
            <button type="button" onclick="document.getElementById('user-modal').classList.add('hidden')" class="text-xs text-[#475569]">Tutup</button>
        </div>
        <form id="user-form" method="POST" action="{{ route('users.store') }}" class="p-6 space-y-4">
            @csrf
            <input type="hidden" id="user-method" name="_method" value="POST" disabled />

            <div>
                <label class="block text-xs font-medium text-[#475569] mb-1">Nama Lengkap *</label>
                <input id="u-name" name="name" type="text" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-medium text-[#475569] mb-1">Email *</label>
                <input id="u-email" name="email" type="email" required class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-medium text-[#475569] mb-1">Role</label>
                <select id="u-role" name="role" class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm">
                    <option value="staff">Staff (QA Tester)</option>
                    <option value="admin">Admin (Lead QA / PM)</option>
                </select>
            </div>
            <div>
                <label id="u-pass-label" class="block text-xs font-medium text-[#475569] mb-1">Kata Sandi *</label>
                <input id="u-password" name="password" type="password" required minlength="6" class="w-full rounded-md border border-[#E2E8F0] px-3 py-2 text-sm" />
            </div>

            <div class="flex justify-end gap-2 border-t border-[#E2E8F0] pt-4">
                <button type="button" onclick="document.getElementById('user-modal').classList.add('hidden')" class="rounded-md border border-[#E2E8F0] px-4 py-2 text-sm">Batal</button>
                <button type="submit" class="rounded-md bg-[#0F172A] px-4 py-2 text-sm font-medium text-white">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openUserModal(user = null) {
        const modal = document.getElementById('user-modal');
        const form = document.getElementById('user-form');
        const method = document.getElementById('user-method');
        const title = document.getElementById('user-modal-title');
        const passInput = document.getElementById('u-password');
        const passLabel = document.getElementById('u-pass-label');

        if (user) {
            title.textContent = 'Edit Pengguna';
            form.action = '/users/' + user.id;
            method.disabled = false;
            method.value = 'PUT';
            document.getElementById('u-name').value = user.name;
            document.getElementById('u-email').value = user.email;
            document.getElementById('u-role').value = user.role;
            passInput.value = '';
            passInput.required = false;
            passLabel.textContent = 'Kata Sandi Baru (opsional)';
        } else {
            title.textContent = 'Tambah Pengguna Baru';
            form.action = '{{ route('users.store') }}';
            method.disabled = true;
            form.reset();
            passInput.required = true;
            passLabel.textContent = 'Kata Sandi *';
        }
        modal.classList.remove('hidden');
    }
</script>
@endpush
@endsection

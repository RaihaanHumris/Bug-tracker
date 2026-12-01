<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk — QA Bug Tracker</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-login-grid flex flex-col items-center justify-center px-4 py-10 text-[#0F172A] antialiased">
    <div class="w-full max-w-[420px]">
        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 flex h-11 w-11 items-center justify-center rounded-lg border border-[#E2E8F0] bg-white font-mono text-sm font-semibold text-[#0F172A]">
                QA
            </div>
            <h1 class="text-2xl font-semibold tracking-[-0.02em] text-[#0F172A]">QA Bug Tracker</h1>
            <p class="mt-1.5 text-sm text-[#475569]">Sistem Manajemen Laporan Bug — QA &amp; Implementator</p>
        </div>

        <div class="rounded-lg border border-[#E2E8F0] bg-white p-6 sm:p-8">
            <div class="mb-6">
                <h2 class="text-base font-semibold text-[#0F172A]">Masuk ke Akun</h2>
                <p class="mt-1 text-xs text-[#475569]">Gunakan email dan kata sandi terdaftar untuk melanjutkan.</p>
            </div>

            @if($errors->any())
                <div class="mb-5 rounded-md border border-[#FECACA] bg-[#FEF2F2] px-3.5 py-2.5 text-xs font-medium text-[#B91C1C]">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-medium text-[#475569] mb-1.5">Alamat Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        required
                        autofocus
                        value="{{ old('email') }}"
                        placeholder="admin@qa.test"
                        class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2.5 text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:outline-none"
                    />
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-[#475569] mb-1.5">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        placeholder="Masukkan kata sandi"
                        class="w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2.5 text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:outline-none"
                    />
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-[#475569]">
                    <input type="checkbox" name="remember" class="rounded border-[#E2E8F0]" />
                    <span>Ingat sesi saya</span>
                </label>

                <button type="submit" class="w-full rounded-md bg-[#0F172A] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#1E293B] transition-colors">
                    Masuk
                </button>
            </form>

            <div class="mt-6 border-t border-[#E2E8F0] pt-5 text-xs text-[#475569] space-y-1">
                <div class="font-medium text-[#0F172A]">Akun Demo Seeder:</div>
                <div>Admin: <span class="font-mono">admin@qa.test</span> / <span class="font-mono">password</span></div>
                <div>Staff: <span class="font-mono">tester@qa.test</span> / <span class="font-mono">password</span></div>
            </div>
        </div>
    </div>
</body>
</html>

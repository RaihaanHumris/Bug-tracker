<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'QA Bug Tracker') — QA Bug Tracker</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-[#0F172A] antialiased">
    @php
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();
    @endphp

    <div class="min-h-screen bg-white">
        {{-- Desktop Fixed Sidebar (240px) --}}
        <aside class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:z-30 lg:flex lg:w-[240px] lg:flex-col lg:border-r lg:border-[#E2E8F0] bg-[#F8FAFC]">
            @include('layouts.partials.sidebar')
        </aside>

        {{-- Mobile Slide-Over Drawer --}}
        <div data-mobile-drawer class="hidden fixed inset-0 z-50 flex lg:hidden">
            <div data-drawer-close class="fixed inset-0 bg-[#0F172A]/35"></div>
            <aside class="relative z-10 flex w-[260px] max-w-[82vw] flex-col border-r border-[#E2E8F0] bg-[#F8FAFC]">
                @include('layouts.partials.sidebar', ['mobile' => true])
            </aside>
        </div>

        {{-- Main Column --}}
        <div class="flex min-h-screen flex-col lg:pl-[240px]">
            {{-- Topbar (64px) --}}
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-[#E2E8F0] bg-white px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" data-drawer-open class="rounded-md border border-[#E2E8F0] p-2 text-[#475569] hover:bg-[#F1F5F9] lg:hidden shrink-0" aria-label="Buka menu">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-sm min-w-0">
                        <span class="hidden sm:inline text-[#94A3B8]">Workspace</span>
                        <span class="hidden sm:inline text-[#94A3B8]">/</span>
                        <span class="truncate font-medium text-[#0F172A]">@yield('breadcrumb', 'Dashboard')</span>
                    </nav>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="hidden sm:flex flex-col items-end">
                        <span class="text-xs font-semibold text-[#0F172A] leading-tight">{{ $user->name }}</span>
                        <span class="text-[11px] text-[#94A3B8] leading-tight">{{ $isAdmin ? 'Lead QA / PM' : 'QA & Implementator' }}</span>
                    </div>
                    @if($isAdmin)
                        <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-md bg-[#0F172A] text-white whitespace-nowrap">Admin</span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-md bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0] whitespace-nowrap">QA Tester</span>
                    @endif
                </div>
            </header>

            <main class="flex-1 bg-white p-4 sm:p-6 lg:p-8">
                <div class="mx-auto w-full max-w-[1200px]">
                    @if(session('success'))
                        <div class="mb-6 rounded-md border border-[#A7F3D0] bg-[#ECFDF5] px-4 py-3 text-sm font-medium text-[#047857]">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 rounded-md border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-sm text-[#B91C1C]">
                            <ul class="list-disc pl-4 space-y-1">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Admin Dashboard' }} | Softlocsplug</title>

    {{-- Staff PWA --}}
    <link rel="manifest" href="{{ asset('staff.webmanifest') }}">
    <link rel="icon" type="image/png" href="{{ asset('icons/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">

    <meta name="theme-color" content="#E83E78">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="SoftLocks Staff">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .font-brand {
            font-family: 'Pacifico', cursive;
        }
    </style>
</head>

<body class="min-h-screen bg-[#FFF8FA] text-[#292326]">

    <div class="min-h-screen">

        {{-- Mobile sidebar overlay --}}
        <div id="sidebarOverlay"
             class="fixed inset-0 z-40 hidden bg-black/40 lg:hidden"
             onclick="toggleSidebar()">
        </div>

        {{-- Sidebar --}}
        <aside id="adminSidebar"
               class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-[#F2E5E9] bg-white transition-transform duration-300 lg:translate-x-0">

            {{-- Sidebar brand --}}
            <div class="flex h-20 items-center border-b border-[#F2E5E9] px-6">
                <a href="{{ route('admin.dashboard') }}"
                   class="font-brand text-2xl text-[#E83E78]">
                    Softlocsplug
                </a>
            </div>

            {{-- Sidebar navigation --}}
            <div class="flex-1 px-4 py-7">

                <p class="mb-4 px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-[#B99BA5]">
                    Administration
                </p>

                <nav class="space-y-2">

                    {{-- Dashboard --}}
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                       {{ request()->routeIs('admin.dashboard')
                            ? 'bg-[#FFE7ED] text-[#D82F70]'
                            : 'text-[#75636B] hover:bg-[#FFF1F4] hover:text-[#D82F70]' }}">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.7">
                            <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                            <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                            <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                            <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                        </svg>

                        <span>Dashboard</span>
                    </a>

                    {{-- Users --}}
                    <a href="{{ route('admin.users') }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                       {{ request()->routeIs('admin.users')
                            ? 'bg-[#FFE7ED] text-[#D82F70]'
                            : 'text-[#75636B] hover:bg-[#FFF1F4] hover:text-[#D82F70]' }}">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                            <circle cx="10" cy="7" r="4"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M20 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                        </svg>

                        <span>Users</span>
                    </a>

                    {{-- Settings --}}
                    <a href="{{ route('admin.settings') }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                       {{ request()->routeIs('admin.settings')
                            ? 'bg-[#FFE7ED] text-[#D82F70]'
                            : 'text-[#75636B] hover:bg-[#FFF1F4] hover:text-[#D82F70]' }}">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.7">
                            <circle cx="12" cy="12" r="3"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M19.4 15a1.7 1.7 0 00.34 1.88l.06.06-1.7 2.94-.08-.03a1.7 1.7 0 00-1.79.31l-.07.06h-3.4l-.03-.08a1.7 1.7 0 00-1.5-1.1 1.7 1.7 0 00-1.1.34l-.07.06-2.94-1.7.03-.08a1.7 1.7 0 00-.31-1.79l-.06-.07v-3.4l.08-.03a1.7 1.7 0 001.1-1.5 1.7 1.7 0 00-.34-1.1l-.06-.07 1.7-2.94.08.03a1.7 1.7 0 001.79-.31l.07-.06h3.4l.03.08a1.7 1.7 0 001.5 1.1 1.7 1.7 0 001.1-.34l.07-.06 2.94 1.7-.03.08a1.7 1.7 0 00.31 1.79l.06.07v3.4z"/>
                        </svg>

                        <span>Settings</span>
                    </a>

                </nav>
            </div>

            {{-- Sidebar footer --}}
            <div class="border-t border-[#F2E5E9] p-5">
                <p class="text-xs text-[#A18D95]">
                    © {{ date('Y') }} Softlocsplug
                </p>
                <p class="mt-1 text-xs text-[#B99BA5]">
                    Administration Panel
                </p>
            </div>

        </aside>

        {{-- Main application area --}}
        <div class="min-h-screen lg:pl-64">

            {{-- Top navigation --}}
            <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-[#F2E5E9] bg-white px-4 sm:px-6 lg:px-8">

                {{-- Left: Mobile menu + brand --}}
                <div class="flex items-center gap-4">

                    <button type="button"
                            onclick="toggleSidebar()"
                            class="rounded-lg p-2 text-[#75636B] transition hover:bg-[#FFF1F4] hover:text-[#E83E78] lg:hidden"
                            aria-label="Open sidebar">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <a href="{{ route('admin.dashboard') }}"
                       class="font-brand text-xl text-[#E83E78] lg:hidden">
                        Softlocsplug
                    </a>

                    <span class="hidden text-sm font-medium text-[#927D85] lg:block">
                        Administration Panel
                    </span>

                </div>

                {{-- Right: Admin information + logout --}}
                <div class="flex items-center gap-3 sm:gap-5">

                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold text-[#292326]">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </p>
                        <p class="text-xs text-[#A18D95]">
                            {{ auth()->user()->role ?? 'Admin' }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#FFE7ED] text-sm font-semibold text-[#D82F70]">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <div class="h-8 w-px bg-[#F2E5E9]"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="flex items-center gap-2 rounded-xl border border-[#F0DCE3] px-3 py-2 text-sm font-medium text-[#D82F70] transition hover:border-[#E83E78] hover:bg-[#FFF1F4] sm:px-4">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-4 w-4"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M10 17l5-5-5-5m5 5H3"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 3h6a2 2 0 012 2v14a2 2 0 01-2 2h-6"/>
                            </svg>

                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>

                </div>
            </header>

            {{-- Page content --}}
            <main class="p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </main>

        </div>
    </div>

    {{-- Staff PWA installation prompt --}}
    @include('partials.staff-pwa-install')

    {{-- Mobile sidebar functionality --}}
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');

            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>

</body>
</html>

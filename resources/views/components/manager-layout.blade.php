@props(['title' => 'Manager Dashboard'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title }} | Softlocsplug</title>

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
    @stack('scripts')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .brand-font {
            font-family: 'Pacifico', cursive;
        }

        .heading-font {
            font-family: 'Playfair Display', serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="min-h-screen bg-[#FFF9FA] text-[#292326]"
      x-data="{ sidebarOpen: false, profileOpen: false }">

    <div class="min-h-screen">

        {{-- Mobile sidebar overlay --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/40 lg:hidden">
        </div>

        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-pink-100 bg-white transition-transform duration-300 lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            {{-- Brand --}}
            <div class="flex h-20 items-center justify-between border-b border-pink-100 px-6">

                <a href="{{ route('manager.dashboard') }}" class="flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E83E78] text-xl font-bold text-white">
                        S
                    </div>

                    <div>
                        <h1 class="brand-font text-xl text-[#E83E78]">
                            Softlocsplug
                        </h1>

                        <p class="text-[10px] font-medium uppercase tracking-[0.18em] text-gray-400">
                            Manager Panel
                        </p>
                    </div>

                </a>

                <button
                    type="button"
                    @click="sidebarOpen = false"
                    class="rounded-lg p-2 text-gray-400 hover:bg-pink-50 lg:hidden"
                    aria-label="Close sidebar">

                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>

            </div>

            {{-- Navigation --}}
            <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-6">

                <p class="mb-3 px-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-gray-400">
                    Workspace
                </p>

                <a href="{{ route('manager.dashboard') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition
                   {{ request()->routeIs('manager.dashboard') ? 'bg-pink-50 text-[#E83E78]' : 'text-gray-600 hover:bg-pink-50 hover:text-[#E83E78]' }}">

                    <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
                    Dashboard
                </a>

                <a href="{{ route('manager.orders') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition
                   {{ request()->routeIs('manager.orders*') ? 'bg-pink-50 text-[#E83E78]' : 'text-gray-600 hover:bg-pink-50 hover:text-[#E83E78]' }}">

                    <i data-lucide="shopping-bag" class="h-5 w-5"></i>
                    Orders
                </a>

                <a href="{{ route('manager.products') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition
                   {{ request()->routeIs('manager.products*') ? 'bg-pink-50 text-[#E83E78]' : 'text-gray-600 hover:bg-pink-50 hover:text-[#E83E78]' }}">

                    <i data-lucide="package" class="h-5 w-5"></i>
                    Products
                </a>

                <a href="{{ route('manager.purchases') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition
                   {{ request()->routeIs('manager.purchases*') ? 'bg-pink-50 text-[#E83E78]' : 'text-gray-600 hover:bg-pink-50 hover:text-[#E83E78]' }}">

                    <i data-lucide="truck" class="h-5 w-5"></i>
                    Purchases
                </a>

                <p class="mb-3 mt-7 px-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-gray-400">
                    Stock & Finance
                </p>

                <a href="{{ route('manager.sales-receipts') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition
                   {{ request()->routeIs('manager.sales-receipts*') ? 'bg-pink-50 text-[#E83E78]' : 'text-gray-600 hover:bg-pink-50 hover:text-[#E83E78]' }}">

                    <i data-lucide="receipt" class="h-5 w-5"></i>
                    Sales Receipts
                </a>

                <a href="{{ route('manager.stock-receipts') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition
                   {{ request()->routeIs('manager.stock-receipts*') ? 'bg-pink-50 text-[#E83E78]' : 'text-gray-600 hover:bg-pink-50 hover:text-[#E83E78]' }}">

                    <i data-lucide="clipboard-check" class="h-5 w-5"></i>
                    Stock Receipts
                </a>

                <a href="{{ route('manager.inventory-movements') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition
                   {{ request()->routeIs('manager.inventory-movements*') ? 'bg-pink-50 text-[#E83E78]' : 'text-gray-600 hover:bg-pink-50 hover:text-[#E83E78]' }}">

                    <i data-lucide="arrow-left-right" class="h-5 w-5"></i>
                    Inventory Movements
                </a>

                <a href="{{ route('manager.expenses') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition
                   {{ request()->routeIs('manager.expenses*') ? 'bg-pink-50 text-[#E83E78]' : 'text-gray-600 hover:bg-pink-50 hover:text-[#E83E78]' }}">

                    <i data-lucide="wallet" class="h-5 w-5"></i>
                    Expenses
                </a>

                <p class="mb-3 mt-7 px-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-gray-400">
                    Account
                </p>

                <a href="{{ route('manager.notifications') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition
                   {{ request()->routeIs('manager.notifications*') ? 'bg-pink-50 text-[#E83E78]' : 'text-gray-600 hover:bg-pink-50 hover:text-[#E83E78]' }}">

                    <i data-lucide="bell" class="h-5 w-5"></i>
                    Notifications
                </a>

                <a href="{{ route('manager.settings') }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition
                   {{ request()->routeIs('manager.settings*') ? 'bg-pink-50 text-[#E83E78]' : 'text-gray-600 hover:bg-pink-50 hover:text-[#E83E78]' }}">

                    <i data-lucide="settings" class="h-5 w-5"></i>
                    Settings
                </a>

            </nav>

            {{-- Sidebar footer --}}
            <div class="border-t border-pink-100 p-4">

                <div class="rounded-xl bg-pink-50 p-4">

                    <p class="text-xs font-semibold text-[#D82F70]">
                        Softlocsplug Manager
                    </p>

                    <p class="mt-1 text-[11px] leading-relaxed text-gray-500">
                        Manage orders, products, stock and daily business operations.
                    </p>

                </div>

            </div>

        </aside>

        {{-- Main area --}}
        <div class="min-h-screen lg:pl-72">

            {{-- Topbar --}}
            <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-pink-100 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">

                <div class="flex items-center gap-4">

                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="rounded-xl p-2 text-gray-600 hover:bg-pink-50 lg:hidden"
                        aria-label="Open sidebar">

                        <i data-lucide="menu" class="h-6 w-6"></i>
                    </button>

                    {{-- Brand on desktop --}}
                    <a href="{{ route('manager.dashboard') }}" class="hidden items-center gap-2 lg:flex">

                        <span class="brand-font text-lg text-[#E83E78]">
                            Softlocsplug
                        </span>

                        <span class="text-gray-300">/</span>

                        <span class="text-sm font-medium text-gray-500">
                            Manager Workspace
                        </span>

                    </a>

                    {{-- Mobile page title --}}
                    <span class="text-sm font-semibold text-gray-700 lg:hidden">
                        {{ $title }}
                    </span>

                </div>

                <div class="flex items-center gap-3 sm:gap-5">

                    {{-- Notifications --}}
                    <a href="{{ route('manager.notifications') }}"
                       class="relative flex h-10 w-10 items-center justify-center rounded-xl text-gray-500 transition hover:bg-pink-50 hover:text-[#E83E78]"
                       title="Notifications">

                        <i data-lucide="bell" class="h-5 w-5"></i>

                        <span class="absolute right-2 top-2 h-2 w-2 rounded-full border-2 border-white bg-[#E83E78]"></span>
                    </a>

                    <div class="hidden h-8 w-px bg-gray-100 sm:block"></div>

                    {{-- Manager profile --}}
                    <div class="relative" @click.outside="profileOpen = false">

                        <button
                            type="button"
                            @click="profileOpen = !profileOpen"
                            class="flex items-center gap-3 rounded-xl p-1.5 transition hover:bg-pink-50">

                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-pink-100 text-sm font-semibold text-[#D82F70]">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>

                            <div class="hidden text-left sm:block">

                                <p class="text-sm font-semibold text-gray-800">
                                    {{ auth()->user()->name }}
                                </p>

                                <p class="text-xs capitalize text-gray-400">
                                    {{ auth()->user()->role }}
                                </p>

                            </div>

                            <i data-lucide="chevron-down" class="hidden h-4 w-4 text-gray-400 sm:block"></i>

                        </button>

                        {{-- Profile dropdown --}}
                        <div
                            x-show="profileOpen"
                            x-cloak
                            x-transition
                            class="absolute right-0 mt-3 w-52 rounded-xl border border-pink-100 bg-white p-2 shadow-xl">

                            <a href="{{ route('manager.settings') }}"
                               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-600 hover:bg-pink-50 hover:text-[#E83E78]">

                                <i data-lucide="user-round" class="h-4 w-4"></i>
                                My Account
                            </a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit"
                                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm text-red-500 hover:bg-red-50">

                                    <i data-lucide="log-out" class="h-4 w-4"></i>
                                    Logout
                                </button>

                            </form>

                        </div>

                    </div>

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

    {{-- Initialize Lucide icons --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>

</body>
</html>

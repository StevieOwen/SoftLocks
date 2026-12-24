
@props(['title' => 'SoftLocks | Beauty & Style'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('pwa-icon.svg') }}">

    <meta name="theme-color" content="#E83E78">

    <meta name="mobile-web-app-capable" content="yes">

    <meta name="apple-mobile-web-app-capable" content="yes">

    <meta name="apple-mobile-web-app-status-bar-style" content="default">

    <meta name="apple-mobile-web-app-title" content="SoftLocks">

    <link rel="apple-touch-icon" href="{{ asset('pwa-icon.svg') }}">

    <title>{{ $title }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FFF9FA;
            color: #292326;
        }

        .brand-font {
            font-family: 'Pacifico', cursive;
        }

        .heading-font {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">

    @php
        $cartCount = $cartCount ?? 0;
    @endphp

    <header
        x-data="{ mobileMenuOpen: false }"
        class="sticky top-0 z-40 border-b border-pink-100 bg-white/95 backdrop-blur-md"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="h-20 flex items-center justify-between">

                {{-- Brand --}}
                <a href="{{ route('customer.products') }}" class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-[#E83E78] flex items-center justify-center text-white text-xl font-bold shadow-sm">
                        S
                    </div>

                    <div>
                        <span class="brand-font text-2xl text-[#E83E78]">
                            SoftLocks
                        </span>
                        <p class="text-[10px] uppercase tracking-[0.2em] text-gray-400 -mt-1">
                            Beauty & Style
                        </p>
                    </div>
                </a>

                {{-- Desktop navigation --}}
                <nav class="hidden md:flex items-center gap-8">

                    <a
                        href="{{ route('customer.products') }}"
                        class="text-sm font-medium transition
                        {{ request()->routeIs('customer.products') ? 'text-[#E83E78]' : 'text-gray-600 hover:text-[#E83E78]' }}"
                    >
                        Shop
                    </a>

                    <a
                        href="{{ route('cart.index') }}"
                        class="text-sm font-medium transition
                        {{ request()->routeIs('cart.*') ? 'text-[#E83E78]' : 'text-gray-600 hover:text-[#E83E78]' }}"
                    >
                        My Cart
                    </a>

                    <a
                        href="{{ route('customer.orders') }}"
                        class="text-sm font-medium transition
                        {{ request()->routeIs('customer.orders', 'orders.show') ? 'text-[#E83E78]' : 'text-gray-600 hover:text-[#E83E78]' }}"
                    >
                        My Orders
                    </a>

                </nav>

                {{-- Right actions --}}
                <div class="hidden md:flex items-center gap-4">

                    <a
                        href="{{ route('cart.index') }}"
                        class="relative flex items-center gap-2 rounded-xl border border-pink-100 px-4 py-2.5 text-sm font-medium text-gray-700 hover:border-pink-300 hover:bg-pink-50 transition"
                    >
                        <svg class="w-5 h-5 text-[#E83E78]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 3h2l2.2 11.2a2 2 0 002 1.6h8.9a2 2 0 002-1.6L22 7H6" />
                            <circle cx="10" cy="20" r="1" />
                            <circle cx="18" cy="20" r="1" />
                        </svg>

                        Cart

                        <span class="min-w-5 h-5 px-1 rounded-full bg-[#E83E78] text-white text-xs flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    </a>

                    <a
                        href="{{ route('customer.products') }}"
                        class="rounded-xl bg-[#E83E78] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#D82F70] transition shadow-sm"
                    >
                        Explore Products
                    </a>
                </div>

                {{-- Mobile menu button --}}
                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-pink-50 hover:text-[#E83E78]"
                    aria-label="Toggle navigation"
                >
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>

                    <svg x-cloak x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Mobile navigation --}}
            <div
                x-cloak
                x-show="mobileMenuOpen"
                x-transition
                class="md:hidden border-t border-pink-100 py-4 space-y-2"
            >

                <a
                    href="{{ route('customer.products') }}"
                    class="block rounded-lg px-4 py-3 text-sm font-medium
                    {{ request()->routeIs('customer.products') ? 'bg-pink-50 text-[#E83E78]' : 'text-gray-600 hover:bg-pink-50' }}"
                >
                    Shop
                </a>

                <a
                    href="{{ route('cart.index') }}"
                    class="flex items-center justify-between rounded-lg px-4 py-3 text-sm font-medium
                    {{ request()->routeIs('cart.*') ? 'bg-pink-50 text-[#E83E78]' : 'text-gray-600 hover:bg-pink-50' }}"
                >
                    <span>My Cart</span>

                    <span class="rounded-full bg-[#E83E78] px-2 py-0.5 text-xs text-white">
                        {{ $cartCount }}
                    </span>
                </a>

                <a
                    href="{{ route('customer.orders') }}"
                    class="block rounded-lg px-4 py-3 text-sm font-medium
                    {{ request()->routeIs('customer.orders', 'orders.show') ? 'bg-pink-50 text-[#E83E78]' : 'text-gray-600 hover:bg-pink-50' }}"
                >
                    My Orders
                </a>

            </div>

        </div>
    </header>

    {{-- Page content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- PWA Installation Banner --}}
    <div
        id="pwa-install-banner"
        hidden
        class="fixed bottom-4 left-4 right-4 z-50 mx-auto max-w-md
            rounded-2xl border border-pink-100 bg-white p-4 shadow-xl"
    >
        <div class="flex items-center gap-3">

            <img
                src="{{ asset('pwa-icon.svg') }}"
                alt="SoftLocks"
                class="h-12 w-12 rounded-xl"
            >

            <div class="min-w-0 flex-1">
                <p class="font-semibold text-gray-800">
                    Install SoftLocks
                </p>

                <p id="pwa-install-message" class="text-xs text-gray-500">
                    Add SoftLocks to your home screen.
                </p>
            </div>

            <button
                type="button"
                id="pwa-install-button"
                hidden
                class="rounded-xl bg-[#E83E78] px-4 py-2
                    text-sm font-semibold text-white"
            >
                Install
            </button>

            <button
                type="button"
                id="pwa-install-close"
                class="rounded-lg px-2 py-1 text-gray-400 hover:bg-pink-50"
                aria-label="Close installation message"
            >
                &times;
            </button>

        </div>
    </div>

    {{-- Footer --}}
    <footer class="mt-16 border-t border-pink-100 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">

                <div class="text-center sm:text-left">
                    <span class="brand-font text-xl text-[#E83E78]">SoftLocks</span>
                    <p class="mt-1 text-xs text-gray-500">
                        Beauty, elegance and style.
                    </p>
                </div>

                <p class="text-xs text-gray-400 text-center">
                    &copy; {{ date('Y') }} SoftLocks. All rights reserved.
                </p>

            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const banner = document.getElementById('pwa-install-banner');
            const installButton = document.getElementById('pwa-install-button');
            const closeButton = document.getElementById('pwa-install-close');
            const message = document.getElementById('pwa-install-message');

            let deferredPrompt = null;
            let reloaded = false;

            // Register the service worker.
            if ('serviceWorker' in navigator) {

                const hadController = !!navigator.serviceWorker.controller;

                navigator.serviceWorker.register('/sw.js', {
                    scope: '/'
                })
                .then((registration) => {
                    console.log('SoftLocks service worker registered.');

                    // Check whether a newer service worker is available.
                    registration.update();
                })
                .catch((error) => {
                    console.error('Service worker registration failed:', error);
                });

                // Reload when an updated service worker takes control.
                navigator.serviceWorker.addEventListener('controllerchange', () => {

                    if (hadController && !reloaded) {
                        reloaded = true;
                        window.location.reload();
                    }

                });
            }

            // Check if the app is already installed.
            const isStandalone =
                window.matchMedia('(display-mode: standalone)').matches ||
                window.navigator.standalone === true;

            if (isStandalone) {
                banner.hidden = true;
                return;
            }

            // Android and supported desktop browsers.
            window.addEventListener('beforeinstallprompt', (event) => {

                event.preventDefault();

                deferredPrompt = event;

                banner.hidden = false;  
                installButton.hidden = false;

                message.textContent = 'Install our app for quick access to SoftLocks.';

            });

            // Installation button.
            installButton.addEventListener('click', async () => {

                if (!deferredPrompt) {
                    return;
                }

                deferredPrompt.prompt();

                const result = await deferredPrompt.userChoice;

                if (result.outcome === 'accepted') {
                    console.log('SoftLocks installation accepted.');
                }

                deferredPrompt = null;
                banner.hidden = true;

            });

            // iPhone and iPad installation instructions.
            const isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent);

            if (isIOS && !isStandalone) {

                banner.hidden = false;
                installButton.hidden = true;

                message.textContent =
                    'Tap Share in Safari, then select "Add to Home Screen".';
            }

            // Close the banner.
            closeButton.addEventListener('click', () => {
                banner.hidden = true;
            });

            // Hide the banner after successful installation.
            window.addEventListener('appinstalled', () => {
                banner.hidden = true;
                deferredPrompt = null;
            });

        });
    </script>
</body>
</html>

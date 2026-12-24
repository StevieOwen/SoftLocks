<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager/Admin Login | Softlocsplug</title>
    <link rel="manifest" href="{{ asset('staff.webmanifest') }}">
    <meta name="theme-color" content="#E83E78">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="SoftLocks Staff">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .font-display {
            font-family: 'Playfair Display', serif;
        }

        .font-brand {
            font-family: 'Pacifico', cursive;
        }
    </style>
</head>

<body class="min-h-screen bg-[#FFF1F4] text-[#292326]">

    <main class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">

        <div class="w-full max-w-5xl overflow-hidden rounded-[28px] bg-white shadow-[0_15px_60px_rgba(216,47,112,0.10)] lg:grid lg:grid-cols-2">

            {{-- Left branding panel --}}
            <section class="relative hidden min-h-[620px] flex-col justify-between overflow-hidden bg-[#FFE7ED] p-12 lg:flex">

                <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-[#FAD5DF] opacity-70"></div>
                <div class="absolute -bottom-24 -left-20 h-80 w-80 rounded-full bg-[#FAD5DF] opacity-60"></div>

                <div class="relative z-10">
                    <a href="/" class="font-brand text-3xl text-[#E83E78]">
                        Softlocsplug
                    </a>
                    <p class="mt-2 text-xs font-medium uppercase tracking-[0.25em] text-[#B96B83]">
                        Beauty begins with confidence
                    </p>
                </div>

                <div class="relative z-10 max-w-sm">
                    <span class="mb-5 inline-block rounded-full bg-white/70 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-[#D82F70]">
                        Manager workspace
                    </span>

                    <h1 class="font-display text-5xl font-bold leading-tight text-[#292326]">
                        Welcome back to your
                        <span class="text-[#E83E78]">beautiful</span>
                        business.
                    </h1>

                    <p class="mt-6 text-sm leading-7 text-[#765C66]">
                        Manage your products, orders, customers and daily operations
                        from one simple workspace.
                    </p>
                </div>

                <div class="relative z-10 flex items-center justify-between text-xs text-[#9B7482]">
                    <span>© {{ date('Y') }} Softlocsplug</span>
                    <span>Beauty. Quality. Confidence.</span>
                </div>
            </section>

            {{-- Login form --}}
            <section class="flex items-center justify-center px-6 py-12 sm:px-12 lg:px-14">

                <div class="w-full max-w-md">

                    {{-- Mobile brand --}}
                    <div class="mb-10 text-center lg:hidden">
                        <a href="/" class="font-brand text-3xl text-[#E83E78]">
                            Softlocsplug
                        </a>
                        <p class="mt-2 text-xs uppercase tracking-widest text-[#B96B83]">
                            Manager workspace
                        </p>
                    </div>

                    <div class="mb-9">
                        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FFE7ED] text-[#E83E78]">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-6 w-6"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5.5 20a6.5 6.5 0 0113 0"/>
                            </svg>
                        </div>

                        <h2 class="font-display text-3xl font-bold text-[#292326]">
                            Sign in
                        </h2>

                        <p class="mt-2 text-sm text-[#927D85]">
                            Enter your credentials to access your dashboard.
                        </p>
                    </div>

                    {{-- Session status --}}
                    @if (session('status'))
                        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- Login errors --}}
                    @if ($errors->any())
                        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600">
                            <p class="font-semibold">Unable to sign in.</p>
                            <ul class="mt-1 list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
                        @csrf

                        {{-- Email --}}
                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                                Email address
                            </label>

                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#B99BA5]">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M3 7l9 6 9-6"/>
                                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    </svg>
                                </span>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email') }}"
                                    placeholder="name@example.com"
                                    autocomplete="email"
                                    required
                                    autofocus
                                    class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] py-3.5 pl-12 pr-4 text-sm text-[#292326] outline-none transition placeholder:text-[#BBAAB0] focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10"
                                >
                            </div>
                        </div>

                        {{-- Password --}}
                        <div>
                            <div class="mb-2 flex items-center justify-between">
                                <label for="password" class="block text-sm font-medium text-[#4B3D43]">
                                    Password
                                </label>

                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}"
                                       class="text-xs font-medium text-[#D82F70] transition hover:text-[#B91F5B]">
                                        Forgot password?
                                    </a>
                                @endif
                            </div>

                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#B99BA5]">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.7">
                                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M8 10V7a4 4 0 118 0v3"/>
                                    </svg>
                                </span>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                    required
                                    class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] py-3.5 pl-12 pr-12 text-sm text-[#292326] outline-none transition placeholder:text-[#BBAAB0] focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10"
                                >

                                <button
                                    type="button"
                                    id="togglePassword"
                                    class="absolute inset-y-0 right-0 flex items-center px-4 text-[#B99BA5] transition hover:text-[#E83E78]"
                                    aria-label="Show password"
                                >
                                    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor"
                                         stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Remember me --}}
                        <div class="flex items-center">
                            <input
                                type="checkbox"
                                name="remember"
                                id="remember"
                                class="h-4 w-4 rounded border-[#E8DDE1] text-[#E83E78] focus:ring-[#E83E78]"
                            >
                            <label for="remember" class="ml-2.5 text-sm text-[#927D85]">
                                Remember me
                            </label>
                        </div>

 ```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manager/Admin Login | SoftLocks</title>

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

    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .font-display {
            font-family: 'Playfair Display', serif;
        }

        .font-brand {
            font-family: 'Pacifico', cursive;
        }
    </style>
</head>

<body class="min-h-screen bg-[#FFF1F4] text-[#292326]">

    <main class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">

        <div class="w-full max-w-5xl overflow-hidden rounded-[28px] bg-white shadow-[0_15px_60px_rgba(216,47,112,0.10)] lg:grid lg:grid-cols-2">

            {{-- Left branding panel --}}
            <section class="relative hidden min-h-[620px] flex-col justify-between overflow-hidden bg-[#FFE7ED] p-12 lg:flex">

                <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-[#FAD5DF] opacity-70"></div>
                <div class="absolute -bottom-24 -left-20 h-80 w-80 rounded-full bg-[#FAD5DF] opacity-60"></div>

                <div class="relative z-10">
                    <a href="/" class="font-brand text-3xl text-[#E83E78]">
                        Softlocsplug
                    </a>

                    <p class="mt-2 text-xs font-medium uppercase tracking-[0.25em] text-[#B96B83]">
                        Beauty begins with confidence
                    </p>
                </div>

                <div class="relative z-10 max-w-sm">

                    <span class="mb-5 inline-block rounded-full bg-white/70 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-[#D82F70]">
                        Manager / Admin workspace
                    </span>

                    <h1 class="font-display text-5xl font-bold leading-tight text-[#292326]">
                        Welcome back to your
                        <span class="text-[#E83E78]">beautiful</span>
                        business.
                    </h1>

                    <p class="mt-6 text-sm leading-7 text-[#765C66]">
                        Manage your products, orders, inventory and business
                        operations from one simple workspace.
                    </p>
                </div>

                <div class="relative z-10 flex items-center justify-between text-xs text-[#9B7482]">
                    <span>© {{ date('Y') }} Softlocsplug</span>
                    <span>Beauty. Quality. Confidence.</span>
                </div>

            </section>

            {{-- Login form --}}
            <section class="flex items-center justify-center px-6 py-12 sm:px-12 lg:px-14">

                <div class="w-full max-w-md">

                    {{-- Mobile brand --}}
                    <div class="mb-10 text-center lg:hidden">
                        <a href="/" class="font-brand text-3xl text-[#E83E78]">
                            Softlocsplug
                        </a>

                        <p class="mt-2 text-xs uppercase tracking-widest text-[#B96B83]">
                            Manager / Admin workspace
                        </p>
                    </div>

                    <div class="mb-9">

                        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FFE7ED] text-[#E83E78]">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-6 w-6"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.7">

                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>

                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5.5 20a6.5 6.5 0 0113 0"/>

                            </svg>

                        </div>

                        <h2 class="font-display text-3xl font-bold text-[#292326]">
                            Sign in
                        </h2>

                        <p class="mt-2 text-sm text-[#927D85]">
                            Enter your credentials to access your dashboard.
                        </p>

                    </div>

                    {{-- Session status --}}
                    @if (session('status'))
                        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- Login errors --}}
                    @if ($errors->any())
                        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600">

                            <p class="font-semibold">
                                Unable to sign in.
                            </p>

                            <ul class="mt-1 list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>
                    @endif

                    {{-- Login form --}}
                    <form action="{{ route('login.store') }}" method="POST" class="space-y-5">

                        @csrf

                        {{-- Email --}}
                        <div>

                            <label for="email" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                                Email address
                            </label>

                            <div class="relative">

                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#B99BA5]">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.7">

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M3 7l9 6 9-6"/>

                                        <rect x="3" y="5" width="18" height="14" rx="2"/>

                                    </svg>

                                </span>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email') }}"
                                    placeholder="name@example.com"
                                    autocomplete="email"
                                    required
                                    autofocus
                                    class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] py-3.5 pl-12 pr-4 text-sm text-[#292326] outline-none transition placeholder:text-[#BBAAB0] focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10"
                                >

                            </div>

                        </div>

                        {{-- Password --}}
                        <div>

                            <div class="mb-2 flex items-center justify-between">

                                <label for="password" class="block text-sm font-medium text-[#4B3D43]">
                                    Password
                                </label>

                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}"
                                       class="text-xs font-medium text-[#D82F70] transition hover:text-[#B91F5B]">
                                        Forgot password?
                                    </a>
                                @endif

                            </div>

                            <div class="relative">

                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#B99BA5]">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.7">

                                        <rect x="4" y="10" width="16" height="11" rx="2"/>

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M8 10V7a4 4 0 118 0v3"/>

                                    </svg>

                                </span>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                    required
                                    class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] py-3.5 pl-12 pr-12 text-sm text-[#292326] outline-none transition placeholder:text-[#BBAAB0] focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10"
                                >

                                <button
                                    type="button"
                                    id="togglePassword"
                                    class="absolute inset-y-0 right-0 flex items-center px-4 text-[#B99BA5] transition hover:text-[#E83E78]"
                                    aria-label="Show password"
                                >

                                    <svg id="eyeIcon"
                                         xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.7">

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>

                                        <circle cx="12" cy="12" r="3"/>

                                    </svg>

                                </button>

                            </div>

                        </div>

                        {{-- Remember me --}}
                        <div class="flex items-center">

                            <input
                                type="checkbox"
                                name="remember"
                                id="remember"
                                class="h-4 w-4 rounded border-[#E8DDE1] text-[#E83E78] focus:ring-[#E83E78]"
                            >

                            <label for="remember" class="ml-2.5 text-sm text-[#927D85]">
                                Remember me
                            </label>

                        </div>

                        {{-- Submit --}}
                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#E83E78] px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#E83E78]/20 transition duration-200 hover:-translate-y-0.5 hover:bg-[#D82F70] hover:shadow-xl hover:shadow-[#E83E78]/25 focus:outline-none focus:ring-4 focus:ring-[#E83E78]/20"
                        >

                            Sign in to dashboard

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-4 w-4"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 12h14m-6-6l6 6-6 6"/>

                            </svg>

                        </button>

                    </form>

                    <div class="mt-9 border-t border-[#F2E8EC] pt-6 text-center">

                        <p class="text-xs leading-6 text-[#A18D95]">
                            This area is reserved for authorized Softlocsplug
                            administrators and managers.
                        </p>

                    </div>

                </div>

            </section>

        </div>

    </main>

    {{-- Staff PWA installation prompt --}}
    @include('partials.staff-pwa-install')

    {{-- Password visibility --}}
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            togglePassword.setAttribute(
                'aria-label',
                isPassword ? 'Hide password' : 'Show password'
            );
        });
    </script>

</body>
</html>

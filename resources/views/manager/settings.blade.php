
<x-manager-layout>
    <div class="max-w-6xl mx-auto space-y-6">

        {{-- Page Header --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Settings</h1>
            <p class="text-sm text-gray-500 mt-1">
                Manage your personal information and account security.
            </p>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700">
                <i class="fa-solid fa-circle-check"></i>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        {{-- General Validation Errors --}}
        @if($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
                <div class="flex items-center gap-2 font-semibold mb-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>Please correct the following errors:</span>
                </div>

                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Profile Overview --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-2xl font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="flex-1">
                    <h2 class="text-lg font-bold text-gray-900">
                        {{ $user->name }}
                    </h2>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>

                    <div class="flex items-center gap-2 mt-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                            {{ ucfirst($user->role) }}
                        </span>

                        @if($user->is_active === 'yes')
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                                Active account
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                                Inactive account
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Personal Information --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <div>
                        <h2 class="font-bold text-gray-900">Personal Information</h2>
                        <p class="text-sm text-gray-500">
                            Update your name and email address.
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ route('manager.update', $user->user_id) }}"
                  method="POST"
                  class="p-6 space-y-5">

                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Full name
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none @error('name') border-red-500 @enderror"
                            placeholder="Enter your full name"
                        >

                        @error('name')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none @error('email') border-red-500 @enderror"
                            placeholder="Enter your email address"
                        >

                        @error('email')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="flex justify-end pt-2">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition"
                    >
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        {{-- Password and Security --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="fa-solid fa-lock"></i>
                    </div>

                    <div>
                        <h2 class="font-bold text-gray-900">Password and Security</h2>
                        <p class="text-sm text-gray-500">
                            Change your account password.
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ route('manager.update_password', $user->user_id) }}"
                  method="POST"
                  class="p-6 space-y-5">

                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Current Password --}}
                    <div class="md:col-span-2">
                        <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2">
                            Current password
                        </label>

                        <div class="relative">
                            <input
                                type="password"
                                id="current_password"
                                name="current_password"
                                required
                                autocomplete="current-password"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 pr-12 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none @error('current_password') border-red-500 @enderror"
                                placeholder="Enter your current password"
                            >

                            <button
                                type="button"
                                onclick="togglePassword('current_password', this)"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700"
                            >
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>

                        @error('current_password')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- New Password --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            New password
                        </label>

                        <div class="relative">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 pr-12 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none @error('password') border-red-500 @enderror"
                                placeholder="Enter a new password"
                            >

                            <button
                                type="button"
                                onclick="togglePassword('password', this)"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700"
                            >
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>

                        @error('password')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                        <p class="text-xs text-gray-400 mt-1">
                            Use at least 8 characters.
                        </p>
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                            Confirm new password
                        </label>

                        <div class="relative">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 pr-12 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none"
                                placeholder="Confirm your new password"
                            >

                            <button
                                type="button"
                                onclick="togglePassword('password_confirmation', this)"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700"
                            >
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                </div>

                <div class="flex justify-end pt-2">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition"
                    >
                        <i class="fa-solid fa-key"></i>
                        Update Password
                    </button>
                </div>
            </form>
        </div>

        {{-- Account Information --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <div>
                        <h2 class="font-bold text-gray-900">Account Information</h2>
                        <p class="text-sm text-gray-500">
                            Information about your account and access.
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">

                <div>
                    <p class="text-xs text-gray-500 mb-1">Account role</p>
                    <p class="text-sm font-semibold text-gray-900">
                        {{ ucfirst($user->role) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Account status</p>
                    <p class="text-sm font-semibold {{ $user->is_active === 'yes' ? 'text-green-600' : 'text-red-600' }}">
                        {{ ucfirst($user->is_active) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Member since</p>
                    <p class="text-sm font-semibold text-gray-900">
                        {{ $user->created_at?->format('F d, Y') ?? 'Not available' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Email verification</p>
                    <p class="text-sm font-semibold {{ $user->email_verified_at ? 'text-green-600' : 'text-amber-600' }}">
                        {{ $user->email_verified_at ? 'Verified' : 'Not verified' }}
                    </p>
                </div>

            </div>
        </div>

    </div>

    {{-- Password Visibility Script --}}
    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</x-manager-layout>

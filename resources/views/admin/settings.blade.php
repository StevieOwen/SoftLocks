
<x-admin-layout title="Account Settings">

    <div class="mx-auto max-w-4xl space-y-7">

        {{-- Page heading --}}
        <div>
            <h1 class="text-2xl font-semibold text-[#292326]">
                Account Settings
            </h1>
            <p class="mt-1 text-sm text-[#927D85]">
                Manage your personal information and account security.
            </p>
        </div>

        {{-- Success / error messages --}}
        @if(session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Profile overview --}}
        <div class="rounded-2xl border border-[#F0E4E8] bg-white p-6 shadow-sm">
            <div class="flex flex-col items-center gap-4 sm:flex-row">

                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#FFE7ED] text-2xl font-semibold text-[#D82F70]">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="text-center sm:text-left">
                    <h2 class="text-lg font-semibold text-[#292326]">
                        {{ auth()->user()->name }}
                    </h2>

                    <p class="mt-1 text-sm text-[#927D85]">
                        {{ auth()->user()->email }}
                    </p>

                    <span class="mt-2 inline-flex rounded-full bg-[#FFF1F4] px-3 py-1 text-xs font-medium text-[#D82F70]">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>

            </div>
        </div>

        {{-- Personal information --}}
        <div class="overflow-hidden rounded-2xl border border-[#F0E4E8] bg-white shadow-sm">

            <div class="border-b border-[#F2E8EC] px-6 py-5">
                <h2 class="font-semibold text-[#292326]">
                    Personal Information
                </h2>
                <p class="mt-1 text-xs text-[#A18D95]">
                    Update your name and email address.
                </p>
            </div>

            <form action="{{ route('admin.settings.update') }}"
                  method="POST"
                  class="space-y-5 p-6">

                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        Full name
                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', auth()->user()->name) }}"
                           required
                           maxlength="255"
                           class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">

                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        Email address
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', auth()->user()->email) }}"
                           required
                           maxlength="255"
                           class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">

                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end border-t border-[#F2E8EC] pt-5">
                    <button type="submit"
                            class="rounded-xl bg-[#E83E78] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#D82F70]">
                        Save Changes
                    </button>
                </div>

            </form>
        </div>

        {{-- Password settings --}}
        <div class="overflow-hidden rounded-2xl border border-[#F0E4E8] bg-white shadow-sm">

            <div class="border-b border-[#F2E8EC] px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FFF1F4] text-[#E83E78]">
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
                    </div>

                    <div>
                        <h2 class="font-semibold text-[#292326]">
                            Change Password
                        </h2>
                        <p class="mt-1 text-xs text-[#A18D95]">
                            Keep your account secure with a strong password.
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.settings.password') }}"
                  method="POST"
                  class="space-y-5 p-6">

                @csrf
                @method('PATCH')

                <div>
                    <label for="current_password" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        Current password
                    </label>

                    <input type="password"
                           id="current_password"
                           name="current_password"
                           required
                           autocomplete="current-password"
                           placeholder="Enter your current password"
                           class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">

                    @error('current_password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        New password
                    </label>

                    <input type="password"
                           id="password"
                           name="password"
                           required
                           autocomplete="new-password"
                           placeholder="Enter your new password"
                           class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">

                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        Confirm new password
                    </label>

                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           autocomplete="new-password"
                           placeholder="Confirm your new password"
                           class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">
                </div>

                <div class="rounded-xl bg-[#FFF8FA] p-4">
                    <p class="text-xs leading-5 text-[#927D85]">
                        For your security, you must provide your current password
                        before setting a new one.
                    </p>
                </div>

                <div class="flex justify-end border-t border-[#F2E8EC] pt-5">
                    <button type="submit"
                            class="rounded-xl bg-[#E83E78] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#D82F70]">
                        Update Password
                    </button>
                </div>

            </form>
        </div>

    </div>

</x-admin-layout>

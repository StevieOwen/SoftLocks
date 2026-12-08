
<x-admin-layout title="Dashboard">

    @php
        $totalUsers = \App\Models\User::count();
        $activeUsers = \App\Models\User::where('is_active', true)->count();
        $adminUsers = \App\Models\User::where('role', 'admin')->count();
        $managerUsers = \App\Models\User::where('role', 'manager')->count();
    @endphp

    <div class="space-y-8">

        {{-- Welcome --}}
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">
                Welcome back, {{ auth()->user()->name }}!
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Here's an overview of your Softlocsplug administration activity.
            </p>
        </div>

        {{-- Overview Cards --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Total Users</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-pink-50 text-pink-600">
                        <i data-lucide="users" class="h-5 w-5"></i>
                    </span>
                </div>
                <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $totalUsers }}</p>
                <p class="mt-1 text-xs text-gray-400">Registered system users</p>
            </div>

            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Active Users</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-600">
                        <i data-lucide="user-check" class="h-5 w-5"></i>
                    </span>
                </div>
                <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $activeUsers }}</p>
                <p class="mt-1 text-xs text-gray-400">Currently active accounts</p>
            </div>

            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Administrators</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <i data-lucide="shield-check" class="h-5 w-5"></i>
                    </span>
                </div>
                <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $adminUsers }}</p>
                <p class="mt-1 text-xs text-gray-400">Administrator accounts</p>
            </div>

            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Managers</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                        <i data-lucide="user-round" class="h-5 w-5"></i>
                    </span>
                </div>
                <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $managerUsers }}</p>
                <p class="mt-1 text-xs text-gray-400">Manager accounts</p>
            </div>

        </div>

        {{-- Audit Logs --}}
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

            <div class="flex flex-col gap-3 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Audit Logs</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Recent activities performed across the system.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-pink-50 px-3 py-1.5 text-xs font-medium text-pink-700">
                    <span class="h-2 w-2 rounded-full bg-pink-500"></span>
                    {{ $audits->total() }} total activities
                </span>
            </div>

            @if($audits->isEmpty())

                <div class="px-6 py-16 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-50 text-gray-400">
                        <i data-lucide="clipboard-list" class="h-7 w-7"></i>
                    </div>
                    <h3 class="mt-4 text-sm font-semibold text-gray-900">
                        No audit activity yet
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        System activities will appear here when users perform actions.
                    </p>
                </div>

            @else

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="whitespace-nowrap px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Activity
                                </th>
                                <th class="whitespace-nowrap px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Description
                                </th>
                                <th class="whitespace-nowrap px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Entity
                                </th>
                                <th class="whitespace-nowrap px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Date & Time
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach($audits as $audit)
                                <tr class="transition hover:bg-gray-50/70">

                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center rounded-lg bg-pink-50 px-2.5 py-1 text-xs font-medium text-pink-700">
                                            {{ str($audit->action)->replace('_', ' ')->title() }}
                                        </span>
                                    </td>

                                    <td class="min-w-[250px] px-6 py-4">
                                        <p class="text-sm text-gray-700">
                                            {{ $audit->description }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-700">
                                            {{ $audit->entity_type ?? '—' }}
                                        </div>

                                        @if($audit->entity_id)
                                            <p class="mt-1 text-xs text-gray-400">
                                                ID: {{ $audit->entity_id }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <p class="text-sm font-medium text-gray-700">
                                            {{ $audit->created_at->format('d M Y') }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">
                                            {{ $audit->created_at->format('h:i A') }}
                                        </p>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="flex flex-col gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">

                    <p class="text-sm text-gray-500">
                        Showing
                        <span class="font-medium text-gray-700">{{ $audits->firstItem() }}</span>
                        to
                        <span class="font-medium text-gray-700">{{ $audits->lastItem() }}</span>
                        of
                        <span class="font-medium text-gray-700">{{ $audits->total() }}</span>
                        activities
                    </p>

                    <div>
                        {{ $audits->links() }}
                    </div>

                </div>

            @endif

        </div>

    </div>

</x-admin-layout>

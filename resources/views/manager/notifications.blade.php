
<x-manager-layout>
    <div class="space-y-6">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Notifications</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Stay updated on orders, purchases, inventory and business activities.
                </p>
            </div>

            @if($unreadNotifications > 0)
                <form action="{{ route('manager.notifications.read_all') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-indigo-600 px-4 py-2.5 text-sm font-semibold text-indigo-600 hover:bg-indigo-50"
                    >
                        <i class="fa-solid fa-check-double"></i>
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>


        {{-- FLASH MESSAGE --}}
        @if(session('success'))
            <div class="flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-center gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif


        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">All notifications</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                        <i class="fa-solid fa-bell"></i>
                    </span>
                </div>

                <p class="mt-3 text-2xl font-bold text-gray-900">
                    {{ number_format($totalNotifications) }}
                </p>
                <p class="mt-1 text-xs text-gray-500">Total notifications received</p>
            </div>


            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Unread</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                </div>

                <p class="mt-3 text-2xl font-bold text-gray-900">
                    {{ number_format($unreadNotifications) }}
                </p>
                <p class="mt-1 text-xs text-gray-500">Notifications awaiting attention</p>
            </div>


            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Read</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50 text-green-600">
                        <i class="fa-solid fa-envelope-open"></i>
                    </span>
                </div>

                <p class="mt-3 text-2xl font-bold text-gray-900">
                    {{ number_format($readNotifications) }}
                </p>
                <p class="mt-1 text-xs text-gray-500">Notifications already viewed</p>
            </div>

        </div>


        {{-- SEARCH AND FILTER --}}
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">

            <form action="{{ route('manager.notifications') }}" method="GET"
                  class="flex flex-col gap-3 sm:flex-row">

                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search notifications..."
                        class="w-full rounded-lg border border-gray-300 py-2.5 pl-10 pr-4 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <select
                    name="filter"
                    class="rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 sm:w-48"
                >
                    <option value="all" @selected(request('filter', 'all') === 'all')>
                        All notifications
                    </option>
                    <option value="unread" @selected(request('filter') === 'unread')>
                        Unread only
                    </option>
                    <option value="read" @selected(request('filter') === 'read')>
                        Read only
                    </option>
                </select>

                <button
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
                >
                    Filter
                </button>

                @if(request()->hasAny(['search', 'filter']) && (request('search') || request('filter') !== 'all'))
                    <a
                        href="{{ route('manager.notifications') }}"
                        class="rounded-lg border border-gray-300 px-4 py-2.5 text-center text-sm font-medium text-gray-600 hover:bg-gray-50"
                    >
                        Reset
                    </a>
                @endif

            </form>

        </div>


        {{-- NOTIFICATION LIST --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
                <div>
                    <h2 class="font-semibold text-gray-900">Recent notifications</h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Your latest business updates and alerts.
                    </p>
                </div>

                <span class="text-xs font-medium text-gray-500">
                    {{ $notifications->total() }} results
                </span>
            </div>


            @if($notifications->isEmpty())

                <div class="px-6 py-16 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                        <i class="fa-solid fa-bell-slash text-xl"></i>
                    </div>

                    <h3 class="mt-4 font-semibold text-gray-900">
                        No notifications found
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        @if(request('filter') === 'unread')
                            You have no unread notifications.
                        @elseif(request('filter') === 'read')
                            You have no read notifications.
                        @else
                            New notifications will appear here when there are business updates.
                        @endif
                    </p>
                </div>

            @else

                <div class="divide-y divide-gray-100">

                    @foreach($notifications as $notification)

                        <div class="flex flex-col gap-4 px-5 py-5 transition hover:bg-gray-50 sm:flex-row sm:items-start">

                            {{-- ICON --}}
                            <div class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-xl
                                {{ $notification->is_read ? 'bg-gray-100 text-gray-500' : 'bg-indigo-100 text-indigo-600' }}">

                                <i class="fa-solid fa-bell text-lg"></i>

                                @if(!$notification->is_read)
                                    <span class="absolute -right-1 -top-1 h-3 w-3 rounded-full border-2 border-white bg-indigo-600"></span>
                                @endif
                            </div>


                            {{-- NOTIFICATION CONTENT --}}
                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-sm font-semibold {{ $notification->is_read ? 'text-gray-700' : 'text-gray-900' }}">
                                        {{ $notification->title }}
                                    </h3>

                                    @if(!$notification->is_read)
                                        <span class="rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-medium text-indigo-700">
                                            New
                                        </span>
                                    @endif

                                    <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600">
                                        {{ ucfirst(str_replace('_', ' ', $notification->type)) }}
                                    </span>
                                </div>

                                <p class="mt-2 text-sm leading-6 text-gray-600">
                                    {{ $notification->message }}
                                </p>

                                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-gray-400">

                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="fa-regular fa-clock"></i>
                                        {{ $notification->created_at->diffForHumans() }}
                                    </span>

                                    <span>
                                        {{ $notification->created_at->format('d M Y, h:i A') }}
                                    </span>

                                    @if($notification->related_type && $notification->related_id)
                                        <span class="inline-flex items-center gap-1.5">
                                            <i class="fa-solid fa-link"></i>
                                            {{ class_basename($notification->related_type) }}
                                            #{{ $notification->related_id }}
                                        </span>
                                    @endif

                                </div>
                            </div>


                            {{-- ACTION --}}
                            <div class="flex shrink-0 items-center sm:justify-end">

                                @if(!$notification->is_read)
                                    <form
                                        action="{{ route('manager.notifications.read', $notification) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-600 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-600"
                                        >
                                            <i class="fa-solid fa-check"></i>
                                            Mark as read
                                        </button>
                                    </form>
                                @else
                                    <span class="inline-flex items-center gap-2 text-xs font-medium text-green-600">
                                        <i class="fa-solid fa-check-double"></i>
                                        Read
                                    </span>
                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>

                {{-- PAGINATION --}}
                <div class="border-t border-gray-200 px-5 py-4">
                    {{ $notifications->links() }}
                </div>

            @endif

        </div>

    </div>
</x-manager-layout>


<x-manager-layout title="Dashboard">

    <div class="space-y-8">

        {{-- Welcome --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="heading-font text-2xl font-semibold text-[#292326]">
                    Welcome back, {{ auth()->user()->name }}!
                </h1>
                <p class="mt-2 text-sm text-gray-500">
                    Here's an overview of your business performance.
                </p>
            </div>

            <div class="flex items-center gap-2 text-sm text-gray-500">
                <i data-lucide="calendar-days" class="h-4 w-4 text-[#E83E78]"></i>
                {{ now()->format('l, d F Y') }}
            </div>
        </div>

        {{-- Financial Overview --}}
        <section>
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-gray-800">
                    Financial Overview
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Your sales performance, profitability and expenses.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                {{-- Total Sales --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Total Sales</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-pink-50 text-[#E83E78]">
                            <i data-lucide="chart-no-axes-combined" class="h-5 w-5"></i>
                        </span>
                    </div>

                    <p class="mt-4 text-2xl font-semibold text-gray-900">
                        {{ number_format($stats['total_sales'], 2) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Revenue from recorded payments
                    </p>
                </div>

                {{-- Net Profit --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Net Profit</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <i data-lucide="wallet" class="h-5 w-5"></i>
                        </span>
                    </div>

                    <p class="mt-4 text-2xl font-semibold {{ $stats['net_profit'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ number_format($stats['net_profit'], 2) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Sales minus product costs and expenses
                    </p>
                </div>

                {{-- ROI --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Return on Investment</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                            <i data-lucide="trending-up" class="h-5 w-5"></i>
                        </span>
                    </div>

                    <p class="mt-4 text-2xl font-semibold {{ $stats['roi'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ number_format($stats['roi'], 2) }}%
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Net profit relative to costs incurred
                    </p>
                </div>

                {{-- Total Expenses --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Total Expenses</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                            <i data-lucide="receipt-text" class="h-5 w-5"></i>
                        </span>
                    </div>

                    <p class="mt-4 text-2xl font-semibold text-gray-900">
                        {{ number_format($stats['total_expenses'], 2) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Recorded operating expenses
                    </p>
                </div>

                {{-- Cost of Goods Sold --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Cost of Goods Sold</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <i data-lucide="package-check" class="h-5 w-5"></i>
                        </span>
                    </div>

                    <p class="mt-4 text-2xl font-semibold text-gray-900">
                        {{ number_format($costOfGoodsSold ?? 0, 2) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Product costs associated with paid orders
                    </p>
                </div>

                {{-- Total Orders --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Total Orders</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <i data-lucide="shopping-bag" class="h-5 w-5"></i>
                        </span>
                    </div>

                    <p class="mt-4 text-2xl font-semibold text-gray-900">
                        {{ number_format($stats['total_orders']) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        All non-cancelled orders
                    </p>
                </div>

            </div>
        </section>

        {{-- Products and Inventory --}}
        <section>
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-gray-800">
                    Products & Inventory
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Overview of your products and current stock position.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                {{-- Total Products --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Total Products</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-pink-50 text-[#E83E78]">
                            <i data-lucide="package" class="h-5 w-5"></i>
                        </span>
                    </div>

                    <p class="mt-4 text-2xl font-semibold text-gray-900">
                        {{ number_format($stats['total_products']) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Products registered in the system
                    </p>
                </div>

                {{-- Active Products --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Active Products</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <i data-lucide="package-check" class="h-5 w-5"></i>
                        </span>
                    </div>

                    <p class="mt-4 text-2xl font-semibold text-gray-900">
                        {{ number_format($stats['active_products']) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Products currently available in the store
                    </p>
                </div>

                {{-- Inventory Value --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Inventory Value</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <i data-lucide="warehouse" class="h-5 w-5"></i>
                        </span>
                    </div>

                    <p class="mt-4 text-2xl font-semibold text-gray-900">
                        {{ number_format($stats['inventory_value'], 2) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Estimated value of current stock at unit cost
                    </p>
                </div>

                {{-- Low Stock --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Low-Stock Products</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600">
                            <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                        </span>
                    </div>

                    <p class="mt-4 text-2xl font-semibold text-red-600">
                        {{ number_format($stats['low_stock_products']) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Products at or below their reorder point
                    </p>
                </div>

                {{-- Pending Orders --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Pending Orders</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <i data-lucide="clock" class="h-5 w-5"></i>
                        </span>
                    </div>

                    <p class="mt-4 text-2xl font-semibold text-gray-900">
                        {{ number_format($stats['pending_orders']) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Orders awaiting manager confirmation
                    </p>
                </div>

            </div>
        </section>

        {{-- Notifications --}}
        <section class="rounded-2xl border border-pink-100 bg-[#FFF1F4] p-6 sm:p-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                <div class="flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-[#E83E78] shadow-sm">
                        <i data-lucide="bell-ring" class="h-6 w-6"></i>
                    </div>

                    <div>
                        <h2 class="font-semibold text-gray-800">
                            Stay updated with your business
                        </h2>
                        <p class="mt-1 max-w-xl text-sm text-gray-500">
                            Check notifications for important order updates,
                            stock activities and other business alerts.
                        </p>
                    </div>
                </div>

                <a href="{{ route('manager.notifications') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#E83E78] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#D82F70]">
                    View Notifications
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>

            </div>
        </section>

    </div>

</x-manager-layout>

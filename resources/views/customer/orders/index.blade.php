
<x-customer-layout title="My Orders | SoftLocks">

    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <div class="mb-8">
            <p class="text-sm font-semibold text-[#E83E78] uppercase tracking-wider">
                Your purchases
            </p>

            <h1 class="text-3xl font-bold text-[#292326] mt-2">
                My Orders
            </h1>

            <p class="text-gray-500 mt-2">
                View your previous orders and monitor their progress.
            </p>
        </div>

        @if($orders->isEmpty())

            <div class="bg-white border border-pink-100 rounded-2xl p-12 text-center">
                <div class="w-16 h-16 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-5">
                    <i data-lucide="package" class="w-8 h-8 text-[#E83E78]"></i>
                </div>

                <h2 class="text-xl font-semibold text-[#292326]">
                    No orders yet
                </h2>

                <p class="text-gray-500 mt-2">
                    You haven't placed any orders yet.
                </p>

                <a href="{{ route('customer.products') }}"
                   class="inline-flex mt-6 px-6 py-3 bg-[#E83E78] text-white rounded-xl font-semibold hover:bg-[#D82F70] transition">
                    Explore Products
                </a>
            </div>

        @else

            <div class="space-y-5">

                @foreach($orders as $order)

                    @php
                        $statusStyles = [
                            'pending' => 'bg-yellow-50 text-yellow-700',
                            'confirmed' => 'bg-blue-50 text-blue-700',
                            'processing' => 'bg-indigo-50 text-indigo-700',
                            'ready' => 'bg-purple-50 text-purple-700',
                            'out for delivery' => 'bg-orange-50 text-orange-700',
                            'completed' => 'bg-green-50 text-green-700',
                            'cancelled' => 'bg-red-50 text-red-700',
                        ];

                        $statusClass = $statusStyles[$order->status]
                            ?? 'bg-gray-100 text-gray-700';
                    @endphp

                    <div class="bg-white border border-pink-100 rounded-2xl p-5 sm:p-6">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                            <div>
                                <p class="text-xs text-gray-400 uppercase tracking-wider">
                                    Order reference
                                </p>

                                <h2 class="font-bold text-[#292326] mt-1">
                                    {{ $order->reference }}
                                </h2>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $order->created_at->format('d M Y, h:i A') }}
                                </p>
                            </div>

                            <div>
                                <span class="inline-flex px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusClass }}">
                                    {{ \Illuminate\Support\Str::headline($order->status) }}
                                </span>
                            </div>

                        </div>

                        <div class="border-t border-pink-100 my-5"></div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">

                            <div>
                                <p class="text-xs text-gray-400">Products</p>
                                <p class="font-semibold text-[#292326] mt-1">
                                    {{ $order->items->sum('quantity') }} items
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400">Total amount</p>
                                <p class="font-semibold text-[#E83E78] mt-1">
                                    {{ number_format($order->total_amount, 2) }}
                                </p>
                            </div>

                            <div class="col-span-2 sm:col-span-1">
                                <p class="text-xs text-gray-400">Delivery method</p>
                                <p class="font-semibold text-[#292326] mt-1">
                                    {{ $order->delivery_method }}
                                </p>
                            </div>

                        </div>

                        <div class="mt-5 flex justify-end">
                            <a href="{{ route('orders.show', $order) }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 bg-pink-50 text-[#E83E78] rounded-xl font-semibold text-sm hover:bg-pink-100 transition">
                                View Order Details
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>

                    </div>

                @endforeach

            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>

        @endif

    </section>

</x-customer-layout>

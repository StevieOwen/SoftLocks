<x-customer-layout title="Order Details | SoftLocks">

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        @php
            $statusStyles = [
                'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                'confirmed' => 'bg-blue-50 text-blue-700 border-blue-200',
                'processing' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                'ready' => 'bg-purple-50 text-purple-700 border-purple-200',
                'out for delivery' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                'completed' => 'bg-green-50 text-green-700 border-green-200',
                'cancelled' => 'bg-red-50 text-red-700 border-red-200',
            ];

            $statusClass = $statusStyles[strtolower($order->status)] 
                ?? 'bg-gray-50 text-gray-700 border-gray-200';
        @endphp

        {{-- Order confirmation header --}}
        <div class="rounded-3xl border border-pink-100 bg-white p-6 sm:p-10 shadow-sm text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-pink-50 text-[#E83E78]">
                <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <p class="mt-5 text-xs font-semibold uppercase tracking-[0.18em] text-[#E83E78]">
                Order Successfully Submitted
            </p>

            <h1 class="heading-font mt-2 text-3xl sm:text-4xl font-bold text-[#292326]">
                Thank You for Your Order!
            </h1>

            <p class="mt-3 max-w-xl mx-auto text-sm leading-6 text-gray-500">
                Your order has been received. Our manager will contact you shortly
                to confirm product availability, delivery arrangements and payment.
            </p>

            <div class="mt-7 inline-flex flex-col sm:flex-row items-center gap-3 rounded-2xl border border-pink-100 bg-pink-50 px-6 py-4">
                <div class="text-center sm:text-left">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-500">
                        Order Reference
                    </p>

                    <p class="mt-1 text-lg font-bold tracking-wide text-[#E83E78]">
                        {{ $order->ref }}
                    </p>
                </div>

                <div class="hidden sm:block h-10 w-px bg-pink-200"></div>

                <div class="text-center sm:text-left">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-500">
                        Current Status
                    </p>

                    <span class="inline-flex mt-1 rounded-full border px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                        {{ \Illuminate\Support\Str::headline($order->status) }}
                    </span>
                </div>
            </div>

        </div>


        {{-- Order details --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8">

            {{-- Main information --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Ordered products --}}
                <section class="rounded-2xl border border-pink-100 bg-white p-5 sm:p-7 shadow-sm">

                    <div class="flex items-center justify-between gap-3 mb-6">
                        <div>
                            <h2 class="text-lg font-semibold text-[#292326]">
                                Ordered Products
                            </h2>

                            <p class="mt-1 text-xs text-gray-500">
                                Products included in this order.
                            </p>
                        </div>

                        <span class="rounded-full bg-pink-50 px-3 py-1.5 text-xs font-semibold text-[#E83E78]">
                            {{ $order->items->sum('quantity') }} items
                        </span>
                    </div>

                    <div class="space-y-5">

                        @foreach($order->items as $item)

                            @php
                                $unitPrice = $item->unit_price ?? $item->product->sell_price;
                                $lineTotal = $unitPrice * $item->quantity;
                            @endphp

                            <div class="flex flex-col sm:flex-row gap-4 pb-5 border-b border-gray-100 last:border-0 last:pb-0">

                                {{-- Product image --}}
                                <div class="w-full sm:w-24 h-24 shrink-0 overflow-hidden rounded-xl bg-pink-50">

                                    @if($item->product && $item->product->image_path)
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->url($item->product->image_path) }}"
                                            alt="{{ $item->product->title }}"
                                            class="w-full h-full object-cover"
                                        >
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-pink-300">
                                            <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.5"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="m21 15-5-5L5 21"/>
                                            </svg>
                                        </div>
                                    @endif

                                </div>

                                {{-- Product information --}}
                                <div class="flex-1 min-w-0">

                                    <h3 class="text-sm font-semibold text-[#292326]">
                                        {{ $item->product->title ?? 'Product no longer available' }}
                                    </h3>

                                    @if($item->product)
                                        <p class="mt-1 text-xs text-gray-400">
                                            Reference: {{ $item->product->reference }}
                                        </p>
                                    @endif

                                    <div class="flex flex-wrap items-center justify-between gap-3 mt-4">

                                        <div class="text-xs text-gray-500">
                                            {{ number_format((float) $unitPrice, 2) }}
                                            × {{ $item->quantity }}
                                        </div>

                                        <p class="text-sm font-bold text-[#E83E78]">
                                            {{ number_format((float) $lineTotal, 2) }}
                                        </p>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </section>


                {{-- Customer information --}}
                <section class="rounded-2xl border border-pink-100 bg-white p-5 sm:p-7 shadow-sm">

                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-pink-50 flex items-center justify-center text-[#E83E78]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-lg font-semibold text-[#292326]">
                                Customer Information
                            </h2>

                            <p class="text-xs text-gray-500">
                                Contact information provided at checkout.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <p class="text-xs text-gray-400">Full Name</p>
                            <p class="mt-1 text-sm font-medium text-gray-700">
                                {{ $order->customer_name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Email Address</p>
                            <p class="mt-1 text-sm font-medium text-gray-700 break-all">
                                {{ $order->customer_email }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Phone Number</p>
                            <p class="mt-1 text-sm font-medium text-gray-700">
                                {{ $order->customer_phone }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Order Date</p>
                            <p class="mt-1 text-sm font-medium text-gray-700">
                                {{ $order->created_at->format('d M Y, h:i A') }}
                            </p>
                        </div>

                    </div>

                </section>


                {{-- Delivery information --}}
                <section class="rounded-2xl border border-pink-100 bg-white p-5 sm:p-7 shadow-sm">

                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-pink-50 flex items-center justify-center text-[#E83E78]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M3 7h13v11H3zM16 11h3l3 3v4h-6zM7 18a2 2 0 104 0m6 0a2 2 0 104 0"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-lg font-semibold text-[#292326]">
                                Delivery Information
                            </h2>

                            <p class="text-xs text-gray-500">
                                Your preferred delivery arrangements.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-5">

                        <div>
                            <p class="text-xs text-gray-400">Delivery Method</p>
                            <p class="mt-1 text-sm font-medium text-gray-700">
                                {{ $order->delivery_method }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Delivery Address</p>
                            <p class="mt-1 text-sm leading-6 text-gray-700">
                                {{ $order->customer_address }}
                            </p>
                        </div>

                        @if($order->notes)
                            <div>
                                <p class="text-xs text-gray-400">Additional Notes</p>
                                <p class="mt-1 text-sm leading-6 text-gray-700">
                                    {{ $order->notes }}
                                </p>
                            </div>
                        @endif

                    </div>

                </section>

            </div>


            {{-- Order summary --}}
            <aside class="lg:col-span-1">

                <div class="sticky top-28 rounded-2xl border border-pink-100 bg-white p-6 shadow-sm">

                    <h2 class="heading-font text-xl font-bold text-[#292326]">
                        Order Summary
                    </h2>

                    <p class="mt-1 text-xs text-gray-500">
                        Financial overview of your order.
                    </p>

                    <div class="mt-6 space-y-4">

                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="font-semibold text-gray-700">
                                {{ number_format((float) $order->subtotal, 2) }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">Delivery Fee</span>
                            <span class="font-semibold text-gray-700">
                                {{ number_format((float) ($order->delivery_fee ?? 0), 2) }}
                            </span>
                        </div>

                        <div class="border-t border-dashed border-gray-200 pt-4 flex items-center justify-between">
                            <span class="text-sm font-semibold text-[#292326]">
                                Order Total
                            </span>

                            <span class="text-xl font-bold text-[#E83E78]">
                                {{ number_format((float) $order->total_amount, 2) }}
                            </span>
                        </div>

                    </div>


                    {{-- Order status --}}
                    <div class="mt-6 rounded-xl border border-gray-100 p-4">

                        <p class="text-xs font-semibold text-gray-600">
                            Order Status
                        </p>

                        <span class="inline-flex mt-3 rounded-full border px-3 py-1.5 text-xs font-semibold {{ $statusClass }}">
                            {{ \Illuminate\Support\Str::headline($order->status) }}
                        </span>

                        <p class="mt-3 text-xs leading-5 text-gray-500">
                            Your order status will be updated as it progresses.
                        </p>

                    </div>


                    {{-- Payment notice --}}
                    <div class="mt-5 rounded-xl border border-pink-100 bg-pink-50 p-4">

                        <p class="text-xs font-semibold text-[#292326]">
                            Payment Information
                        </p>

                        <p class="mt-2 text-xs leading-5 text-gray-600">
                            No payment has been collected through this website.
                            The manager will contact you to confirm your order and arrange payment.
                        </p>

                    </div>


                    {{-- Navigation --}}
                    <a
                        href="{{ route('customer.products') }}"
                        class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-[#E83E78] px-5 py-3.5 text-sm font-semibold text-white hover:bg-[#D82F70] transition"
                    >
                        Continue Shopping

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 12h14m-7-7 7 7-7 7"/>
                        </svg>
                    </a>

                </div>

            </aside>

        </div>

    </div>

</x-customer-layout>
 <x-customer-layout title="My Cart | SoftLocks">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Page heading --}}
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#E83E78]">
                Your Shopping Bag
            </p>

            <h1 class="heading-font mt-2 text-3xl sm:text-4xl font-bold text-[#292326]">
                My Shopping Cart
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Review your selected products before proceeding to checkout.
            </p>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold mb-1">Please correct the following:</p>
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($items->isNotEmpty())

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Cart items --}}
                <div class="lg:col-span-2 space-y-4">

                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-[#292326]">
                            Cart Items
                        </h2>

                        <span class="text-xs text-gray-500">
                            {{ $totals['items_count'] }} unique
                            {{ \Illuminate\Support\Str::plural('product', $totals['items_count']) }}
                        </span>
                    </div>

                    @foreach($items as $item)

                        @php
                            $product = $item->product;
                            $lineTotal = $item->quantity * $product->sell_price;
                        @endphp

                        <div class="rounded-2xl border border-pink-100 bg-white p-4 sm:p-5 shadow-sm">

                            <div class="flex flex-col sm:flex-row gap-4">

                                {{-- Product image --}}
                                <div class="w-full sm:w-32 h-32 shrink-0 overflow-hidden rounded-xl bg-pink-50">

                                    @if($product->image_path)
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->url($product->image_path) }}"
                                            alt="{{ $product->title }}"
                                            class="w-full h-full object-cover"
                                        >
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-pink-300">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.5"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="m21 15-5-5L5 21"/>
                                            </svg>
                                        </div>
                                    @endif

                                </div>

                                {{-- Product details --}}
                                <div class="flex-1 min-w-0">

                                    <div class="flex flex-col sm:flex-row sm:justify-between gap-3">

                                        <div>
                                            @if($product->category)
                                                <span class="text-[10px] font-semibold uppercase tracking-wider text-[#E83E78]">
                                                    {{ $product->category->name }}
                                                </span>
                                            @endif

                                            <h3 class="mt-1 text-base font-semibold text-[#292326]">
                                                {{ $product->title }}
                                            </h3>

                                            <p class="mt-1 text-xs text-gray-400">
                                                Reference: {{ $product->reference }}
                                            </p>
                                        </div>

                                        <div class="sm:text-right">
                                            <p class="text-xs text-gray-400">
                                                Unit price
                                            </p>

                                            <p class="mt-1 text-sm font-semibold text-gray-700">
                                                {{ number_format((float) $product->sell_price, 2) }}
                                            </p>
                                        </div>

                                    </div>

                                    <div class="mt-5 flex flex-wrap items-end justify-between gap-4">

                                        {{-- Quantity form --}}
                                        <form
                                            action="{{ route('cart.update', $item->id) }}"
                                            method="POST"
                                            class="flex items-end gap-2"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <div>
                                                <label for="quantity-{{ $item->id }}"
                                                    class="block mb-2 text-xs font-medium text-gray-500">
                                                    Quantity
                                                </label>

                                                <input
                                                    type="number"
                                                    name="quantity"
                                                    id="quantity-{{ $item->id }}"
                                                    value="{{ $item->quantity }}"
                                                    min="1"
                                                    required
                                                    class="w-24 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-center outline-none focus:border-[#E83E78] focus:ring-2 focus:ring-pink-100"
                                                >
                                            </div>

                                            <button
                                                type="submit"
                                                class="rounded-xl border border-pink-200 bg-pink-50 px-4 py-2.5 text-xs font-semibold text-[#E83E78] hover:bg-pink-100 transition"
                                            >
                                                Update
                                            </button>
                                        </form>

                                        {{-- Line total and remove --}}
                                        <div class="flex items-center gap-5">

                                            <div class="text-right">
                                                <p class="text-xs text-gray-400">
                                                    Subtotal
                                                </p>

                                                <p class="mt-1 text-base font-bold text-[#E83E78]">
                                                    {{ number_format((float) $lineTotal, 2) }}
                                                </p>
                                            </div>

                                            <form
                                                action="{{ route('cart.destroy', $item->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to remove this product from your cart?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="rounded-xl p-2.5 text-gray-400 hover:bg-red-50 hover:text-red-500 transition"
                                                    title="Remove product"
                                                >
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                            d="M6 7h12M10 11v6m4-6v6M9 7l1-2h4l1 2m-9 0 1 14h10l1-14"/>
                                                    </svg>
                                                </button>
                                            </form>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                    {{-- Continue shopping --}}
                    <div class="pt-3">
                        <a
                            href="{{ route('customer.products') }}"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-[#E83E78] hover:text-[#D82F70] transition"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 12H5m0 0 7 7m-7-7 7-7"/>
                            </svg>

                            Continue Shopping
                        </a>
                    </div>

                </div>


                {{-- Order summary --}}
                <aside class="lg:col-span-1">

                    <div class="sticky top-28 rounded-2xl border border-pink-100 bg-white p-6 shadow-sm">

                        <h2 class="heading-font text-xl font-bold text-[#292326]">
                            Order Summary
                        </h2>

                        <p class="mt-1 text-xs text-gray-500">
                            Overview of your selected products.
                        </p>

                        <div class="mt-6 space-y-4">

                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Unique products</span>
                                <span class="font-semibold text-gray-700">
                                    {{ $totals['items_count'] }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Total quantity</span>
                                <span class="font-semibold text-gray-700">
                                    {{ $totals['quantity_count'] }}
                                </span>
                            </div>

                            <div class="border-t border-dashed border-gray-200 pt-4 flex items-center justify-between">
                                <span class="text-sm font-semibold text-gray-700">
                                    Subtotal
                                </span>

                                <span class="text-xl font-bold text-[#E83E78]">
                                    {{ number_format((float) $totals['subtotal'], 2) }}
                                </span>
                            </div>

                        </div>

                        <div class="mt-5 rounded-xl bg-pink-50 p-4">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 shrink-0 text-[#E83E78]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>

                                <p class="text-xs leading-5 text-gray-600">
                                    Delivery fees and final order details will be confirmed during checkout.
                                </p>
                            </div>
                        </div>

                        <a
                            href="{{ route('checkout.index') }}"
                            class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-[#E83E78] px-5 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-[#D82F70] transition"
                        >
                            Proceed to Checkout

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 12h14m-7-7 7 7-7 7"/>
                            </svg>
                        </a>

                        <p class="mt-4 text-center text-[10px] leading-5 text-gray-400">
                            No payment is collected at this stage.
                            The manager will contact you to confirm your order.
                        </p>

                    </div>

                </aside>

            </div>

        @else

            {{-- Empty cart --}}
            <div class="rounded-2xl border border-pink-100 bg-white px-6 py-16 text-center shadow-sm">

                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-pink-50 text-[#E83E78]">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                            d="M3 3h2l2.2 11.2a2 2 0 002 1.6h8.9a2 2 0 002-1.6L22 7H6"/>
                        <circle cx="10" cy="20" r="1"/>
                        <circle cx="18" cy="20" r="1"/>
                    </svg>
                </div>

                <h2 class="heading-font mt-6 text-2xl font-bold text-[#292326]">
                    Your cart is empty
                </h2>

                <p class="mt-2 max-w-md mx-auto text-sm leading-6 text-gray-500">
                    You haven't added any products to your cart yet.
                    Explore our collection and find something you love.
                </p>

                <a
                    href="{{ route('customer.products') }}"
                    class="inline-flex items-center gap-2 mt-7 rounded-xl bg-[#E83E78] px-6 py-3 text-sm font-semibold text-white hover:bg-[#D82F70] transition"
                >
                    Start Shopping

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 12h14m-7-7 7 7-7 7"/>
                    </svg>
                </a>

            </div>

        @endif

    </div>

</x-customer-layout>
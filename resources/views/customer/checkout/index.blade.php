 <x-customer-layout title="Checkout | SoftLocks">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Page heading --}}
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#E83E78]">
                Almost There
            </p>

            <h1 class="heading-font mt-2 text-3xl sm:text-4xl font-bold text-[#292326]">
                Complete Your Order
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Provide your contact and delivery information to submit your order.
            </p>
        </div>

        {{-- Flash messages --}}
        @if(session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold mb-2">Please correct the following errors:</p>

                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Customer information --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Contact information --}}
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
                                    Contact Information
                                </h2>

                                <p class="text-xs text-gray-500">
                                    How can we reach you?
                                </p>
                            </div>
                        </div>


                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                            {{-- Customer name --}}
                            <div class="sm:col-span-2">
                                <label for="customer_name" class="block mb-2 text-xs font-semibold text-gray-600">
                                    Full Name <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="customer_name"
                                    id="customer_name"
                                    value="{{ old('customer_name') }}"
                                    placeholder="Enter your full name"
                                    required
                                    maxlength="255"
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-2 focus:ring-pink-100 @error('customer_name') border-red-400 @enderror"
                                >

                                @error('customer_name')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>


                            {{-- Email --}}
                            <div>
                                <label for="customer_email" class="block mb-2 text-xs font-semibold text-gray-600">
                                    Email Address <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="email"
                                    name="customer_email"
                                    id="customer_email"
                                    value="{{ old('customer_email') }}"
                                    placeholder="example@email.com"
                                    required
                                    maxlength="255"
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-2 focus:ring-pink-100 @error('customer_email') border-red-400 @enderror"
                                >

                                @error('customer_email')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>


                            {{-- Phone --}}
                            <div>
                                <label for="customer_phone" class="block mb-2 text-xs font-semibold text-gray-600">
                                    Phone Number <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="tel"
                                    name="customer_phone"
                                    id="customer_phone"
                                    value="{{ old('customer_phone') }}"
                                    placeholder="Enter your phone number"
                                    required
                                    maxlength="30"
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-2 focus:ring-pink-100 @error('customer_phone') border-red-400 @enderror"
                                >

                                @error('customer_phone')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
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
                                    Where and how should we deliver your order?
                                </p>
                            </div>
                        </div>


                        {{-- Delivery address --}}
                        <div>
                            <label for="customer_address" class="block mb-2 text-xs font-semibold text-gray-600">
                                Delivery Address <span class="text-red-500">*</span>
                            </label>

                            <textarea
                                name="customer_address"
                                id="customer_address"
                                rows="3"
                                required
                                placeholder="Enter your complete delivery address, including city and any useful directions..."
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition resize-y focus:border-[#E83E78] focus:ring-2 focus:ring-pink-100 @error('customer_address') border-red-400 @enderror"
                            >{{ old('customer_address') }}</textarea>

                            @error('customer_address')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- Delivery method --}}
                        <div class="mt-5">
                            <label for="delivery_method" class="block mb-2 text-xs font-semibold text-gray-600">
                                Delivery Method <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="delivery_method"
                                id="delivery_method"
                                required
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-2 focus:ring-pink-100 @error('delivery_method') border-red-400 @enderror"
                            >
                                <option value="">Select your preferred delivery method</option>

                                <option value="Home Delivery" @selected(old('delivery_method') === 'Home Delivery')>
                                    Home Delivery
                                </option>

                                <option value="Pickup" @selected(old('delivery_method') === 'Pickup')>
                                    Store Pickup
                                </option>
                            </select>

                            @error('delivery_method')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror

                            <p class="mt-2 text-xs text-gray-400">
                                Delivery arrangements and applicable fees will be confirmed by the manager.
                            </p>
                        </div>

                    </section>


                    {{-- Additional notes --}}
                    <section class="rounded-2xl border border-pink-100 bg-white p-5 sm:p-7 shadow-sm">

                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-pink-50 flex items-center justify-center text-[#E83E78]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M8 10h8M8 14h5m-9 7 3.5-3H18a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2z"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-lg font-semibold text-[#292326]">
                                    Additional Notes
                                </h2>

                                <p class="text-xs text-gray-500">
                                    Anything else we should know? (Optional)
                                </p>
                            </div>
                        </div>

                        <textarea
                            name="notes"
                            id="notes"
                            rows="3"
                            placeholder="Add any special instructions or additional information..."
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition resize-y focus:border-[#E83E78] focus:ring-2 focus:ring-pink-100 @error('notes') border-red-400 @enderror"
                        >{{ old('notes') }}</textarea>

                        @error('notes')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror

                    </section>

                </div>


                {{-- Order summary --}}
                <aside class="lg:col-span-1">

                    <div class="sticky top-28 rounded-2xl border border-pink-100 bg-white p-5 sm:p-6 shadow-sm">

                        <h2 class="heading-font text-xl font-bold text-[#292326]">
                            Your Order
                        </h2>

                        <p class="mt-1 text-xs text-gray-500">
                            Review your selected products.
                        </p>


                        {{-- Items --}}
                        <div class="mt-6 space-y-4">

                            @foreach($items as $item)

                                <div class="flex gap-3">

                                    {{-- Product image --}}
                                    <div class="w-16 h-16 shrink-0 overflow-hidden rounded-xl bg-pink-50">

                                        @if($item->product->image_path)
                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->url($item->product->image_path) }}"
                                                alt="{{ $item->product->title }}"
                                                class="w-full h-full object-cover"
                                            >
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-pink-300">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.5"/>
                                                </svg>
                                            </div>
                                        @endif

                                    </div>

                                    {{-- Product information --}}
                                    <div class="flex-1 min-w-0">

                                        <h3 class="text-xs font-semibold text-gray-800 line-clamp-2">
                                            {{ $item->product->title }}
                                        </h3>

                                        <p class="mt-1 text-[11px] text-gray-400">
                                            Quantity: {{ $item->quantity }}
                                        </p>

                                        <p class="mt-1 text-sm font-semibold text-[#E83E78]">
                                            {{ number_format((float) ($item->quantity * $item->product->sell_price), 2) }}
                                        </p>

                                    </div>

                                </div>

                            @endforeach

                        </div>


                        {{-- Summary totals --}}
                        <div class="mt-6 border-t border-dashed border-gray-200 pt-5 space-y-3">

                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">
                                    Total products
                                </span>

                                <span class="font-semibold text-gray-700">
                                    {{ $items->sum('quantity') }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">
                                    Subtotal
                                </span>

                                <span class="font-semibold text-gray-700">
                                    {{ number_format((float) $subtotal, 2) }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">
                                    Delivery fee
                                </span>

                                <span class="text-xs font-medium text-gray-400">
                                    To be confirmed
                                </span>
                            </div>

                            <div class="border-t border-gray-100 pt-4 flex items-center justify-between">

                                <span class="text-sm font-semibold text-[#292326]">
                                    Subtotal
                                </span>

                                <span class="text-xl font-bold text-[#E83E78]">
                                    {{ number_format((float) $subtotal, 2) }}
                                </span>

                            </div>

                        </div>


                        {{-- Payment information --}}
                        <div class="mt-5 rounded-xl border border-pink-100 bg-pink-50 p-4">

                            <div class="flex items-start gap-3">

                                <svg class="w-5 h-5 shrink-0 text-[#E83E78]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M12 8v4m0 4h.01M10.3 3.86 1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                                </svg>

                                <div>
                                    <p class="text-xs font-semibold text-[#292326]">
                                        No payment required now
                                    </p>

                                    <p class="mt-1 text-[11px] leading-5 text-gray-600">
                                        Your order will be submitted first. Our manager will contact you to confirm availability, delivery arrangements and payment.
                                    </p>
                                </div>

                            </div>

                        </div>


                        {{-- Submit order --}}
                        <button
                            type="submit"
                            class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-[#E83E78] px-5 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-[#D82F70] transition"
                        >
                            Submit Order

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 12h14m-7-7 7 7-7 7"/>
                            </svg>
                        </button>

                        <a
                            href="{{ route('cart.index') }}"
                            class="mt-3 flex w-full items-center justify-center rounded-xl border border-gray-200 bg-white px-5 py-3 text-xs font-semibold text-gray-600 hover:bg-pink-50 hover:border-pink-200 transition"
                        >
                            Return to Cart
                        </a>

                        <p class="mt-4 text-center text-[10px] leading-5 text-gray-400">
                            By submitting this order, you confirm that the information provided is correct.
                        </p>

                    </div>

                </aside>

            </div>

        </form>

    </div>

</x-customer-layout>
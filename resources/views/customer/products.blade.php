<x-customer-layout title="Shop | SoftLocks">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

        {{-- Welcome section --}}
        <section class="relative overflow-hidden rounded-3xl bg-white border border-pink-100 shadow-sm mb-8">

            <div class="grid grid-cols-1 lg:grid-cols-2 items-center">

                <div class="p-7 sm:p-10 lg:p-12">
                    <span class="inline-flex items-center gap-2 rounded-full bg-pink-50 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-[#E83E78]">
                        Welcome to SoftLocks
                    </span>

                    <h1 class="heading-font mt-5 text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight text-[#292326]">
                        Discover your
                        <span class="text-[#E83E78]">beauty</span>
                        and style.
                    </h1>

                    <p class="mt-5 max-w-lg text-sm sm:text-base leading-7 text-gray-500">
                        Explore our collection of beautiful locks and accessories.
                        Find the perfect style that expresses your personality.
                    </p>

                    <a
                        href="#products"
                        class="inline-flex items-center gap-2 mt-7 rounded-xl bg-[#E83E78] px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#D82F70] transition"
                    >
                        Explore Collection

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>

                <div class="relative hidden lg:flex items-center justify-center min-h-[340px] bg-pink-50">
                    <div class="absolute w-64 h-64 rounded-full bg-pink-100"></div>

                    <div class="relative text-center px-8">
                        <div class="w-24 h-24 mx-auto rounded-3xl bg-white shadow-sm border border-pink-100 flex items-center justify-center">
                            <span class="brand-font text-5xl text-[#E83E78]">S</span>
                        </div>

                        <p class="heading-font mt-6 text-3xl font-semibold text-[#292326]">
                            Your Style, Your Beauty
                        </p>

                        <p class="mt-2 text-sm text-gray-500">
                            Find something special today.
                        </p>
                    </div>
                </div>

            </div>
        </section>


        {{-- Product catalogue --}}
        <section id="products" class="scroll-mt-28">

            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#E83E78]">
                        Our Collection
                    </p>

                    <h2 class="heading-font mt-2 text-3xl font-bold text-[#292326]">
                        Explore Products
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Find the products that match your style.
                    </p>
                </div>

                <p class="text-sm text-gray-500">
                    {{ $products->total() }}
                    {{ \Illuminate\Support\Str::plural('product', $products->total()) }} found
                </p>
            </div>


            {{-- Search and filters --}}
            <div class="rounded-2xl border border-pink-100 bg-white p-4 sm:p-5 shadow-sm mb-8">

                <form action="{{ route('customer.products') }}" method="GET">

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3">

                        {{-- Search --}}
                        <div class="md:col-span-7">
                            <label for="search" class="block mb-2 text-xs font-semibold text-gray-600">
                                Search products
                            </label>

                            <div class="relative">
                                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                                    <path stroke-linecap="round" stroke-width="1.8" d="m16 16 4 4" />
                                </svg>

                                <input
                                    type="search"
                                    name="search"
                                    id="search"
                                    value="{{ $search ?? request('search') }}"
                                    placeholder="Search by product name, reference..."
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 pl-12 pr-4 text-sm outline-none transition focus:border-[#E83E78] focus:ring-2 focus:ring-pink-100"
                                >
                            </div>
                        </div>

                        {{-- Category --}}
                        <div class="md:col-span-3">
                            <label for="category" class="block mb-2 text-xs font-semibold text-gray-600">
                                Product category
                            </label>

                            <select
                                name="category"
                                id="category"
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-2 focus:ring-pink-100"
                            >
                                <option value="">All categories</option>

                                @foreach($categories as $category)
                                    <option
                                        value="{{ $category->product_category_id }}"
                                        @selected((string) ($categoryId ?? request('category')) === (string) $category->product_category_id)
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Actions --}}
                        <div class="md:col-span-2 flex items-end gap-2">
                            <button
                                type="submit"
                                class="flex-1 rounded-xl bg-[#E83E78] px-4 py-3 text-sm font-semibold text-white hover:bg-[#D82F70] transition"
                            >
                                Search
                            </button>

                            <a
                                href="{{ route('customer.products') }}"
                                class="rounded-xl border border-gray-200 px-4 py-3 text-sm font-medium text-gray-600 hover:bg-pink-50 hover:border-pink-200 transition"
                                title="Clear filters"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M4 4v5h5M20 20v-5h-5M5.6 9A7 7 0 0118 6l2 3M18.4 15A7 7 0 016 18l-2-3" />
                                </svg>
                            </a>
                        </div>

                    </div>
                </form>

            </div>


            {{-- Products grid --}}
            @if($products->count())

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

                    @foreach($products as $product)

                        <article
                            x-data="{ showDetails: false }"
                            class="group flex flex-col overflow-hidden rounded-2xl border border-pink-100 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:border-pink-200 hover:shadow-md"
                        >

                            {{-- Product image --}}
                            <div class="relative aspect-[4/3] overflow-hidden bg-pink-50">

                                @if($product->image_path)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->url($product->image_path) }}"
                                        alt="{{ $product->title }}"
                                        class="w-full h-full object-cover transition duration-500 group-hover:scale-105"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-pink-300">
                                        <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.5" />
                                            <circle cx="8.5" cy="8.5" r="1.5" stroke-width="1.5" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="m21 15-5-5L5 21" />
                                        </svg>

                                        <span class="mt-2 text-xs font-medium">No image available</span>
                                    </div>
                                @endif

                                {{-- Category label --}}
                                @if($product->category)
                                    <span class="absolute top-3 left-3 rounded-full bg-white/95 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-wide text-[#E83E78] shadow-sm">
                                        {{ $product->category->name }}
                                    </span>
                                @endif

                            </div>


                            {{-- Product information --}}
                            <div class="flex flex-1 flex-col p-5">

                                <div class="flex-1">

                                    <p class="text-[10px] font-medium uppercase tracking-wider text-gray-400">
                                        Ref: {{ $product->reference }}
                                    </p>

                                    <h3 class="mt-2 text-base font-semibold text-[#292326] line-clamp-1">
                                        {{ $product->title }}
                                    </h3>

                                    <p class="mt-2 min-h-[40px] text-xs leading-5 text-gray-500">
                                        {{ \Illuminate\Support\Str::limit($product->description ?? 'Discover this product from our collection.', 75) }}
                                    </p>

                                </div>

                                <div class="mt-5 pt-4 border-t border-gray-100">

                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <span class="text-xs text-gray-500">Price</span>

                                        <span class="text-lg font-bold text-[#E83E78]">
                                            {{ number_format((float) $product->sell_price, 2) }}
                                        </span>
                                    </div>


                                    {{-- Details button --}}
                                    <button
                                        type="button"
                                        @click="showDetails = true"
                                        class="w-full rounded-xl border border-pink-200 bg-pink-50 px-4 py-2.5 text-xs font-semibold text-[#E83E78] hover:bg-pink-100 transition"
                                    >
                                        View Details
                                    </button>


                                    {{-- Add to cart --}}
                                    <form
                                        action="{{ route('cart.store', $product->getRouteKey()) }}"
                                        method="POST"
                                        class="mt-2"
                                    >
                                        @csrf

                                        <input type="hidden" name="quantity" value="1">

                                        <button
                                            type="submit"
                                            class="w-full rounded-xl bg-[#E83E78] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#D82F70] transition"
                                        >
                                            Add to Cart
                                        </button>
                                    </form>


                                    {{-- Buy now --}}
                                    <form
                                        action="{{ route('checkout.buy-now', $product->getRouteKey()) }}"
                                        method="POST"
                                        class="mt-2"
                                    >
                                        @csrf

                                        <input type="hidden" name="quantity" value="1">

                                        <button
                                            type="submit"
                                            class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-xs font-semibold text-gray-600 hover:border-pink-200 hover:bg-pink-50 hover:text-[#E83E78] transition"
                                        >
                                            Buy Now
                                        </button>
                                    </form>

                                </div>

                            </div>


                            {{-- Product details modal --}}
                            <div
                                x-cloak
                                x-show="showDetails"
                                x-transition.opacity
                                @keydown.escape.window="showDetails = false"
                                @click.self="showDetails = false"
                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                            >

                                <div
                                    x-show="showDetails"
                                    x-transition
                                    class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl bg-white shadow-2xl"
                                >

                                    {{-- Modal header --}}
                                    <div class="sticky top-0 z-10 flex items-center justify-between border-b border-pink-100 bg-white px-6 py-4">

                                        <div>
                                            <p class="text-[10px] font-semibold uppercase tracking-widest text-[#E83E78]">
                                                Product Information
                                            </p>

                                            <h3 class="heading-font mt-1 text-xl font-bold text-[#292326]">
                                                Product Details
                                            </h3>
                                        </div>

                                        <button
                                            type="button"
                                            @click="showDetails = false"
                                            class="rounded-lg p-2 text-gray-400 hover:bg-pink-50 hover:text-[#E83E78]"
                                            aria-label="Close modal"
                                        >
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>

                                    </div>


                                    {{-- Modal content --}}
                                    <div class="p-6">

                                        @if($product->image_path)
                                            <div class="mb-5 overflow-hidden rounded-xl bg-pink-50">
                                                <img
                                                    src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->url($product->image_path) }}"
                                                    alt="{{ $product->title }}"
                                                    class="w-full max-h-64 object-contain"
                                                >
                                            </div>
                                        @endif

                                        <div class="flex items-start justify-between gap-4">
                                            <div>
                                                <h4 class="text-lg font-semibold text-[#292326]">
                                                    {{ $product->title }}
                                                </h4>

                                                <p class="mt-1 text-xs text-gray-400">
                                                    Reference: {{ $product->reference }}
                                                </p>
                                            </div>

                                            <span class="shrink-0 rounded-lg bg-pink-50 px-3 py-2 text-sm font-bold text-[#E83E78]">
                                                {{ number_format((float) $product->sell_price, 2) }}
                                            </span>
                                        </div>


                                        @if($product->category)
                                            <div class="mt-5">
                                                <p class="text-xs font-semibold text-gray-500">Category</p>
                                                <p class="mt-1 text-sm text-gray-700">
                                                    {{ $product->category->name }}
                                                </p>
                                            </div>
                                        @endif


                                        <div class="mt-5">
                                            <p class="text-xs font-semibold text-gray-500">Description</p>

                                            <p class="mt-2 text-sm leading-6 text-gray-600">
                                                {{ $product->description ?: 'No description available for this product.' }}
                                            </p>
                                        </div>


                                        {{-- Characteristics --}}
                                        @php
                                            $characteristics = $product->characteristics;

                                            if (is_string($characteristics)) {
                                                $characteristics = json_decode($characteristics, true) ?? [];
                                            }

                                            $characteristics = is_array($characteristics) ? $characteristics : [];
                                        @endphp

                                        @if(count($characteristics))
                                            <div class="mt-6">
                                                <h5 class="text-sm font-semibold text-[#292326]">
                                                    Product Characteristics
                                                </h5>

                                                <div class="mt-3 overflow-hidden rounded-xl border border-gray-100 divide-y divide-gray-100">

                                                    @foreach($characteristics as $key => $value)
                                                        <div class="flex items-start justify-between gap-4 px-4 py-3">

                                                            <span class="text-xs font-medium text-gray-500">
                                                                {{ is_string($key) ? \Illuminate\Support\Str::headline($key) : 'Characteristic ' . ($loop->iteration) }}
                                                            </span>

                                                            <span class="text-xs text-right text-gray-700">
                                                                {{ is_array($value) ? json_encode($value) : ($value ?? '—') }}
                                                            </span>

                                                        </div>
                                                    @endforeach

                                                </div>
                                            </div>
                                        @endif

                                    </div>


                                    {{-- Modal footer --}}
                                    <div class="border-t border-pink-100 bg-gray-50 p-5">

                                        <div class="grid grid-cols-2 gap-3">

                                            <button
                                                type="button"
                                                @click="showDetails = false"
                                                class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-xs font-semibold text-gray-600 hover:bg-gray-100 transition"
                                            >
                                                Close
                                            </button>

                                            <form
                                                action="{{ route('cart.store', $product->getRouteKey()) }}"
                                                method="POST"
                                            >
                                                @csrf

                                                <input type="hidden" name="quantity" value="1">

                                                <button
                                                    type="submit"
                                                    class="w-full rounded-xl bg-[#E83E78] px-4 py-3 text-xs font-semibold text-white hover:bg-[#D82F70] transition"
                                                >
                                                    Add to Cart
                                                </button>
                                            </form>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>


                {{-- Pagination --}}
                @if($products->hasPages())
                    <div class="mt-10">
                        {{ $products->links() }}
                    </div>
                @endif

            @else

                {{-- Empty state --}}
                <div class="rounded-2xl border border-pink-100 bg-white px-6 py-16 text-center shadow-sm">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-pink-50 text-[#E83E78]">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" stroke-width="1.7" />
                            <path stroke-linecap="round" stroke-width="1.7" d="m16 16 4 4M8 11h6" />
                        </svg>
                    </div>

                    <h3 class="heading-font mt-5 text-2xl font-bold text-[#292326]">
                        No products found
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        We couldn't find any products matching your search.
                        Try changing your search or category filter.
                    </p>

                    <a
                        href="{{ route('customer.products') }}"
                        class="inline-flex mt-6 rounded-xl bg-[#E83E78] px-6 py-3 text-sm font-semibold text-white hover:bg-[#D82F70] transition"
                    >
                        View All Products
                    </a>

                </div>

            @endif

        </section>

    </div>

</x-customer-layout>

<x-manager-layout>

    <div x-data="salesReceiptManager()" class="space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Sales Receipts</h1>
            <p class="mt-1 text-sm text-gray-500">
                View issued sales receipts and download receipt documents.
            </p>
        </div>

        {{-- SUMMARY --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total Receipts</p>
                <p class="mt-2 text-2xl font-bold text-gray-800">
                    {{ $receipts->count() }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total Sales</p>
                <p class="mt-2 text-2xl font-bold text-pink-600">
                    {{ number_format($receipts->sum(fn($receipt) => (float) ($receipt->order?->total_amount ?? 0)), 2) }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Receipts This Month</p>
                <p class="mt-2 text-2xl font-bold text-green-600">
                    {{ $receipts->filter(fn($receipt) => $receipt->issued_at && $receipt->issued_at->isCurrentMonth())->count() }}
                </p>
            </div>

        </div>

        {{-- RECEIPTS TABLE --}}
        <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">

            <div class="flex flex-col gap-3 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-gray-800">Issued Receipts</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        A record of confirmed customer sales.
                    </p>
                </div>

                <div class="relative w-full sm:max-w-xs">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Search receipts..."
                        class="w-full rounded-lg border border-gray-200 py-2 pl-10 pr-3 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"
                    >
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Receipt</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Order</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Customer</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Issued Date</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Items</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Total</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($receipts as $receipt)

                            @php
                                $order = $receipt->order;

                                $receiptData = [
                                    'reference' => $receipt->reference,
                                    'issued_at' => $receipt->issued_at?->format('d M Y, h:i A'),
                                    'issued_by' => $receipt->issuer?->name ?? 'Not available',
                                    'download_url' => route('manager.sales_receipts.download', $receipt),

                                    'order_reference' => $order?->reference ?? 'N/A',
                                    'customer_name' => $order?->customer_name ?? 'N/A',
                                    'customer_email' => $order?->customer_email ?? 'N/A',
                                    'customer_phone' => $order?->customer_phone ?? 'N/A',
                                    'customer_address' => $order?->customer_address ?? 'N/A',

                                    'delivery_method' => $order?->delivery_method ?? 'N/A',
                                    'delivery_fee' => (float) ($order?->delivery_fee ?? 0),
                                    'subtotal' => (float) ($order?->subtotal ?? 0),
                                    'total_amount' => (float) ($order?->total_amount ?? 0),
                                    'notes' => $order?->notes,

                                    'items' => $order?->orderItems->map(fn($item) => [
                                        'product_name' => $item->product_name,
                                        'product_reference' => $item->product_reference,
                                        'quantity' => $item->quantity,
                                        'unit_price' => (float) $item->unit_price,
                                        'subtotal' => (float) $item->subtotal,
                                    ])->values()->all() ?? [],
                                ];
                            @endphp

                            <tr
                                x-show="matchesSearch(
                                    @js($receipt->reference),
                                    @js($order?->reference),
                                    @js($order?->customer_name),
                                    @js($order?->customer_phone)
                                )"
                                class="transition hover:bg-gray-50"
                            >

                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="font-semibold text-gray-800">
                                        {{ $receipt->reference }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $receipt->issued_at?->format('d M Y') }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-gray-700">
                                    {{ $order?->reference ?? 'N/A' }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $order?->customer_name ?? 'N/A' }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $order?->customer_phone ?? '' }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $receipt->issued_at?->format('d M Y, h:i A') }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $order?->orderItems->sum('quantity') ?? 0 }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm font-bold text-gray-800">
                                    {{ number_format((float) ($order?->total_amount ?? 0), 2) }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">

                                        <button
                                            type="button"
                                            @click="openReceipt(@js($receiptData))"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 px-3 py-2 text-xs font-medium text-gray-600 transition hover:bg-gray-100"
                                        >
                                            <i class="fas fa-eye"></i>
                                            View
                                        </button>

                                        <a
                                            href="{{ route('manager.sales_receipts.download', $receipt) }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-pink-50 px-3 py-2 text-xs font-semibold text-pink-700 transition hover:bg-pink-100"
                                        >
                                            <i class="fas fa-file-pdf"></i>
                                            PDF
                                        </a>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                        <i class="fas fa-receipt text-xl"></i>
                                    </div>
                                    <p class="mt-3 font-medium text-gray-700">No sales receipts found</p>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Issued sales receipts will appear here.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- RECEIPT DETAILS MODAL --}}
        <div
            x-show="showModal"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/50 p-4"
            @keydown.escape.window="showModal = false"
        >
            <div
                @click.outside="showModal = false"
                x-transition
                class="my-6 w-full max-w-3xl overflow-hidden rounded-xl bg-white shadow-xl"
            >

                {{-- MODAL HEADER --}}
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Sales Receipt Details</h2>
                        <p class="mt-1 text-sm text-gray-500" x-text="receipt.reference"></p>
                    </div>

                    <button
                        type="button"
                        @click="showModal = false"
                        class="text-gray-400 hover:text-gray-700"
                    >
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <div class="max-h-[70vh] space-y-6 overflow-y-auto p-6">

                    {{-- RECEIPT INFORMATION --}}
                    <div class="flex flex-col gap-4 rounded-lg bg-pink-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-pink-600">
                                Receipt Number
                            </p>
                            <p class="mt-1 text-lg font-bold text-gray-800" x-text="receipt.reference"></p>
                        </div>

                        <div class="sm:text-right">
                            <p class="text-xs font-medium uppercase tracking-wider text-pink-600">
                                Issued On
                            </p>
                            <p class="mt-1 text-sm font-semibold text-gray-800" x-text="receipt.issued_at"></p>
                        </div>
                    </div>

                    {{-- CUSTOMER AND ORDER --}}
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                        <div>
                            <h3 class="mb-3 text-sm font-bold uppercase tracking-wider text-gray-500">
                                Customer Information
                            </h3>

                            <p class="font-semibold text-gray-800" x-text="receipt.customer_name"></p>
                            <p class="mt-1 text-sm text-gray-600" x-text="receipt.customer_email"></p>
                            <p class="mt-1 text-sm text-gray-600" x-text="receipt.customer_phone"></p>
                            <p class="mt-1 whitespace-pre-line text-sm text-gray-600" x-text="receipt.customer_address"></p>
                        </div>

                        <div>
                            <h3 class="mb-3 text-sm font-bold uppercase tracking-wider text-gray-500">
                                Order Information
                            </h3>

                            <p class="text-sm text-gray-500">Order Reference</p>
                            <p class="font-semibold text-gray-800" x-text="receipt.order_reference"></p>

                            <p class="mt-3 text-sm text-gray-500">Delivery Method</p>
                            <p class="font-medium text-gray-800" x-text="receipt.delivery_method"></p>

                            <p class="mt-3 text-sm text-gray-500">Issued By</p>
                            <p class="font-medium text-gray-800" x-text="receipt.issued_by"></p>
                        </div>

                    </div>

                    {{-- ITEMS TABLE --}}
                    <div>
                        <h3 class="mb-3 text-sm font-bold uppercase tracking-wider text-gray-500">
                            Purchased Items
                        </h3>

                        <div class="overflow-x-auto rounded-lg border border-gray-100">
                            <table class="min-w-full divide-y divide-gray-100">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500">Product</th>
                                        <th class="px-3 py-3 text-right text-xs font-semibold text-gray-500">Unit Price</th>
                                        <th class="px-3 py-3 text-right text-xs font-semibold text-gray-500">Qty</th>
                                        <th class="px-3 py-3 text-right text-xs font-semibold text-gray-500">Subtotal</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100">
                                    <template x-for="(item, index) in receipt.items" :key="index">
                                        <tr>
                                            <td class="px-3 py-3">
                                                <p class="text-sm font-medium text-gray-800" x-text="item.product_name"></p>
                                                <p class="mt-1 text-xs text-gray-400" x-text="item.product_reference"></p>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-3 text-right text-sm text-gray-600"
                                                x-text="formatMoney(item.unit_price)"></td>
                                            <td class="px-3 py-3 text-right text-sm text-gray-600"
                                                x-text="item.quantity"></td>
                                            <td class="whitespace-nowrap px-3 py-3 text-right text-sm font-semibold text-gray-800"
                                                x-text="formatMoney(item.subtotal)"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- TOTALS --}}
                    <div class="flex justify-end">
                        <div class="w-full space-y-3 sm:w-72">

                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Subtotal</span>
                                <span x-text="formatMoney(receipt.subtotal)"></span>
                            </div>

                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Delivery Fee</span>
                                <span x-text="formatMoney(receipt.delivery_fee)"></span>
                            </div>

                            <div class="flex justify-between border-t border-gray-200 pt-3 text-base font-bold text-gray-900">
                                <span>Total Amount</span>
                                <span class="text-pink-600" x-text="formatMoney(receipt.total_amount)"></span>
                            </div>
                        </div>
                    </div>

                    <template x-if="receipt.notes">
                        <div class="border-t border-gray-100 pt-4">
                            <h3 class="text-sm font-semibold text-gray-700">Order Notes</h3>
                            <p class="mt-1 whitespace-pre-line text-sm text-gray-600" x-text="receipt.notes"></p>
                        </div>
                    </template>

                </div>

                {{-- MODAL FOOTER --}}
                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:justify-end">

                    <button
                        type="button"
                        @click="showModal = false"
                        class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50"
                    >
                        Close
                    </button>

                    <a
                        :href="receipt.download_url"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-pink-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-pink-700"
                    >
                        <i class="fas fa-download"></i>
                        Download PDF
                    </a>

                </div>
            </div>
        </div>

    </div>

    @push('scripts')
        <script>
            function salesReceiptManager() {
                return {
                    search: '',
                    showModal: false,

                    receipt: {
                        items: []
                    },

                    openReceipt(data) {
                        this.receipt = data;
                        this.showModal = true;
                    },

                    matchesSearch(...values) {
                        const query = this.search.toLowerCase().trim();

                        if (!query) return true;

                        return values.some(value =>
                            String(value ?? '').toLowerCase().includes(query)
                        );
                    },

                    formatMoney(value) {
                        return new Intl.NumberFormat(undefined, {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }).format(Number(value) || 0);
                    }
                };
            }
        </script>
    @endpush

</x-manager-layout>

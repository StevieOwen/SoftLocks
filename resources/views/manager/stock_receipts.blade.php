
<x-manager-layout>
    <div
        x-data="stockReceiptManager()"
        class="space-y-6"
    >
        {{-- Page heading --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Stock Receipts</h1>
                <p class="text-sm text-gray-500 mt-1">
                    View and manage records of received stock.
                </p>
            </div>
        </div>

        {{-- Summary --}}
        @php
            $totalReceipts = $receipts->count();

            $totalUnits = $receipts->sum(function ($receipt) {
                return $receipt->purchase?->items->sum('quantity') ?? 0;
            });

            $monthlyReceipts = $receipts->filter(function ($receipt) {
                return $receipt->receipt_date &&
                    $receipt->receipt_date->isCurrentMonth();
            })->count();
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total receipts</p>
                        <p class="text-2xl font-bold text-gray-900 mt-2">
                            {{ number_format($totalReceipts) }}
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-lg bg-pink-50 text-pink-600 flex items-center justify-center">
                        <i class="fa-solid fa-receipt text-lg"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total units received</p>
                        <p class="text-2xl font-bold text-gray-900 mt-2">
                            {{ number_format($totalUnits) }}
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-boxes-stacked text-lg"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Receipts this month</p>
                        <p class="text-2xl font-bold text-gray-900 mt-2">
                            {{ number_format($monthlyReceipts) }}
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-lg bg-green-50 text-green-600 flex items-center justify-center">
                        <i class="fa-solid fa-calendar-check text-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Receipts table --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-200">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h2 class="font-semibold text-gray-900">Receipt history</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $totalReceipts }} receipt(s) recorded
                        </p>
                    </div>

                    <div class="relative w-full md:w-80">
                        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input
                            type="text"
                            x-model="search"
                            placeholder="Search receipts..."
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500"
                        >
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Receipt</th>
                            <th class="px-5 py-4 font-semibold">Purchase</th>
                            <th class="px-5 py-4 font-semibold">Received date</th>
                            <th class="px-5 py-4 font-semibold">Items</th>
                            <th class="px-5 py-4 font-semibold">Total units</th>
                            <th class="px-5 py-4 font-semibold">Recorded by</th>
                            <th class="px-5 py-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($receipts as $receipt)
                            @php
                                $items = $receipt->purchase?->items ?? collect();
                                $itemCount = $items->count();
                                $unitCount = $items->sum('quantity');

                                $receiptData = [
                                    'reference' => $receipt->reference,
                                    'date' => $receipt->receipt_date?->format('d M Y H:i') ?? 'N/A',
                                    'purchase_reference' => $receipt->purchase?->reference ?? 'N/A',
                                    'user' => $receipt->user?->name ?? 'N/A',
                                    'note' => $receipt->note,
                                    'items' => $items->map(function ($item) {
                                        return [
                                            'name' => $item->product_name ?? $item->product?->title ?? 'Product',
                                            'reference' => $item->product?->reference ?? 'N/A',
                                            'quantity' => $item->quantity,
                                            'unit_cost' => (float) $item->unit_cost,
                                            'subtotal' => (float) $item->subtotal,
                                        ];
                                    })->values(),
                                    'total_units' => $unitCount,
                                    'total_amount' => (float) ($receipt->purchase?->total_amount ?? 0),
                                ];
                            @endphp

                            <tr
                                x-show="matchesSearch(@js([
                                    $receipt->reference,
                                    $receipt->purchase?->reference,
                                    $receipt->user?->name,
                                ]))"
                                class="hover:bg-gray-50"
                            >
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-900">
                                        {{ $receipt->reference }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $itemCount }} product(s)
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    {{ $receipt->purchase?->reference ?? 'N/A' }}
                                </td>

                                <td class="px-5 py-4 text-gray-700 whitespace-nowrap">
                                    {{ $receipt->receipt_date?->format('d M Y') ?? 'N/A' }}
                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ $receipt->receipt_date?->format('H:i') }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    {{ $itemCount }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-gray-900">
                                    {{ number_format($unitCount) }}
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    {{ $receipt->user?->name ?? 'N/A' }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button
                                            type="button"
                                            @click="openReceipt(@js($receiptData))"
                                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-medium"
                                        >
                                            <i class="fa-regular fa-eye"></i>
                                            View
                                        </button>

                                        <a
                                            href="{{ route('manager.stock_receipts.download', $receipt) }}"
                                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-pink-600 text-white hover:bg-pink-700 text-xs font-medium"
                                        >
                                            <i class="fa-solid fa-download"></i>
                                            PDF
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fa-solid fa-box-open text-3xl text-gray-300 mb-3"></i>
                                        <p class="font-medium text-gray-700">No stock receipts yet</p>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Receipts will appear here when purchases are received.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Receipt details modal --}}
        <div
            x-cloak
            x-show="showModal"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            @keydown.escape.window="showModal = false"
        >
            <div
                @click.outside="showModal = false"
                x-transition
                class="bg-white w-full max-w-4xl max-h-[90vh] rounded-2xl shadow-xl overflow-hidden flex flex-col"
            >
                <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Stock receipt details</h2>
                        <p class="text-sm text-gray-500 mt-1" x-text="receipt.reference"></p>
                    </div>

                    <button
                        type="button"
                        @click="showModal = false"
                        class="w-9 h-9 rounded-lg hover:bg-gray-100 text-gray-500"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="p-6 overflow-y-auto space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500">Receipt reference</p>
                            <p class="font-semibold text-gray-900 mt-1" x-text="receipt.reference"></p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500">Purchase reference</p>
                            <p class="font-semibold text-gray-900 mt-1" x-text="receipt.purchase_reference"></p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500">Reception date</p>
                            <p class="font-semibold text-gray-900 mt-1" x-text="receipt.date"></p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500">Recorded by</p>
                            <p class="font-semibold text-gray-900 mt-1" x-text="receipt.user"></p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500">Number of products</p>
                            <p class="font-semibold text-gray-900 mt-1" x-text="receipt.items.length"></p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500">Total units received</p>
                            <p class="font-semibold text-gray-900 mt-1" x-text="Number(receipt.total_units).toLocaleString()"></p>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-900 mb-3">Received products</h3>

                        <div class="overflow-x-auto border border-gray-200 rounded-xl">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-gray-50 text-gray-600">
                                    <tr>
                                        <th class="px-4 py-3">Product</th>
                                        <th class="px-4 py-3">Reference</th>
                                        <th class="px-4 py-3 text-right">Quantity</th>
                                        <th class="px-4 py-3 text-right">Unit cost</th>
                                        <th class="px-4 py-3 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <template x-for="(item, index) in receipt.items" :key="index">
                                        <tr>
                                            <td class="px-4 py-3 font-medium text-gray-900" x-text="item.name"></td>
                                            <td class="px-4 py-3 text-gray-600" x-text="item.reference"></td>
                                            <td class="px-4 py-3 text-right" x-text="Number(item.quantity).toLocaleString()"></td>
                                            <td class="px-4 py-3 text-right" x-text="formatMoney(item.unit_cost)"></td>
                                            <td class="px-4 py-3 text-right font-medium" x-text="formatMoney(item.subtotal)"></td>
                                        </tr>
                                    </template>

                                    <tr x-show="receipt.items.length === 0">
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                            No purchase items found.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <div class="w-full sm:w-72 space-y-2 bg-gray-50 rounded-xl p-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Purchase total</span>
                                <span class="font-semibold text-gray-900" x-text="formatMoney(receipt.total_amount)"></span>
                            </div>
                            <div class="flex justify-between border-t border-gray-200 pt-2">
                                <span class="font-semibold text-gray-900">Total units</span>
                                <span class="font-bold text-gray-900" x-text="Number(receipt.total_units).toLocaleString()"></span>
                            </div>
                        </div>
                    </div>

                    <div x-show="receipt.note">
                        <h3 class="font-semibold text-gray-900 mb-2">Reception note</h3>
                        <p class="text-sm text-gray-600 bg-gray-50 rounded-xl p-4 whitespace-pre-line" x-text="receipt.note"></p>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 flex flex-col sm:flex-row justify-end gap-3">
                    <button
                        type="button"
                        @click="showModal = false"
                        class="px-4 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-medium"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function stockReceiptManager() {
            return {
                search: '',
                showModal: false,
                receipt: {
                    items: [],
                    total_units: 0,
                    total_amount: 0
                },

                openReceipt(receipt) {
                    this.receipt = receipt;
                    this.showModal = true;
                },

                matchesSearch(values) {
                    const query = this.search.toLowerCase().trim();

                    if (!query) return true;

                    return values.some(value =>
                        String(value ?? '').toLowerCase().includes(query)
                    );
                },

                formatMoney(value) {
                    return Number(value ?? 0).toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }
            }
        }
    </script>
</x-manager-layout>

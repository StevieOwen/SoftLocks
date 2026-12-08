
<x-manager-layout>
    <div x-data="inventoryMovementManager()" class="space-y-6">

        {{-- Page heading --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Inventory Movements</h1>
            <p class="text-sm text-gray-500 mt-1">
                Track every stock movement and monitor changes in your inventory.
            </p>
        </div>

        {{-- Summary cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total movements</p>
                        <p class="text-2xl font-bold text-gray-900 mt-2">
                            {{ number_format($totalMovements) }}
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-lg bg-pink-50 text-pink-600 flex items-center justify-center">
                        <i class="fa-solid fa-arrows-rotate text-lg"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Stock received</p>
                        <p class="text-2xl font-bold text-green-600 mt-2">
                            +{{ number_format($totalStockIn) }}
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-lg bg-green-50 text-green-600 flex items-center justify-center">
                        <i class="fa-solid fa-arrow-down text-lg"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Stock deducted</p>
                        <p class="text-2xl font-bold text-red-600 mt-2">
                            -{{ number_format($totalStockOut) }}
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-lg bg-red-50 text-red-600 flex items-center justify-center">
                        <i class="fa-solid fa-arrow-up text-lg"></i>
                    </div>
                </div>
            </div>

        </div>

        {{-- Movement history --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

            {{-- Search and filters --}}
            <div class="p-5 border-b border-gray-200">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                    <div>
                        <h2 class="font-semibold text-gray-900">Movement history</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Review all recorded inventory operations.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">

                        <div class="relative">
                            <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input
                                type="text"
                                x-model="search"
                                placeholder="Search movements..."
                                class="w-full sm:w-64 pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500"
                            >
                        </div>

                        <select
                            x-model="selectedType"
                            class="w-full sm:w-48 px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500"
                        >
                            <option value="all">All movement types</option>
                            <option value="purchase">Purchase</option>
                            <option value="sale">Sale</option>
                            <option value="return">Return</option>
                            <option value="adjustment">Adjustment</option>
                            <option value="damaged">Damaged</option>
                            <option value="loss">Loss</option>
                        </select>

                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Product</th>
                            <th class="px-5 py-4 font-semibold">Movement type</th>
                            <th class="px-5 py-4 font-semibold">Quantity</th>
                            <th class="px-5 py-4 font-semibold">Reference</th>
                            <th class="px-5 py-4 font-semibold">Date</th>
                            <th class="px-5 py-4 font-semibold text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($movements as $movement)

                            @php
                                $typeColors = [
                                    'purchase' => 'bg-green-50 text-green-700',
                                    'sale' => 'bg-blue-50 text-blue-700',
                                    'return' => 'bg-purple-50 text-purple-700',
                                    'adjustment' => 'bg-amber-50 text-amber-700',
                                    'damaged' => 'bg-orange-50 text-orange-700',
                                    'loss' => 'bg-red-50 text-red-700',
                                ];

                                $movementData = [
                                    'product' => $movement->product?->title ?? 'Deleted product',
                                    'product_reference' => $movement->product?->reference ?? 'N/A',
                                    'type' => ucfirst($movement->movement_type),
                                    'quantity' => (int) $movement->quantity,
                                    'reference_type' => $movement->reference_type,
                                    'reference_id' => $movement->reference_id,
                                    'reason' => $movement->reason,
                                    'date' => $movement->created_at?->format('d M Y, H:i') ?? 'N/A',
                                ];
                            @endphp

                            <tr
                                x-show="matchesSearch(@js([
                                    $movement->product?->title,
                                    $movement->product?->reference,
                                    $movement->movement_type,
                                    $movement->reference_type,
                                    $movement->reference_id,
                                    $movement->reason,
                                ])) && matchesType('{{ $movement->movement_type }}')"
                                class="hover:bg-gray-50"
                            >

                                {{-- Product --}}
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-900">
                                        {{ $movement->product?->title ?? 'Deleted product' }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $movement->product?->reference ?? 'N/A' }}
                                    </p>
                                </td>

                                {{-- Movement type --}}
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $typeColors[$movement->movement_type] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($movement->movement_type) }}
                                    </span>
                                </td>

                                {{-- Quantity --}}
                                <td class="px-5 py-4">
                                    <span class="font-bold {{ $movement->quantity > 0 ? 'text-green-600' : ($movement->quantity < 0 ? 'text-red-600' : 'text-gray-600') }}">
                                        {{ $movement->quantity > 0 ? '+' : '' }}{{ number_format($movement->quantity) }}
                                    </span>
                                </td>

                                {{-- Reference --}}
                                <td class="px-5 py-4">
                                    @if($movement->reference_type && $movement->reference_id)
                                        <p class="font-medium text-gray-800">
                                            {{ class_basename($movement->reference_type) }}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            #{{ $movement->reference_id }}
                                        </p>
                                    @else
                                        <span class="text-gray-400">No reference</span>
                                    @endif
                                </td>

                                {{-- Date --}}
                                <td class="px-5 py-4 text-gray-700 whitespace-nowrap">
                                    {{ $movement->created_at?->format('d M Y') }}
                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ $movement->created_at?->format('H:i') }}
                                    </p>
                                </td>

                                {{-- Actions --}}
                                <td class="px-5 py-4 text-right">
                                    <button
                                        type="button"
                                        @click="openMovement(@js($movementData))"
                                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-medium"
                                    >
                                        <i class="fa-regular fa-eye"></i>
                                        View details
                                    </button>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fa-solid fa-arrows-rotate text-3xl text-gray-300 mb-3"></i>
                                        <p class="font-medium text-gray-700">No inventory movements yet</p>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Stock operations will appear here when recorded.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($movements->hasPages())
                <div class="px-5 py-4 border-t border-gray-200">
                    {{ $movements->links() }}
                </div>
            @endif

        </div>

        {{-- Details modal --}}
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
                class="bg-white w-full max-w-xl rounded-2xl shadow-xl overflow-hidden"
            >

                {{-- Modal header --}}
                <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Movement details</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Detailed information about this stock operation.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="showModal = false"
                        class="w-9 h-9 rounded-lg hover:bg-gray-100 text-gray-500"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                {{-- Modal content --}}
                <div class="p-6 space-y-5">

                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-xs text-gray-500">Product</p>
                        <p class="font-semibold text-gray-900 mt-1" x-text="movement.product"></p>
                        <p class="text-xs text-gray-500 mt-1" x-text="movement.product_reference"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">

                        <div class="border border-gray-200 rounded-xl p-4">
                            <p class="text-xs text-gray-500">Movement type</p>
                            <p class="font-semibold text-gray-900 mt-1" x-text="movement.type"></p>
                        </div>

                        <div class="border border-gray-200 rounded-xl p-4">
                            <p class="text-xs text-gray-500">Quantity</p>
                            <p
                                class="font-bold text-lg mt-1"
                                :class="movement.quantity > 0 ? 'text-green-600' : (movement.quantity < 0 ? 'text-red-600' : 'text-gray-600')"
                                x-text="(movement.quantity > 0 ? '+' : '') + Number(movement.quantity).toLocaleString()"
                            ></p>
                        </div>

                        <div class="border border-gray-200 rounded-xl p-4">
                            <p class="text-xs text-gray-500">Reference type</p>
                            <p class="font-semibold text-gray-900 mt-1" x-text="movement.reference_type || 'N/A'"></p>
                        </div>

                        <div class="border border-gray-200 rounded-xl p-4">
                            <p class="text-xs text-gray-500">Reference ID</p>
                            <p class="font-semibold text-gray-900 mt-1" x-text="movement.reference_id ?? 'N/A'"></p>
                        </div>

                    </div>

                    <div class="border border-gray-200 rounded-xl p-4">
                        <p class="text-xs text-gray-500">Date recorded</p>
                        <p class="font-semibold text-gray-900 mt-1" x-text="movement.date"></p>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-xs text-gray-500 mb-2">Reason / Description</p>
                        <p class="text-sm text-gray-700 whitespace-pre-line" x-text="movement.reason || 'No reason provided.'"></p>
                    </div>

                </div>

                {{-- Modal footer --}}
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                    <button
                        type="button"
                        @click="showModal = false"
                        class="px-5 py-2.5 rounded-lg bg-gray-900 text-white hover:bg-gray-800 text-sm font-medium"
                    >
                        Close
                    </button>
                </div>

            </div>
        </div>

    </div>

    <script>
        function inventoryMovementManager() {
            return {
                search: '',
                selectedType: 'all',
                showModal: false,

                movement: {},

                openMovement(movement) {
                    this.movement = movement;
                    this.showModal = true;
                },

                matchesSearch(values) {
                    const query = this.search.toLowerCase().trim();

                    if (!query) {
                        return true;
                    }

                    return values.some(value =>
                        String(value ?? '').toLowerCase().includes(query)
                    );
                },

                matchesType(type) {
                    return this.selectedType === 'all' ||
                        this.selectedType === type;
                }
            };
        }
    </script>

</x-manager-layout>

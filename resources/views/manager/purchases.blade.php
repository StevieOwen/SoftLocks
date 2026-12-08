
<x-manager-layout>
    @php
        // Lowercase the status and remove ALL whitespace.
        $normalizeStatus = fn ($status) => preg_replace(
            '/\s+/',
            '',
            strtolower((string) $status)
        );

        $draftCount = $purchases->filter(
            fn ($purchase) => $normalizeStatus($purchase->status) === 'draft'
        )->count();

        $orderedCount = $purchases->filter(
            fn ($purchase) => $normalizeStatus($purchase->status) === 'ordered'
        )->count();

        $receivedCount = $purchases->filter(
            fn ($purchase) => $normalizeStatus($purchase->status) === 'received'
        )->count();

        $cancelledCount = $purchases->filter(
            fn ($purchase) => $normalizeStatus($purchase->status) === 'cancelled'
        )->count();
    @endphp

    <div x-data="purchaseManager()" class="space-y-6">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Purchases</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Manage supplier purchases and record received stock.
                </p>
            </div>

            <button
                type="button"
                @click="openCreateModal()"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-pink-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-pink-700"
            >
                <i class="fas fa-plus"></i>
                Add Purchase
            </button>
        </div>

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Purchases</p>
                        <p class="mt-2 text-2xl font-bold text-gray-800">
                            {{ $purchases->count() }}
                        </p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-gray-100 text-gray-600">
                        <i class="fas fa-shopping-bag text-lg"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Draft Purchases</p>
                        <p class="mt-2 text-2xl font-bold text-yellow-600">
                            {{ $draftCount }}
                        </p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-yellow-50 text-yellow-600">
                        <i class="fas fa-file-alt text-lg"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Ordered</p>
                        <p class="mt-2 text-2xl font-bold text-blue-600">
                            {{ $orderedCount }}
                        </p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <i class="fas fa-truck text-lg"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Received</p>
                        <p class="mt-2 text-2xl font-bold text-green-600">
                            {{ $receivedCount }}
                        </p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-green-50 text-green-600">
                        <i class="fas fa-check-circle text-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- PURCHASE TABLE --}}
        <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">

            <div class="flex flex-col gap-3 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-gray-800">Purchase Records</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        View and manage all recorded purchases.
                    </p>
                </div>

                <div class="relative w-full sm:max-w-xs">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Search purchases..."
                        class="w-full rounded-lg border border-gray-200 bg-white py-2 pl-10 pr-3 text-sm text-gray-700 outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"
                    >
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Purchase
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Supplier
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Purchase Date
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Items
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Total Cost
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Status
                            </th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">

                        @forelse($purchases as $purchase)

                            @php
                                $status = $normalizeStatus($purchase->status);

                                $itemsSubtotal = $purchase->items->sum(
                                    fn ($item) => (float) $item->unit_cost * (float) $item->quantity
                                );

                                $totalCost = $itemsSubtotal + (float) ($purchase->additional_cost ?? 0);

                                $statusClasses = [
                                    'draft' => 'bg-yellow-50 text-yellow-700',
                                    'ordered' => 'bg-blue-50 text-blue-700',
                                    'received' => 'bg-green-50 text-green-700',
                                    'cancelled' => 'bg-red-50 text-red-700',
                                ];

                                $statusClass = $statusClasses[$status] ?? 'bg-gray-100 text-gray-700';

                                // Data passed safely to Alpine for editing.
                                $editData = [
                                    'id' => $purchase->id,
                                    'update_url' => route('manager.purchases.update', $purchase),
                                    'supplier_name' => $purchase->supplier_name,
                                    'supplier_contact' => $purchase->supplier_contact,
                                    'purchase_date' => \Carbon\Carbon::parse($purchase->purchase_date)->format('Y-m-d'),
                                    'additional_cost' => $purchase->additional_cost,
                                    'notes' => $purchase->notes,
                                    'items' => $purchase->items->map(fn ($item) => [
                                        'product_id' => $item->product_id,
                                        'unit_cost' => $item->unit_cost,
                                        'quantity' => $item->quantity,
                                    ])->values()->all(),
                                ];
                            @endphp

                            {{-- PURCHASE ROW --}}
                            <tr
                                x-show="matchesSearch(
                                    @js($purchase->reference),
                                    @js($purchase->supplier_name),
                                    @js($purchase->supplier_contact),
                                    @js($status)
                                )"
                                class="transition hover:bg-gray-50"
                            >
                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="font-semibold text-gray-800">
                                        {{ $purchase->reference }}
                                    </div>
                                    <div class="mt-1 text-xs text-gray-400">
                                        {{ $purchase->items->count() }} item(s)
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-medium text-gray-800">
                                        {{ $purchase->supplier_name }}
                                    </div>
                                    <div class="mt-1 text-xs text-gray-500">
                                        {{ $purchase->supplier_contact ?: 'No contact provided' }}
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d M Y') }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $purchase->items->count() }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-gray-800">
                                    {{ number_format($totalCost, 2) }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>

                                {{-- ACTIONS --}}
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <div class="flex min-w-max flex-wrap items-center justify-end gap-2">

                                        {{-- VIEW --}}
                                        <button
                                            type="button"
                                            @click="toggleDetails({{ $purchase->id }})"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 px-3 py-2 text-xs font-medium text-gray-600 transition hover:bg-gray-100"
                                        >
                                            <i class="fas fa-eye"></i>
                                            View
                                        </button>

                                        {{-- DRAFT ACTIONS --}}
                                        @if($status === 'draft')

                                            <button
                                                type="button"
                                                @click="openEditModal({{ \Illuminate\Support\Js::from($editData) }})"
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-3 py-2 text-xs font-medium text-blue-700 transition hover:bg-blue-100"
                                            >
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </button>

                                            <button
                                                type="button"
                                                @click="openDeleteModal(
                                                    @js(route('manager.purchases.delete', $purchase)),
                                                    @js($purchase->reference)
                                                )"
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-2 text-xs font-medium text-red-700 transition hover:bg-red-100"
                                            >
                                                <i class="fas fa-trash"></i>
                                                Delete
                                            </button>

                                            <button
                                                type="button"
                                                @click="openOrderModal(
                                                    @js(route('manager.purchases.confirm_order', $purchase)),
                                                    @js($purchase->reference)
                                                )"
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-green-50 px-3 py-2 text-xs font-medium text-green-700 transition hover:bg-green-100"
                                            >
                                                <i class="fas fa-paper-plane"></i>
                                                Confirm Order
                                            </button>

                                        {{-- ORDERED ACTIONS --}}
                                        @elseif($status === 'ordered')

                                            <button
                                                type="button"
                                                @click="openReceptionModal(
                                                    @js(route('manager.purchases.confirm_reception', $purchase)),
                                                    @js($purchase->reference)
                                                )"
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-green-50 px-3 py-2 text-xs font-medium text-green-700 transition hover:bg-green-100"
                                            >
                                                <i class="fas fa-check"></i>
                                                Receive
                                            </button>

                                            <button
                                                type="button"
                                                @click="openCancelModal(
                                                    @js(route('manager.purchases.cancel', $purchase)),
                                                    @js($purchase->reference)
                                                )"
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-2 text-xs font-medium text-red-700 transition hover:bg-red-100"
                                            >
                                                <i class="fas fa-times"></i>
                                                Cancel
                                            </button>

                                        @endif
                                    </div>
                                </td>
                            </tr>

                            {{-- EXPANDED PURCHASE DETAILS --}}
                            <tr
                                x-show="expandedPurchase === {{ $purchase->id }} && matchesSearch(
                                    @js($purchase->reference),
                                    @js($purchase->supplier_name),
                                    @js($purchase->supplier_contact),
                                    @js($status)
                                )"
                                x-cloak
                                x-transition
                                class="bg-gray-50"
                            >
                                <td colspan="7" class="px-5 py-5">

                                    <div class="rounded-lg border border-gray-200 bg-white p-4">

                                        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                            <h3 class="font-semibold text-gray-800">
                                                Purchase Details
                                            </h3>

                                            <span class="text-xs text-gray-500">
                                                Reference: {{ $purchase->reference }}
                                            </span>
                                        </div>

                                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                                            <div>
                                                <p class="text-xs text-gray-500">Supplier</p>
                                                <p class="mt-1 text-sm font-medium text-gray-800">
                                                    {{ $purchase->supplier_name }}
                                                </p>
                                            </div>

                                            <div>
                                                <p class="text-xs text-gray-500">Supplier Contact</p>
                                                <p class="mt-1 text-sm font-medium text-gray-800">
                                                    {{ $purchase->supplier_contact ?: 'Not provided' }}
                                                </p>
                                            </div>

                                            <div>
                                                <p class="text-xs text-gray-500">Purchase Date</p>
                                                <p class="mt-1 text-sm font-medium text-gray-800">
                                                    {{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d M Y') }}
                                                </p>
                                            </div>

                                            @if($purchase->received_date)
                                                <div>
                                                    <p class="text-xs text-gray-500">Received Date</p>
                                                    <p class="mt-1 text-sm font-medium text-gray-800">
                                                        {{ \Carbon\Carbon::parse($purchase->received_date)->format('d M Y') }}
                                                    </p>
                                                </div>
                                            @endif
                                        </div>

                                        {{-- ITEMS --}}
                                        <div class="mt-5 overflow-x-auto">
                                            <table class="min-w-full divide-y divide-gray-100">

                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500">
                                                            Product
                                                        </th>
                                                        <th class="px-3 py-2 text-right text-xs font-semibold text-gray-500">
                                                            Unit Cost
                                                        </th>
                                                        <th class="px-3 py-2 text-right text-xs font-semibold text-gray-500">
                                                            Quantity
                                                        </th>
                                                        <th class="px-3 py-2 text-right text-xs font-semibold text-gray-500">
                                                            Subtotal
                                                        </th>
                                                    </tr>
                                                </thead>

                                                <tbody class="divide-y divide-gray-100">
                                                    @foreach($purchase->items as $item)
                                                        <tr>
                                                            <td class="px-3 py-3 text-sm text-gray-800">
                                                                {{ $item->product_name }}
                                                            </td>

                                                            <td class="px-3 py-3 text-right text-sm text-gray-600">
                                                                {{ number_format((float) $item->unit_cost, 2) }}
                                                            </td>

                                                            <td class="px-3 py-3 text-right text-sm text-gray-600">
                                                                {{ $item->quantity }}
                                                            </td>

                                                            <td class="px-3 py-3 text-right text-sm font-medium text-gray-800">
                                                                {{ number_format((float) $item->unit_cost * (float) $item->quantity, 2) }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        {{-- TOTALS --}}
                                        <div class="mt-4 flex justify-end">
                                            <div class="w-full space-y-2 sm:w-72">

                                                <div class="flex justify-between text-sm text-gray-600">
                                                    <span>Items Subtotal</span>
                                                    <span>{{ number_format($itemsSubtotal, 2) }}</span>
                                                </div>

                                                <div class="flex justify-between text-sm text-gray-600">
                                                    <span>Additional Cost</span>
                                                    <span>
                                                        {{ number_format((float) ($purchase->additional_cost ?? 0), 2) }}
                                                    </span>
                                                </div>

                                                <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-bold text-gray-800">
                                                    <span>Total</span>
                                                    <span>{{ number_format($totalCost, 2) }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        @if($purchase->notes)
                                            <div class="mt-4 border-t border-gray-100 pt-3">
                                                <p class="text-xs font-semibold text-gray-500">Notes</p>
                                                <p class="mt-1 text-sm text-gray-700">
                                                    {{ $purchase->notes }}
                                                </p>
                                            </div>
                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                        <i class="fas fa-shopping-bag text-xl"></i>
                                    </div>

                                    <p class="mt-3 font-medium text-gray-700">
                                        No purchases found
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Create your first purchase to get started.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>


        {{-- CREATE / EDIT MODAL --}}
        <div
            x-show="showFormModal"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/50 p-4"
            @keydown.escape.window="showFormModal = false"
        >
            <div
                @click.outside="showFormModal = false"
                x-transition
                class="my-8 w-full max-w-3xl rounded-xl bg-white shadow-xl"
            >

                {{-- MODAL HEADER --}}
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <div>
                        <h2
                            class="text-lg font-bold text-gray-800"
                            x-text="formMode === 'create' ? 'Create Purchase' : 'Update Purchase'"
                        ></h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Enter supplier details and purchased products.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="showFormModal = false"
                        class="text-gray-400 transition hover:text-gray-700"
                    >
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <form :action="formAction" method="POST" class="max-h-[75vh] overflow-y-auto">
                    @csrf

                    <template x-if="formMode === 'edit'">
                        <input type="hidden" name="_method" value="PATCH">
                    </template>

                    <div class="space-y-5 p-6">

                        {{-- SUPPLIER INFORMATION --}}
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Supplier Name <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="supplier_name"
                                    x-model="form.supplier_name"
                                    required
                                    maxlength="255"
                                    class="w-full rounded-lg border border-gray-200 bg-white p-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"
                                    placeholder="Enter supplier name"
                                >
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Supplier Contact
                                </label>

                                <input
                                    type="text"
                                    name="supplier_contact"
                                    x-model="form.supplier_contact"
                                    maxlength="255"
                                    class="w-full rounded-lg border border-gray-200 bg-white p-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"
                                    placeholder="Phone or email"
                                >
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Purchase Date <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="date"
                                    name="purchase_date"
                                    x-model="form.purchase_date"
                                    required
                                    class="w-full rounded-lg border border-gray-200 bg-white p-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"
                                >
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Additional Cost
                                </label>

                                <input
                                    type="number"
                                    name="additional_cost"
                                    x-model.number="form.additional_cost"
                                    min="0"
                                    step="0.01"
                                    class="w-full rounded-lg border border-gray-200 bg-white p-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"
                                    placeholder="0.00"
                                >
                            </div>

                        </div>

                        {{-- PURCHASE ITEMS --}}
                        <div class="border-t border-gray-100 pt-5">

                            <div class="mb-3 flex items-center justify-between">
                                <div>
                                    <h3 class="font-semibold text-gray-800">Purchase Items</h3>
                                    <p class="mt-1 text-xs text-gray-500">
                                        Add the products and quantities included in this purchase.
                                    </p>
                                </div>

                                <button
                                    type="button"
                                    @click="addItem()"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-pink-50 px-3 py-2 text-xs font-semibold text-pink-700 transition hover:bg-pink-100"
                                >
                                    <i class="fas fa-plus"></i>
                                    Add Item
                                </button>
                            </div>

                            <div class="space-y-3">

                                <template x-for="(item, index) in form.items" :key="item.key">

                                    <div class="rounded-lg border border-gray-200 p-3">

                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-12">

                                            {{-- PRODUCT --}}
                                            <div class="sm:col-span-5">
                                                <label class="mb-1 block text-xs font-medium text-gray-600">
                                                    Product
                                                </label>

                                                <select
                                                    :name="`items[${index}][product_id]`"
                                                    x-model="item.product_id"
                                                    @change="updateItemCost(index, $event)"
                                                    required
                                                    class="w-full rounded-lg border border-gray-200 bg-white p-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"
                                                >
                                                    <option value="">Select product</option>

                                                    @foreach($products as $product)
                                                        <option
                                                            value="{{ $product->id }}"
                                                            data-cost="{{ $product->unit_cost }}"
                                                        >
                                                            {{ $product->title }} ({{ $product->reference }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            {{-- UNIT COST --}}
                                            <div class="sm:col-span-2">
                                                <label class="mb-1 block text-xs font-medium text-gray-600">
                                                    Unit Cost
                                                </label>

                                                <input
                                                    type="number"
                                                    :name="`items[${index}][unit_cost]`"
                                                    x-model.number="item.unit_cost"
                                                    min="0"
                                                    step="0.01"
                                                    required
                                                    class="w-full rounded-lg border border-gray-200 bg-white p-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"
                                                >
                                            </div>

                                            {{-- QUANTITY --}}
                                            <div class="sm:col-span-2">
                                                <label class="mb-1 block text-xs font-medium text-gray-600">
                                                    Quantity
                                                </label>

                                                <input
                                                    type="number"
                                                    :name="`items[${index}][quantity]`"
                                                    x-model.number="item.quantity"
                                                    min="0.01"
                                                    step="0.01"
                                                    required
                                                    class="w-full rounded-lg border border-gray-200 bg-white p-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"
                                                >
                                            </div>

                                            {{-- SUBTOTAL / REMOVE --}}
                                            <div class="flex items-end sm:col-span-3">
                                                <div class="flex w-full items-center justify-between gap-2">

                                                    <div>
                                                        <p class="text-xs text-gray-500">Subtotal</p>
                                                        <p
                                                            class="mt-1 text-sm font-semibold text-gray-800"
                                                            x-text="formatMoney(
                                                                (Number(item.unit_cost) || 0) *
                                                                (Number(item.quantity) || 0)
                                                            )"
                                                        ></p>
                                                    </div>

                                                    <button
                                                        type="button"
                                                        @click="removeItem(index)"
                                                        :disabled="form.items.length <= 1"
                                                        class="rounded-lg p-2 text-red-500 transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-30"
                                                        title="Remove item"
                                                    >
                                                        <i class="fas fa-trash"></i>
                                                    </button>

                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </template>
                            </div>
                        </div>

                        {{-- ESTIMATED TOTAL --}}
                        <div class="rounded-lg bg-pink-50 p-4">

                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span>Items Subtotal</span>
                                <span x-text="formatMoney(itemsSubtotal)"></span>
                            </div>

                            <div class="mt-2 flex items-center justify-between text-sm text-gray-600">
                                <span>Additional Cost</span>
                                <span x-text="formatMoney(Number(form.additional_cost) || 0)"></span>
                            </div>

                            <div class="mt-3 flex items-center justify-between border-t border-pink-100 pt-3">
                                <span class="font-semibold text-gray-800">Estimated Total</span>
                                <span
                                    class="text-lg font-bold text-pink-700"
                                    x-text="formatMoney(totalAmount)"
                                ></span>
                            </div>

                        </div>

                        {{-- NOTES --}}
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                Notes
                            </label>

                            <textarea
                                name="notes"
                                x-model="form.notes"
                                rows="3"
                                maxlength="255"
                                class="w-full rounded-lg border border-gray-200 bg-white p-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"
                                placeholder="Additional information about this purchase..."
                            ></textarea>
                        </div>

                    </div>

                    {{-- FORM FOOTER --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:justify-end">

                        <button
                            type="button"
                            @click="showFormModal = false"
                            class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="rounded-lg bg-pink-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-pink-700"
                            x-text="formMode === 'create' ? 'Create Purchase' : 'Save Changes'"
                        ></button>

                    </div>
                </form>
            </div>
        </div>


        {{-- DELETE CONFIRMATION MODAL --}}
        <div
            x-show="showDeleteModal"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        >
            <div
                @click.outside="showDeleteModal = false"
                x-transition
                class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl"
            >
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">
                    <i class="fas fa-trash text-lg"></i>
                </div>

                <h2 class="mt-4 text-lg font-bold text-gray-800">
                    Delete Purchase
                </h2>

                <p class="mt-2 text-sm leading-6 text-gray-500">
                    Are you sure you want to delete purchase
                    <strong class="text-gray-700" x-text="selectedReference"></strong>?
                    This action cannot be undone.
                </p>

                <form :action="deleteAction" method="POST" class="mt-6 flex justify-end gap-3">
                    @csrf
                    @method('DELETE')

                    <button
                        type="button"
                        @click="showDeleteModal = false"
                        class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700"
                    >
                        Delete Purchase
                    </button>
                </form>
            </div>
        </div>


        {{-- CONFIRM ORDER MODAL --}}
        <div
            x-show="showOrderModal"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        >
            <div
                @click.outside="showOrderModal = false"
                x-transition
                class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl"
            >
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                    <i class="fas fa-paper-plane text-lg"></i>
                </div>

                <h2 class="mt-4 text-lg font-bold text-gray-800">
                    Confirm Purchase Order
                </h2>

                <p class="mt-2 text-sm leading-6 text-gray-500">
                    Confirm that purchase
                    <strong class="text-gray-700" x-text="selectedReference"></strong>
                    has been ordered from the supplier.
                </p>

                <form :action="orderAction" method="POST" class="mt-6 flex justify-end gap-3">
                    @csrf

                    <button
                        type="button"
                        @click="showOrderModal = false"
                        class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
                    >
                        Confirm Order
                    </button>
                </form>
            </div>
        </div>


        {{-- CANCEL PURCHASE MODAL --}}
        <div
            x-show="showCancelModal"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        >
            <div
                @click.outside="showCancelModal = false"
                x-transition
                class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl"
            >
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">
                    <i class="fas fa-times-circle text-lg"></i>
                </div>

                <h2 class="mt-4 text-lg font-bold text-gray-800">
                    Cancel Purchase
                </h2>

                <p class="mt-2 text-sm leading-6 text-gray-500">
                    Are you sure you want to cancel purchase
                    <strong class="text-gray-700" x-text="selectedReference"></strong>?
                </p>

                <form :action="cancelAction" method="POST" class="mt-6 flex justify-end gap-3">
                    @csrf

                    <button
                        type="button"
                        @click="showCancelModal = false"
                        class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50"
                    >
                        Keep Purchase
                    </button>

                    <button
                        type="submit"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700"
                    >
                        Confirm Cancellation
                    </button>
                </form>
            </div>
        </div>


        {{-- CONFIRM RECEPTION MODAL --}}
        <div
            x-show="showReceptionModal"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        >
            <div
                @click.outside="showReceptionModal = false"
                x-transition
                class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl"
            >
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-green-50 text-green-600">
                    <i class="fas fa-box-open text-lg"></i>
                </div>

                <h2 class="mt-4 text-lg font-bold text-gray-800">
                    Confirm Reception
                </h2>

                <p class="mt-2 text-sm leading-6 text-gray-500">
                    Confirm that the products for purchase
                    <strong class="text-gray-700" x-text="selectedReference"></strong>
                    have physically been received.
                    This will record the stock receipt and inventory movements.
                </p>

                <form :action="receptionAction" method="POST" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Reception Date <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="date"
                            name="received_date"
                            x-model="receivedDate"
                            required
                            class="w-full rounded-lg border border-gray-200 bg-white p-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"
                        >
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Reception Note
                        </label>

                        <textarea
                            name="note"
                            rows="3"
                            maxlength="1000"
                            class="w-full rounded-lg border border-gray-200 bg-white p-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"
                            placeholder="Optional reception notes..."
                        ></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">

                        <button
                            type="button"
                            @click="showReceptionModal = false"
                            class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700"
                        >
                            Confirm Reception
                        </button>

                    </div>
                </form>
            </div>
        </div>

    </div>


    {{-- ALPINE COMPONENT --}}
    @push('scripts')
        <script>
            function purchaseManager() {
                return {
                    search: '',
                    expandedPurchase: null,

                    showFormModal: false,
                    showDeleteModal: false,
                    showOrderModal: false,
                    showCancelModal: false,
                    showReceptionModal: false,

                    formMode: 'create',

                    formAction: '',
                    deleteAction: '',
                    orderAction: '',
                    cancelAction: '',
                    receptionAction: '',

                    selectedReference: '',
                    receivedDate: new Date().toISOString().slice(0, 10),

                    nextItemKey: 1,

                    form: {
                        supplier_name: '',
                        supplier_contact: '',
                        purchase_date: new Date().toISOString().slice(0, 10),
                        additional_cost: 0,
                        notes: '',
                        items: []
                    },

                    // Lowercase and remove every whitespace character.
                    normalizeStatus(status) {
                        return String(status ?? '')
                            .toLowerCase()
                            .replace(/\s+/g, '');
                    },

                    matchesSearch(...values) {
                        const query = this.search.toLowerCase().trim();

                        if (!query) {
                            return true;
                        }

                        return values.some(value =>
                            String(value ?? '').toLowerCase().includes(query)
                        );
                    },

                    toggleDetails(id) {
                        this.expandedPurchase =
                            this.expandedPurchase === id ? null : id;
                    },

                    newItem() {
                        return {
                            key: this.nextItemKey++,
                            product_id: '',
                            unit_cost: 0,
                            quantity: 1
                        };
                    },

                    emptyForm() {
                        return {
                            supplier_name: '',
                            supplier_contact: '',
                            purchase_date: new Date().toISOString().slice(0, 10),
                            additional_cost: 0,
                            notes: '',
                            items: [this.newItem()]
                        };
                    },

                    openCreateModal() {
                        this.formMode = 'create';
                        this.formAction = @js(route('manager.purchases.store'));
                        this.form = this.emptyForm();
                        this.showFormModal = true;
                    },

                    openEditModal(purchase) {
                        this.formMode = 'edit';

                        // Exact URL generated by Laravel for this purchase.
                        this.formAction = purchase.update_url;

                        this.form = {
                            supplier_name: purchase.supplier_name ?? '',
                            supplier_contact: purchase.supplier_contact ?? '',
                            purchase_date: purchase.purchase_date ?? '',
                            additional_cost: Number(purchase.additional_cost ?? 0),
                            notes: purchase.notes ?? '',

                            items: (purchase.items ?? []).map(item => ({
                                key: this.nextItemKey++,
                                product_id: String(item.product_id ?? ''),
                                unit_cost: Number(item.unit_cost ?? 0),
                                quantity: Number(item.quantity ?? 1)
                            }))
                        };

                        if (this.form.items.length === 0) {
                            this.form.items.push(this.newItem());
                        }

                        this.showFormModal = true;
                    },

                    addItem() {
                        this.form.items.push(this.newItem());
                    },

                    removeItem(index) {
                        if (this.form.items.length > 1) {
                            this.form.items.splice(index, 1);
                        }
                    },

                    updateItemCost(index, event) {
                        const selectedOption =
                            event.target.options[event.target.selectedIndex];

                        if (selectedOption && selectedOption.dataset.cost !== undefined) {
                            this.form.items[index].unit_cost =
                                Number(selectedOption.dataset.cost);
                        }
                    },

                    get itemsSubtotal() {
                        return this.form.items.reduce((total, item) => {
                            const cost = Number(item.unit_cost) || 0;
                            const quantity = Number(item.quantity) || 0;

                            return total + (cost * quantity);
                        }, 0);
                    },

                    get totalAmount() {
                        return this.itemsSubtotal +
                            (Number(this.form.additional_cost) || 0);
                    },

                    formatMoney(value) {
                        return new Intl.NumberFormat(undefined, {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }).format(Number(value) || 0);
                    },

                    openDeleteModal(url, reference) {
                        this.deleteAction = url;
                        this.selectedReference = reference;
                        this.showDeleteModal = true;
                    },

                    openOrderModal(url, reference) {
                        this.orderAction = url;
                        this.selectedReference = reference;
                        this.showOrderModal = true;
                    },

                    openCancelModal(url, reference) {
                        this.cancelAction = url;
                        this.selectedReference = reference;
                        this.showCancelModal = true;
                    },

                    openReceptionModal(url, reference) {
                        this.receptionAction = url;
                        this.selectedReference = reference;
                        this.receivedDate = new Date().toISOString().slice(0, 10);
                        this.showReceptionModal = true;
                    }
                };
            }
        </script>
    @endpush

</x-manager-layout>


<x-manager-layout title="Orders">

    <div class="space-y-6">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Orders</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Manage customer orders, payments and fulfilment.
                </p>
            </div>

            <div class="text-sm text-gray-500">
                {{ $orders->total() }} total orders
            </div>
        </div>

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div class="flex items-start gap-3 p-4 rounded-xl bg-green-50 border border-green-100 text-green-700">
                <i data-lucide="check-circle" class="w-5 h-5 shrink-0"></i>
                <p class="text-sm">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-start gap-3 p-4 rounded-xl bg-red-50 border border-red-100 text-red-700">
                <i data-lucide="alert-circle" class="w-5 h-5 shrink-0"></i>
                <p class="text-sm">{{ session('error') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-100 text-red-700">
                <p class="font-semibold text-sm mb-2">Please correct the following:</p>
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- STATUS SUMMARY --}}
        @php
            $statusCards = [
                [
                    'label' => 'Pending',
                    'status' => 'pending',
                    'icon' => 'clock',
                    'color' => 'text-amber-600',
                    'background' => 'bg-amber-50',
                ],
                [
                    'label' => 'Confirmed',
                    'status' => 'confirmed',
                    'icon' => 'check-circle',
                    'color' => 'text-blue-600',
                    'background' => 'bg-blue-50',
                ],
                [
                    'label' => 'Processing',
                    'status' => 'processing',
                    'icon' => 'package',
                    'color' => 'text-purple-600',
                    'background' => 'bg-purple-50',
                ],
                [
                    'label' => 'Completed',
                    'status' => 'completed',
                    'icon' => 'check-check',
                    'color' => 'text-green-600',
                    'background' => 'bg-green-50',
                ],
            ];

            $statusStyles = [
                'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
                'confirmed' => 'bg-blue-50 text-blue-700 ring-blue-200',
                'processing' => 'bg-purple-50 text-purple-700 ring-purple-200',
                'ready' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
                'out for delivery' => 'bg-orange-50 text-orange-700 ring-orange-200',
                'completed' => 'bg-green-50 text-green-700 ring-green-200',
                'cancelled' => 'bg-red-50 text-red-700 ring-red-200',
            ];

            $nextStatuses = [
                'confirmed' => ['processing'],
                'processing' => ['ready'],
                'ready' => ['out for delivery', 'completed'],
                'out for delivery' => ['completed'],
            ];
        @endphp

        <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">

            @foreach($statusCards as $card)
                <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <p class="text-sm text-gray-500">
                                {{ $card['label'] }}
                            </p>

                            <p class="text-2xl font-semibold mt-2 {{ $card['color'] }}">
                                {{ $statusCounts[$card['status']] ?? 0 }}
                            </p>
                        </div>

                        <div class="w-10 h-10 rounded-xl {{ $card['background'] }} {{ $card['color'] }} flex items-center justify-center">
                            <i data-lucide="{{ $card['icon'] }}" class="w-5 h-5"></i>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        {{-- ALL ORDERS --}}
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

            <div class="p-5 sm:p-6 border-b border-gray-100">
                <h2 class="font-semibold text-gray-900">All Orders</h2>
                <p class="text-sm text-gray-500 mt-1">
                    View order information and manage each order.
                </p>
            </div>

            <div class="p-4 sm:p-5 space-y-4">

                @forelse($orders as $order)

                    @php
                        $payment = $payments->get($order->id);

                        $isFullyPaid = $payment
                            && $payment->paid_at !== null
                            && round((float) $payment->amount, 2)
                                === round((float) $order->total_amount, 2);

                        $availableStatuses = $nextStatuses[$order->status] ?? [];

                        $statusClass = $statusStyles[$order->status]
                            ?? 'bg-gray-50 text-gray-700 ring-gray-200';
                    @endphp

                    <article class="border border-gray-200 rounded-xl hover:border-gray-300 transition-colors">

                        {{-- ORDER CARD HEADER --}}
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-4 border-b border-gray-100">

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">

                                    <h3 class="font-semibold text-gray-900">
                                        {{ $order->reference }}
                                    </h3>

                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium ring-1 ring-inset {{ $statusClass }}">
                                        {{ ucfirst($order->status) }}
                                    </span>

                                </div>

                                <p class="text-xs text-gray-400 mt-2">
                                    <i data-lucide="calendar" class="w-3 h-3 inline-block mr-1"></i>
                                    {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, H:i') }}
                                </p>
                            </div>

                            <div class="sm:text-right">
                                <p class="text-xs text-gray-500">Order total</p>
                                <p class="text-lg font-bold text-gray-900 mt-1">
                                    {{ number_format($order->total_amount, 2) }}
                                </p>
                            </div>

                        </div>

                        {{-- ORDER INFORMATION --}}
                        <div class="p-4">

                            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                                {{-- CUSTOMER --}}
                                <div class="flex items-start gap-3 min-w-0">

                                    <div class="w-9 h-9 shrink-0 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                        <i data-lucide="user-round" class="w-4 h-4"></i>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-xs text-gray-400 mb-1">Customer</p>

                                        <p class="font-medium text-sm text-gray-900 truncate">
                                            {{ $order->customer_name }}
                                        </p>

                                        <p class="text-xs text-gray-500 truncate mt-1">
                                            {{ $order->customer_email }}
                                        </p>

                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $order->customer_phone }}
                                        </p>
                                    </div>

                                </div>

                                {{-- PRODUCTS --}}
                                <div class="flex items-start gap-3 min-w-0">

                                    <div class="w-9 h-9 shrink-0 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                                        <i data-lucide="package" class="w-4 h-4"></i>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-xs text-gray-400 mb-1">Products</p>

                                        <p class="text-sm text-gray-700 line-clamp-2">
                                            {{ $order->products_order ?? 'No products found' }}
                                        </p>
                                    </div>

                                </div>

                                {{-- PAYMENT --}}
                                <div class="flex items-start gap-3 min-w-0">

                                    <div class="w-9 h-9 shrink-0 rounded-lg bg-green-50 text-green-600 flex items-center justify-center">
                                        <i data-lucide="wallet" class="w-4 h-4"></i>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-xs text-gray-400 mb-1">Payment</p>

                                        @if($isFullyPaid)
                                            <span class="inline-flex items-center gap-1.5 text-sm font-medium text-green-700">
                                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                                                Paid
                                            </span>
                                        @elseif($payment)
                                            <span class="inline-flex items-center gap-1.5 text-sm font-medium text-red-600">
                                                <i data-lucide="alert-circle" class="w-4 h-4"></i>
                                                Amount mismatch
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 text-sm font-medium text-amber-700">
                                                <i data-lucide="clock" class="w-4 h-4"></i>
                                                Unpaid
                                            </span>
                                        @endif

                                        @if($payment)
                                            <p class="text-xs text-gray-500 mt-1">
                                                {{ $payment->payment_method }}
                                            </p>
                                        @endif
                                    </div>

                                </div>

                                {{-- DELIVERY --}}
                                <div class="flex items-start gap-3 min-w-0">

                                    <div class="w-9 h-9 shrink-0 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center">
                                        <i data-lucide="truck" class="w-4 h-4"></i>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-xs text-gray-400 mb-1">Delivery</p>

                                        <p class="text-sm font-medium text-gray-800">
                                            {{ $order->delivery_method }}
                                        </p>

                                        <p class="text-xs text-gray-500 mt-1">
                                            Fee: {{ number_format($order->delivery_fee, 2) }}
                                        </p>
                                    </div>

                                </div>

                            </div>

                            {{-- CARD ACTIONS --}}
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-5 pt-4 border-t border-gray-100">

                                <p class="text-xs text-gray-400">
                                    Order #{{ $order->id }}
                                </p>

                                <div class="flex flex-wrap items-center gap-2">

                                    @if($order->status === 'pending' && !$payment)

                                        <button
                                            type="button"
                                            onclick="openModal('payment-modal-{{ $order->id }}')"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium rounded-lg bg-pink-600 text-white hover:bg-pink-700 transition"
                                        >
                                            <i data-lucide="wallet" class="w-3.5 h-3.5"></i>
                                            Record Payment
                                        </button>

                                    @endif

                                    @if($order->status === 'pending' && $isFullyPaid)

                                        <form
                                            action="{{ route('orders.confirm', $order->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Confirm this order and generate its sale receipt?')"
                                        >
                                            @csrf

                                            <button
                                                type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium rounded-lg bg-green-600 text-white hover:bg-green-700 transition"
                                            >
                                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                                Confirm
                                            </button>
                                        </form>

                                    @endif

                                    <button
                                        type="button"
                                        onclick="openModal('status-modal-{{ $order->id }}')"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium rounded-lg border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 transition"
                                    >
                                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                                        Update Status
                                    </button>

                                    <button
                                        type="button"
                                        onclick="openModal('order-modal-{{ $order->id }}')"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50 transition"
                                    >
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        Details
                                    </button>

                                </div>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="py-16 text-center">

                        <div class="w-14 h-14 mx-auto rounded-full bg-gray-100 flex items-center justify-center text-gray-400">
                            <i data-lucide="shopping-bag" class="w-6 h-6"></i>
                        </div>

                        <h3 class="font-semibold text-gray-900 mt-4">
                            No orders yet
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Customer orders will appear here.
                        </p>

                    </div>

                @endforelse

            </div>

            {{-- PAGINATION --}}
            @if($orders->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $orders->links() }}
                </div>
            @endif

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- ORDER MODALS --}}
    {{-- ========================================================= --}}

    @foreach($orders as $order)

        @php
            $payment = $payments->get($order->id);

            $isFullyPaid = $payment
                && $payment->paid_at !== null
                && round((float) $payment->amount, 2)
                    === round((float) $order->total_amount, 2);

            $availableStatuses = $nextStatuses[$order->status] ?? [];
        @endphp


        {{-- ===================================================== --}}
        {{-- PAYMENT MODAL --}}
        {{-- ===================================================== --}}

        @if($order->status === 'pending' && !$payment)

            <div
                id="payment-modal-{{ $order->id }}"
                class="hidden fixed inset-0 z-[70] overflow-y-auto"
                onclick="if(event.target === this) closeModal('payment-modal-{{ $order->id }}')"
            >

                <div class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>

                <div class="relative min-h-screen flex items-center justify-center p-4">

                    <div class="relative bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden">

                        <div class="flex items-center justify-between p-5 border-b border-gray-100">

                            <div>
                                <p class="text-xs uppercase tracking-wider text-pink-600 font-semibold">
                                    Payment registration
                                </p>

                                <h2 class="text-xl font-semibold text-gray-900 mt-1">
                                    {{ $order->reference }}
                                </h2>
                            </div>

                            <button
                                type="button"
                                onclick="closeModal('payment-modal-{{ $order->id }}')"
                                class="p-2 rounded-lg hover:bg-gray-100 text-gray-500"
                            >
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>

                        </div>

                        <form action="{{ route('orders.payment', $order->id) }}" method="POST">

                            @csrf

                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <input type="hidden" name="form_type" value="payment">

                            <div class="p-5 space-y-4">

                                <div class="bg-pink-50 rounded-xl p-4">

                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Customer</span>
                                        <span class="font-medium text-gray-900">
                                            {{ $order->customer_name }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between mt-3 pt-3 border-t border-pink-100">
                                        <span class="font-medium text-gray-700">
                                            Full order amount
                                        </span>

                                        <span class="text-xl font-bold text-pink-600">
                                            {{ number_format($order->total_amount, 2) }}
                                        </span>
                                    </div>

                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Amount received
                                    </label>

                                    <input
                                        type="number"
                                        name="amount"
                                        step="0.01"
                                        min="0.01"
                                        required
                                        value="{{ old('order_id') == $order->id ? old('amount') : number_format($order->total_amount, 2, '.', '') }}"
                                        class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Payment method
                                    </label>

                                    <select
                                        name="payment_method"
                                        required
                                        class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500"
                                    >
                                        <option value="">Select payment method</option>

                                        @foreach(['Cash', 'Mobile Money', 'Bank Transfer', 'Other'] as $method)
                                            <option
                                                value="{{ $method }}"
                                                @selected(old('order_id') == $order->id && old('payment_method') === $method)
                                            >
                                                {{ $method }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Payment date
                                    </label>

                                    <input
                                        type="datetime-local"
                                        name="paid_at"
                                        required
                                        value="{{ old('order_id') == $order->id ? old('paid_at') : now()->format('Y-m-d\TH:i') }}"
                                        class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Notes (optional)
                                    </label>

                                    <textarea
                                        name="notes"
                                        rows="3"
                                        class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500"
                                    >{{ old('order_id') == $order->id ? old('notes') : '' }}</textarea>
                                </div>

                            </div>

                            <div class="flex justify-end gap-3 p-5 border-t border-gray-100 bg-gray-50">

                                <button
                                    type="button"
                                    onclick="closeModal('payment-modal-{{ $order->id }}')"
                                    class="px-4 py-2.5 text-sm rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-100"
                                >
                                    Cancel
                                </button>

                                <button
                                    type="submit"
                                    class="px-4 py-2.5 text-sm rounded-lg bg-pink-600 text-white hover:bg-pink-700"
                                >
                                    Record full payment
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        @endif


        {{-- ===================================================== --}}
        {{-- STATUS UPDATE MODAL --}}
        {{-- ===================================================== --}}

        <div
            id="status-modal-{{ $order->id }}"
            class="hidden fixed inset-0 z-[70] overflow-y-auto"
            onclick="if(event.target === this) closeModal('status-modal-{{ $order->id }}')"
        >

            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>

            <div class="relative min-h-screen flex items-center justify-center p-4">

                <div class="relative bg-white w-full max-w-md rounded-2xl shadow-xl overflow-hidden">

                    <div class="flex items-center justify-between p-5 border-b border-gray-100">

                        <div>
                            <p class="text-xs uppercase tracking-wider text-blue-600 font-semibold">
                                Order fulfilment
                            </p>

                            <h2 class="text-xl font-semibold text-gray-900 mt-1">
                                Update order status
                            </h2>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $order->reference }}
                            </p>
                        </div>

                        <button
                            type="button"
                            onclick="closeModal('status-modal-{{ $order->id }}')"
                            class="p-2 rounded-lg hover:bg-gray-100 text-gray-500"
                        >
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>

                    </div>

                    <div class="p-5 space-y-4">

                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500">Current status</p>

                            <p class="font-semibold text-gray-900 mt-1">
                                {{ ucfirst($order->status) }}
                            </p>
                        </div>

                        @if($order->status === 'pending')

                            <div class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                                <p class="font-semibold">
                                    This order is still pending.
                                </p>

                                <p class="mt-1">
                                    Record the full payment and confirm the order before moving it to Processing.
                                </p>
                            </div>

                            @if(!$payment)

                                <button
                                    type="button"
                                    onclick="closeModal('status-modal-{{ $order->id }}'); openModal('payment-modal-{{ $order->id }}')"
                                    class="w-full px-4 py-3 rounded-xl bg-pink-600 text-white text-sm font-medium hover:bg-pink-700"
                                >
                                    Register payment
                                </button>

                            @elseif($isFullyPaid)

                                <form
                                    action="{{ route('orders.confirm', $order->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Confirm this order and generate its sale receipt?')"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="w-full px-4 py-3 rounded-xl bg-green-600 text-white text-sm font-medium hover:bg-green-700"
                                    >
                                        Confirm order
                                    </button>
                                </form>

                            @else

                                <div class="rounded-xl bg-red-50 p-4 text-sm text-red-700">
                                    The recorded payment does not match the order total. Review the payment before proceeding.
                                </div>

                            @endif

                        @elseif(count($availableStatuses))

                            <form
                                action="{{ route('orders.status', $order->id) }}"
                                method="POST"
                            >

                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="order_id" value="{{ $order->id }}">
                                <input type="hidden" name="form_type" value="status">

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Select next status
                                    </label>

                                    <select
                                        name="status"
                                        required
                                        class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500"
                                    >
                                        <option value="">Choose a status</option>

                                        @foreach($availableStatuses as $status)
                                            <option
                                                value="{{ $status }}"
                                                @selected(old('order_id') == $order->id && old('status') === $status)
                                            >
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                @if(in_array('out for delivery', $availableStatuses))
                                    <div class="mt-4 flex gap-3 p-3 rounded-xl bg-orange-50 text-orange-700">

                                        <i data-lucide="alert-circle" class="w-5 h-5 shrink-0"></i>

                                        <p class="text-sm">
                                            Moving this order to Out for delivery will deduct the ordered quantities from inventory.
                                        </p>

                                    </div>
                                @endif

                                <div class="flex justify-end gap-3 mt-5">

                                    <button
                                        type="button"
                                        onclick="closeModal('status-modal-{{ $order->id }}')"
                                        class="px-4 py-2.5 text-sm rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50"
                                    >
                                        Cancel
                                    </button>

                                    <button
                                        type="submit"
                                        class="px-4 py-2.5 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700"
                                    >
                                        Update status
                                    </button>

                                </div>

                            </form>

                        @else

                            <div class="rounded-xl bg-gray-50 p-4 text-sm text-gray-600">
                                This order has no further status transitions available.
                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>


        {{-- ===================================================== --}}
        {{-- ORDER DETAILS MODAL --}}
        {{-- ===================================================== --}}

        <div
            id="order-modal-{{ $order->id }}"
            class="hidden fixed inset-0 z-[60] overflow-y-auto"
            onclick="if(event.target === this) closeModal('order-modal-{{ $order->id }}')"
        >

            <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>

            <div class="relative min-h-screen flex items-center justify-center p-4">

                <div class="relative bg-white w-full max-w-3xl rounded-2xl shadow-xl overflow-hidden">

                    {{-- DETAILS HEADER --}}
                    <div class="flex items-center justify-between p-5 border-b border-gray-100">

                        <div>
                            <p class="text-xs uppercase tracking-wider text-pink-600 font-semibold">
                                Order details
                            </p>

                            <h2 class="text-xl font-semibold text-gray-900 mt-1">
                                {{ $order->reference }}
                            </h2>
                        </div>

                        <button
                            type="button"
                            onclick="closeModal('order-modal-{{ $order->id }}')"
                            class="p-2 rounded-lg hover:bg-gray-100 text-gray-500"
                        >
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>

                    </div>


                    {{-- DETAILS CONTENT --}}
                    <div class="p-5 sm:p-6 space-y-6 max-h-[70vh] overflow-y-auto">

                        {{-- CUSTOMER INFORMATION --}}
                        <section>

                            <h3 class="font-semibold text-gray-900 mb-3">
                                Customer information
                            </h3>

                            <div class="grid sm:grid-cols-2 gap-4 bg-gray-50 rounded-xl p-4">

                                <div>
                                    <p class="text-xs text-gray-500">Name</p>
                                    <p class="font-medium mt-1">{{ $order->customer_name }}</p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-500">Phone</p>
                                    <p class="font-medium mt-1">{{ $order->customer_phone }}</p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-500">Email</p>
                                    <p class="font-medium mt-1 break-all">
                                        {{ $order->customer_email }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-500">Order date</p>
                                    <p class="font-medium mt-1">
                                        {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, H:i') }}
                                    </p>
                                </div>

                                <div class="sm:col-span-2">
                                    <p class="text-xs text-gray-500">Delivery address</p>
                                    <p class="font-medium mt-1">
                                        {{ $order->customer_address }}
                                    </p>
                                </div>

                            </div>

                        </section>


                        {{-- PRODUCTS --}}
                        <section>

                            <h3 class="font-semibold text-gray-900 mb-3">
                                Products ordered
                            </h3>

                            <div class="border border-gray-100 rounded-xl overflow-hidden">

                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">

                                        <thead class="bg-gray-50 text-gray-500">
                                            <tr>
                                                <th class="px-4 py-3 text-left font-medium">Product</th>
                                                <th class="px-4 py-3 text-center font-medium">Qty</th>
                                                <th class="px-4 py-3 text-right font-medium">Unit price</th>
                                                <th class="px-4 py-3 text-right font-medium">Subtotal</th>
                                            </tr>
                                        </thead>

                                        <tbody class="divide-y divide-gray-100">

                                            @foreach($orderItems->get($order->id, collect()) as $item)
                                                <tr>

                                                    <td class="px-4 py-3">
                                                        <p class="font-medium text-gray-900">
                                                            {{ $item->product_name }}
                                                        </p>

                                                        <p class="text-xs text-gray-400">
                                                            {{ $item->product_reference }}
                                                        </p>
                                                    </td>

                                                    <td class="px-4 py-3 text-center">
                                                        {{ $item->quantity }}
                                                    </td>

                                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                                        {{ number_format($item->unit_price, 2) }}
                                                    </td>

                                                    <td class="px-4 py-3 text-right font-medium whitespace-nowrap">
                                                        {{ number_format($item->subtotal, 2) }}
                                                    </td>

                                                </tr>
                                            @endforeach

                                        </tbody>

                                    </table>
                                </div>

                            </div>

                        </section>


                        {{-- DELIVERY INFORMATION --}}
                        <section class="border border-gray-100 rounded-xl p-4">

                            <h3 class="font-semibold text-gray-900 mb-3">
                                Delivery information
                            </h3>

                            <div class="grid sm:grid-cols-2 gap-4">

                                <div>
                                    <p class="text-xs text-gray-500">Delivery method</p>
                                    <p class="font-medium mt-1">
                                        {{ $order->delivery_method }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-500">Delivery fee</p>
                                    <p class="font-medium mt-1">
                                        {{ number_format($order->delivery_fee, 2) }}
                                    </p>
                                </div>

                            </div>

                            @if($order->status === 'pending' && !$payment)

                                <form
                                    action="{{ route('orders.delivery-fee', $order->id) }}"
                                    method="POST"
                                    class="mt-5 pt-4 border-t border-gray-100"
                                >

                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="order_id" value="{{ $order->id }}">

                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Update delivery fee
                                    </label>

                                    <div class="flex flex-col sm:flex-row gap-2">

                                        <input
                                            type="number"
                                            name="delivery_fee"
                                            min="0"
                                            step="0.01"
                                            required
                                            value="{{ old('order_id') == $order->id && old('form_type') === 'delivery_fee' ? old('delivery_fee') : number_format($order->delivery_fee, 2, '.', '') }}"
                                            class="w-full rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm"
                                        >

                                        <button
                                            type="submit"
                                            class="shrink-0 px-4 py-2.5 rounded-lg bg-gray-900 text-white text-sm hover:bg-gray-700"
                                        >
                                            Update fee
                                        </button>

                                    </div>

                                    <p class="text-xs text-gray-400 mt-2">
                                        The order total will be recalculated automatically.
                                    </p>

                                </form>

                            @endif

                        </section>


                        {{-- PAYMENT INFORMATION --}}
                        <section class="border border-gray-100 rounded-xl p-4">

                            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">

                                <h3 class="font-semibold text-gray-900">
                                    Payment information
                                </h3>

                                @if($isFullyPaid)

                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700">
                                        Fully paid
                                    </span>

                                @elseif($payment)

                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700">
                                        Amount mismatch
                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700">
                                        Unpaid
                                    </span>

                                @endif

                            </div>

                            @if($payment)

                                <div class="grid sm:grid-cols-2 gap-4">

                                    <div>
                                        <p class="text-xs text-gray-500">Payment reference</p>
                                        <p class="font-medium mt-1 break-all">
                                            {{ $payment->reference }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-500">Payment method</p>
                                        <p class="font-medium mt-1">
                                            {{ $payment->payment_method }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-500">Payment date</p>
                                        <p class="font-medium mt-1">
                                            {{ $payment->paid_at
                                                ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y, H:i')
                                                : 'Not paid yet' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-500">Amount recorded</p>
                                        <p class="font-semibold mt-1">
                                            {{ number_format($payment->amount, 2) }}
                                        </p>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <p class="text-xs text-gray-500">Payment notes</p>
                                        <p class="text-sm text-gray-700 mt-1">
                                            {{ $payment->notes ?: 'No notes' }}
                                        </p>
                                    </div>

                                </div>

                            @else

                                <p class="text-sm text-gray-500">
                                    No payment has been recorded for this order.
                                </p>

                            @endif

                        </section>


                        {{-- ORDER TOTALS --}}
                        <section class="bg-pink-50/70 rounded-xl p-4 space-y-3">

                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Subtotal</span>
                                <span>{{ number_format($order->subtotal, 2) }}</span>
                            </div>

                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Delivery fee</span>
                                <span>{{ number_format($order->delivery_fee, 2) }}</span>
                            </div>

                            <div class="border-t border-pink-100 pt-3 flex justify-between items-center">
                                <span class="font-semibold text-gray-900">
                                    Total amount
                                </span>

                                <span class="text-xl font-bold text-pink-600">
                                    {{ number_format($order->total_amount, 2) }}
                                </span>
                            </div>

                        </section>


                        {{-- CUSTOMER NOTES --}}
                        @if($order->notes)

                            <section>
                                <h3 class="font-semibold text-gray-900 mb-2">
                                    Customer notes
                                </h3>

                                <p class="text-sm text-gray-600 bg-gray-50 rounded-xl p-4">
                                    {{ $order->notes }}
                                </p>
                            </section>

                        @endif

                    </div>


                    {{-- DETAILS FOOTER --}}
                    <div class="p-5 border-t border-gray-100 flex flex-wrap justify-end gap-2">

                        <button
                            type="button"
                            onclick="closeModal('order-modal-{{ $order->id }}'); openModal('status-modal-{{ $order->id }}')"
                            class="px-4 py-2.5 text-sm rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100"
                        >
                            Update Status
                        </button>

                        <button
                            type="button"
                            onclick="closeModal('order-modal-{{ $order->id }}')"
                            class="px-4 py-2.5 text-sm rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50"
                        >
                            Close
                        </button>

                    </div>

                </div>

            </div>

        </div>

    @endforeach

</div>


{{-- ============================================================= --}}
{{-- MODAL JAVASCRIPT --}}
{{-- ============================================================= --}}

<script>

    function openModal(id) {
        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.add('hidden');

        const remainingModals = document.querySelectorAll(
            '[id^="payment-modal-"]:not(.hidden), ' +
            '[id^="status-modal-"]:not(.hidden), ' +
            '[id^="order-modal-"]:not(.hidden)'
        );

        if (remainingModals.length === 0) {
            document.body.classList.remove('overflow-hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {

        const orderId = @json(old('order_id'));
        const formType = @json(old('form_type'));

        if (!orderId) return;

        if (formType === 'payment') {
            openModal('payment-modal-' + orderId);
        }

        if (formType === 'status') {
            openModal('status-modal-' + orderId);
        }

    });

</script>

</x-manager-layout>

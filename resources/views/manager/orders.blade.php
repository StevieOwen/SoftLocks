
<x-manager-layout title="Orders">
    <div class="space-y-6">

        {{-- Page heading --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Orders</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Review customer orders, confirm payments and manage order fulfilment.
                </p>
            </div>

            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span class="w-2 h-2 rounded-full bg-pink-500"></span>
                {{ $orders->total() }} total orders
            </div>
        </div>

        {{-- Order status summary --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                $statusCards = [
                    ['label' => 'Pending', 'status' => 'pending', 'color' => 'text-amber-600', 'bg' => 'bg-amber-50'],
                    ['label' => 'Confirmed', 'status' => 'confirmed', 'color' => 'text-blue-600', 'bg' => 'bg-blue-50'],
                    ['label' => 'Processing', 'status' => 'processing', 'color' => 'text-purple-600', 'bg' => 'bg-purple-50'],
                    ['label' => 'Completed', 'status' => 'completed', 'color' => 'text-green-600', 'bg' => 'bg-green-50'],
                ];
            @endphp

            @foreach($statusCards as $card)
                <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm">
                    <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
                    <p class="text-2xl font-semibold mt-2 {{ $card['color'] }}">
                        {{ $statusCounts[$card['status']] ?? 0 }}
                    </p>
                </div>
            @endforeach
        </div>

        {{-- Orders table --}}
        <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">

            <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-gray-900">All Orders</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        A list of customer orders received by the store.
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="px-5 py-4 font-medium">Order</th>
                            <th class="px-5 py-4 font-medium">Customer</th>
                            <th class="px-5 py-4 font-medium">Phone</th>
                            <th class="px-5 py-4 font-medium min-w-[220px]">Products</th>
                            <th class="px-5 py-4 font-medium">Total</th>
                            <th class="px-5 py-4 font-medium">Status</th>
                            <th class="px-5 py-4 font-medium text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($orders as $order)
                            @php
                                $payment = $payments->get($order->id);

                                $isFullyPaid = $payment
                                    && $payment->paid_at !== null
                                    && (float) $payment->amount === (float) $order->total_amount;

                                $statusStyles = [
                                    'pending' => 'bg-amber-50 text-amber-700',
                                    'confirmed' => 'bg-blue-50 text-blue-700',
                                    'processing' => 'bg-purple-50 text-purple-700',
                                    'ready' => 'bg-indigo-50 text-indigo-700',
                                    'out for delivery' => 'bg-orange-50 text-orange-700',
                                    'completed' => 'bg-green-50 text-green-700',
                                    'cancelled' => 'bg-red-50 text-red-700',
                                ];

                                $statusClass = $statusStyles[$order->status] ?? 'bg-gray-100 text-gray-700';
                            @endphp

                            <tr class="hover:bg-gray-50/70">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-semibold text-gray-900">{{ $order->reference }}</p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, H:i') }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-gray-900">{{ $order->customer_name }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $order->customer_email }}</p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap text-gray-600">
                                    {{ $order->customer_phone }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 max-w-xs">
                                    <p class="line-clamp-2">
                                        {{ $order->products_order ?? 'No products found' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap font-semibold text-gray-900">
                                    {{ number_format($order->total_amount, 2) }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $statusClass }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <button
                                        type="button"
                                        onclick="document.getElementById('order-modal-{{ $order->id }}').classList.remove('hidden')"
                                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-pink-200 text-pink-600 hover:bg-pink-50 transition"
                                    >
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                        Details
                                    </button>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-14 h-14 rounded-full bg-pink-50 flex items-center justify-center mb-3">
                                            <i data-lucide="shopping-bag" class="w-6 h-6 text-pink-500"></i>
                                        </div>
                                        <p class="font-medium text-gray-900">No orders yet</p>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Customer orders will appear here.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>

        {{-- Order detail modals --}}
        @foreach($orders as $order)
            @php
                $payment = $payments->get($order->id);

                $isFullyPaid = $payment
                    && $payment->paid_at !== null
                    && (float) $payment->amount === (float) $order->total_amount;
            @endphp

            <div
                id="order-modal-{{ $order->id }}"
                class="hidden fixed inset-0 z-50 overflow-y-auto"
                onclick="if(event.target === this) this.classList.add('hidden')"
            >
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>

                <div class="relative min-h-screen flex items-center justify-center p-4">
                    <div class="relative bg-white w-full max-w-3xl rounded-2xl shadow-xl overflow-hidden">

                        {{-- Modal heading --}}
                        <div class="flex items-center justify-between p-5 sm:p-6 border-b border-gray-100">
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
                                onclick="document.getElementById('order-modal-{{ $order->id }}').classList.add('hidden')"
                                class="p-2 rounded-lg hover:bg-gray-100 text-gray-500"
                            >
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>
                        </div>

                        <div class="p-5 sm:p-6 space-y-6 max-h-[70vh] overflow-y-auto">

                            {{-- Customer information --}}
                            <section>
                                <h3 class="font-semibold text-gray-900 mb-3">Customer information</h3>

                                <div class="grid sm:grid-cols-2 gap-4 bg-gray-50 rounded-xl p-4">
                                    <div>
                                        <p class="text-xs text-gray-500">Full name</p>
                                        <p class="font-medium text-gray-900 mt-1">{{ $order->customer_name }}</p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-500">Phone number</p>
                                        <p class="font-medium text-gray-900 mt-1">{{ $order->customer_phone }}</p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-500">Email address</p>
                                        <p class="font-medium text-gray-900 mt-1 break-all">{{ $order->customer_email }}</p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-500">Order date</p>
                                        <p class="font-medium text-gray-900 mt-1">
                                            {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, H:i') }}
                                        </p>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <p class="text-xs text-gray-500">Delivery address</p>
                                        <p class="font-medium text-gray-900 mt-1">{{ $order->customer_address }}</p>
                                    </div>
                                </div>
                            </section>

                            {{-- Ordered products --}}
                            <section>
                                <h3 class="font-semibold text-gray-900 mb-3">Products ordered</h3>

                                <div class="border border-gray-100 rounded-xl overflow-hidden">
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
                                                        <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                                        <p class="text-xs text-gray-400">{{ $item->product_reference }}</p>
                                                    </td>
                                                    <td class="px-4 py-3 text-center text-gray-600">
                                                        {{ $item->quantity }}
                                                    </td>
                                                    <td class="px-4 py-3 text-right text-gray-600 whitespace-nowrap">
                                                        {{ number_format($item->unit_price, 2) }}
                                                    </td>
                                                    <td class="px-4 py-3 text-right font-medium text-gray-900 whitespace-nowrap">
                                                        {{ number_format($item->subtotal, 2) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </section>

                            {{-- Delivery and payment --}}
                            <section class="grid sm:grid-cols-2 gap-4">
                                <div class="border border-gray-100 rounded-xl p-4">
                                    <h3 class="font-semibold text-gray-900 mb-3">Delivery information</h3>

                                    <p class="text-xs text-gray-500">Delivery method</p>
                                    <p class="font-medium text-gray-900 mt-1">{{ $order->delivery_method }}</p>

                                    <p class="text-xs text-gray-500 mt-3">Delivery fee</p>
                                    <p class="font-medium text-gray-900 mt-1">
                                        {{ number_format($order->delivery_fee, 2) }}
                                    </p>
                                </div>

                                <div class="border border-gray-100 rounded-xl p-4">
                                    <h3 class="font-semibold text-gray-900 mb-3">Payment information</h3>

                                    @if($payment)
                                        <p class="text-xs text-gray-500">Payment method</p>
                                        <p class="font-medium text-gray-900 mt-1">{{ $payment->payment_method }}</p>

                                        <p class="text-xs text-gray-500 mt-3">Payment reference</p>
                                        <p class="font-medium text-gray-900 mt-1 break-all">{{ $payment->reference }}</p>

                                        <p class="text-xs text-gray-500 mt-3">Payment date</p>
                                        <p class="font-medium text-gray-900 mt-1">
                                            {{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y, H:i') : 'Not paid yet' }}
                                        </p>

                                        <p class="text-xs text-gray-500 mt-3">Amount recorded</p>
                                        <p class="font-semibold text-gray-900 mt-1">
                                            {{ number_format($payment->amount, 2) }}
                                        </p>
                                    @else
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700">
                                            No payment recorded
                                        </span>
                                        <p class="text-sm text-gray-500 mt-2">
                                            The manager must record the customer's full payment before confirming this order.
                                        </p>
                                    @endif
                                </div>
                            </section>

                            {{-- Order total --}}
                            <section class="bg-pink-50/70 rounded-xl p-4 space-y-2">
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Subtotal</span>
                                    <span>{{ number_format($order->subtotal, 2) }}</span>
                                </div>

                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>Delivery fee</span>
                                    <span>{{ number_format($order->delivery_fee, 2) }}</span>
                                </div>

                                <div class="border-t border-pink-100 pt-3 flex justify-between items-center">
                                    <span class="font-semibold text-gray-900">Total amount</span>
                                    <span class="text-xl font-bold text-pink-600">
                                        {{ number_format($order->total_amount, 2) }}
                                    </span>
                                </div>
                            </section>

                            {{-- Customer notes --}}
                            @if($order->notes)
                                <section>
                                    <h3 class="font-semibold text-gray-900 mb-2">Customer notes</h3>
                                    <p class="text-sm text-gray-600 bg-gray-50 rounded-xl p-4">
                                        {{ $order->notes }}
                                    </p>
                                </section>
                            @endif

                        </div>

                        {{-- Actions --}}
                        <div class="p-5 sm:p-6 border-t border-gray-100 bg-white space-y-4">

                            @if($order->status === 'pending')
                                @if($isFullyPaid)
                                    <form
                                        action="{{ route('manager.orders.confirm', $order->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to confirm this order?')"
                                    >
                                        @csrf
                                        <button
                                            type="submit"
                                            class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-5 py-3 rounded-xl bg-pink-600 text-white font-medium hover:bg-pink-700 transition"
                                        >
                                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                                            Confirm order
                                        </button>
                                    </form>
                                @else
                                    <div class="bg-amber-50 text-amber-800 rounded-xl p-3 text-sm">
                                        <i data-lucide="alert-circle" class="w-4 h-4 inline mr-1"></i>
                                        This order cannot be confirmed until the full payment has been recorded.
                                    </div>
                                @endif

                            @elseif(!in_array($order->status, ['completed', 'cancelled']))
                                <form
                                    action="{{ route('manager.orders.status', $order->id) }}"
                                    method="POST"
                                    class="flex flex-col sm:flex-row sm:items-end gap-3"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Update order status
                                        </label>

                                        <select
                                            name="status"
                                            required
                                            class="w-full rounded-xl border-gray-200 focus:border-pink-500 focus:ring-pink-500 text-sm"
                                        >
                                            @foreach(['confirmed', 'processing', 'ready', 'out for delivery', 'completed', 'cancelled'] as $status)
                                                <option value="{{ $status }}" @selected($order->status === $status)>
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <button
                                        type="submit"
                                        class="px-5 py-3 rounded-xl bg-gray-900 text-white font-medium hover:bg-gray-800 transition"
                                    >
                                        Update status
                                    </button>
                                </form>
                            @else
                                <p class="text-sm text-gray-500">
                                    This order is {{ $order->status }}. No further status updates are available.
                                </p>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</x-manager-layout>

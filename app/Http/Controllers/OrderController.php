<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index()
    {
        // Check whether the customer selected Buy Now
        $buyNow = session()->get('buy_now');

        if ($buyNow) {
            $product = Product::findOrFail($buyNow['product_id']);

            if (!$product->is_active) {
                session()->forget('buy_now');

                return redirect()->route('customer.products')
                    ->with('error', 'This product is currently unavailable.');
            }

            // Use the same item structure as cart checkout
            $items = collect([
                (object) [
                    'product' => $product,
                    'quantity' => $buyNow['quantity'],
                ]
            ]);

            $cart = null;
        } else {
            $cart = Cart::where('session_id', session()->getId())
                ->where('status', 'active')
                ->with('items.product')
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                return redirect()->route('cart.index')
                    ->with('error', 'Your cart is empty.');
            }

            $items = $cart->items;
        }

        $subtotal = $items->sum(
            fn ($item) => $item->quantity * $item->product->sell_price
        );

        return view('customer.checkout.index', compact(
            'cart',
            'items',
            'subtotal'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validateCustomerData($request);

        // If the customer selected Buy Now
        $buyNow = session()->get('buy_now');

        if ($buyNow) {
            $product = Product::findOrFail($buyNow['product_id']);

            $order = $this->checkoutService->createBuyNow(
                $product,
                $buyNow['quantity'],
                $data
            );

            session()->forget('buy_now');
        } else {
            // Otherwise, checkout using the cart
            $order = $this->checkoutService->createFromCart(
                session()->getId(),
                $data
            );
        }

        $this->authorizeOrderAccess($order->id);

        return redirect()->route('orders.show', $order)
            ->with(
                'success',
                'Your order has been submitted successfully. The manager will contact you shortly.'
            );
    }

    public function buyNow(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if (!$product->is_active) {
            return redirect()->route('customer.products')
                ->with('error', 'This product is currently unavailable.');
        }

        // Store the selected product temporarily
        session()->put('buy_now', [
            'product_id' => $product->id,
            'quantity' => $data['quantity'],
        ]);

        return redirect()->route('checkout.index');
    }
    /**
     * Ensure the current user is a manager or admin.
     */
    private function authorizeManager(): void
    {
        abort_unless(
            auth()->check() &&
            in_array(auth()->user()->role, ['admin', 'manager']),
            403
        );
    }

    /**
     * Display an order to a customer.
     */
    public function show(Order $order)
    {
        $authorizedOrders = session()->get('authorized_orders', []);

        $authorizedOrders = array_map(
            'strval',
            $authorizedOrders
        );

        abort_unless(
            in_array((string) $order->id, $authorizedOrders, true),
            403
        );

        $order->load('items.product');

        return view('customer.orders.show', compact('order'));
    }

    /**
     * Display order details to a manager.
     */
    public function orders(Order $order)
    {
        $this->authorizeManager();

        $orderItems = DB::table('order_items')
            ->where('order_id', $order->id)
            ->get();

        $payment = DB::table('payments')
            ->where('order_id', $order->id)
            ->first();

        $receipt = DB::table('sale_receipts')
            ->where('order_id', $order->id)
            ->first();

        $statusHistories = DB::table('order_status_histories')
            ->where('order_id', $order->id)
            ->orderBy('created_at')
            ->get();

        return view('manager.order-details', compact(
            'order',
            'orderItems',
            'payment',
            'receipt',
            'statusHistories'
        ));
    }

    /**
     * Update delivery fee after agreement with customer.
     */
    public function updateDeliveryFee(Request $request, Order $order)
    {
        $this->authorizeManager();

        $data = $request->validate([
            'delivery_fee' => 'required|numeric|min:0|decimal:0,2',
        ]);

        $this->orderService->updateDeliveryFee(
            $order,
            $data['delivery_fee']
        );

        return back()->with(
            'success',
            'Delivery fee updated successfully.'
        );
    }

    /**
     * Record the one full payment.
     */
    public function recordPayment(Request $request, Order $order)
    {
        $this->authorizeManager();

        $data = $request->validate([
            'amount' => 'required|numeric|gt:0|decimal:0,2',
            'payment_method' => 'required|string|max:100',
            'paid_at' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $this->orderService->recordPayment(
            $order,
            $data,
            auth()->user()->user_id
        );

        return back()->with(
            'success',
            'Full payment recorded successfully.'
        );
    }

    /**
     * Confirm an order after payment.
     */
    public function confirm(Order $order)
    {
        $this->authorizeManager();

        $this->orderService->confirmOrder(
            $order,
            auth()->user()->user_id
        );

        return back()->with(
            'success',
            'Order confirmed successfully. Sale receipt generated.'
        );
    }

    /**
     * Update order fulfillment status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $this->authorizeManager();

        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'processing',
                    'ready',
                    'out for delivery',
                    'completed',
                ]),
            ],
        ]);

        $this->orderService->updateStatus(
            $order,
            $data['status'],
            auth()->user()->user_id
        );

        return back()->with(
            'success',
            'Order status updated successfully.'
        );
    }

    /**
     * Display orders submitted by the current customer session.
     */
    public function customerOrders()
    {
        $authorizedOrders = session()->get('authorized_orders', []);

        $orders = Order::whereIn('id', $authorizedOrders)
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }


}

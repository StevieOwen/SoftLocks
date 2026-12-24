<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use App\Models\Order; 

class CheckoutController extends Controller
{
    public function __construct(
        protected CheckoutService $checkoutService
    ) {}

    /**
     * Display checkout page.
     * Supports both cart checkout and Buy Now.
     */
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

        return redirect()->route('orders.index');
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
     * Validate customer information.
     */
    private function validateCustomerData(Request $request): array
    {
        return $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:30',
            'customer_address' => 'required|string',
            'delivery_method' => 'required|string|max:100',
            'notes' => 'nullable|string',
        ]);
    }

    /**
     * Authorize customer to view their submitted order.
     */
    private function authorizeOrderAccess(int $orderId): void
    {
        $authorizedOrders = session()->get('authorized_orders', []);

        $authorizedOrders[] = $orderId;

        session()->put(
            'authorized_orders',
            array_values(array_unique($authorizedOrders))
        );
    }
}

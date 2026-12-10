<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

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

            $items = collect([
                (object) [
                    'product' => $product,
                    'quantity' => $buyNow['quantity'],
                ],
            ]);

            $cart = null;
        } else {
            // Normal cart checkout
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

        $subtotal = $items->sum(function ($item) {
            return $item->quantity * $item->product->sell_price;
        });

        return view('customer.checkout.index', compact(
            'cart',
            'items',
            'subtotal'
        ));
    }

    /**
     * Process checkout submission.
     */
    public function store(Request $request)
    {
        $data = $this->validateCustomerData($request);

        // Check whether checkout originated from Buy Now
        $buyNow = session()->get('buy_now');

        if ($buyNow) {
            $product = Product::findOrFail($buyNow['product_id']);

            $order = $this->checkoutService->createBuyNow(
                $product,
                $buyNow['quantity'],
                $data
            );

            // Clear temporary Buy Now data
            session()->forget('buy_now');
        } else {
            // Create order from cart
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

    /**
     * Handle Buy Now button.
     * Store the selected product temporarily and redirect to checkout.
     */
    public function buyNow(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if (!$product->is_active) {
            return redirect()->route('customer.products')
                ->with('error', 'This product is currently unavailable.');
        }

        // Store selected product in session
        session()->put('buy_now', [
            'product_id' => $product->id,
            'quantity' => (int) $data['quantity'],
        ]);

        return redirect()->route('checkout.index');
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

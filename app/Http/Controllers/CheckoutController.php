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

    public function index()
    {
        $cart = Cart::where('session_id', session()->getId())
            ->where('status', 'active')
            ->with('items.product')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $items = $cart->items;

        $subtotal = $items->sum(function ($item) {
            return $item->quantity * $item->product->sell_price;
        });

        return view('customer.checkout.index', compact(
            'cart',
            'items',
            'subtotal'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validateCustomerData($request);

        $order = $this->checkoutService->createFromCart(
            session()->getId(),
            $data
        );

        $this->authorizeOrderAccess($order->id);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Your order has been submitted successfully. The manager will contact you shortly.');
    }

    public function buyNow(Request $request, Product $product)
    {
        $data = $this->validateCustomerData($request);

        $data['quantity'] = $request->validate([
            'quantity' => 'required|integer|min:1',
        ])['quantity'];

        $order = $this->checkoutService->createBuyNow(
            $product,
            $data['quantity'],
            $data
        );

        $this->authorizeOrderAccess($order->id);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Your order has been submitted successfully. The manager will contact you shortly.');
    }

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

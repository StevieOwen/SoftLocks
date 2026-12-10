<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Cart_item;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
     protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Display the current customer's cart.
     */
    public function carts()
    {  
        $cart = Cart::where('session_id', session()->getId())
            ->where('status', 'active')
            ->with('items.product')
            ->first();

        $items = $cart ? $cart->items : collect();

        $totals = $cart
            ? $this->cartService->getCartTotals($cart)
            : [
                'items_count' => 0,
                'quantity_count' => 0,
                'subtotal' => 0,
            ];

        return view('customer.cart.index', compact(
            'cart',
            'items',
            'totals'
        ));
    }

    /**
     * Add a product to the cart.
     */
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => 'sometimes|required|integer|min:1',
        ]);

        $cart = $this->cartService->getActiveCart(
            session()->getId()
        );

        $this->cartService->addItem(
            $cart,
            $product,
            $data['quantity'] ?? 1
        );

        return redirect()->route('cart.index')
            ->with('success', 'Product added to your cart successfully.');
    }

    /**
     * Update the quantity of a cart item.
     */
    /**
 * Update the quantity of a cart item.
 */
    public function update(Request $request, Cart_item $cart_item)
    {
        // Validate the requested quantity
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Retrieve the customer's active cart using the current session
        $cart = Cart::where('session_id', session()->getId())
            ->where('status', 'active')
            ->firstOrFail();

        // Ensure the cart item belongs to the customer's active cart
        abort_unless(
            (string) $cart_item->cart_id === (string) $cart->id,
            404
        );

        // Update the cart item quantity through the service
        $this->cartService->updateItem(
            $cart,
            $cart_item,
            $data['quantity']
        );

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cart updated successfully.');
    }

    /**
     * Remove a product from the cart.
     */
   public function destroy(Cart_item $cart_item)
    {
        // Retrieve the customer's active cart using the current session
        $cart = Cart::where('session_id', session()->getId())
            ->where('status', 'active')
            ->firstOrFail();

        // Ensure the cart item belongs to the customer's active cart
        abort_unless(
            (string) $cart_item->cart_id === (string) $cart->id,
            404
        );

        // Remove the cart item through the service
        $this->cartService->removeItem(
            $cart,
            $cart_item
        );

        return redirect()
            ->route('cart.index')
            ->with('success', 'Product removed from your cart.');
    }
}

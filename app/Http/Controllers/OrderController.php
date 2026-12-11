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
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'payment_method' => ['required', 'string', 'max:100'],
            'paid_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $this->orderService->recordPayment(
            $order,
            $data,
            auth()->user()->user_id
        );

        return redirect()
            ->route('manager.orders')
            ->with('success', 'Payment recorded successfully.');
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

        return redirect()
            ->route('manager.orders')
            ->with('success', 'Order confirmed successfully. Sale receipt generated.');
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

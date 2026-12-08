<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Product_category;
use App\Services\ProductService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ManagerController extends Controller
{
    
    public function dashboard()
    {
        // Total sales from recorded payments on non-cancelled orders
        $totalSales = DB::table('payments')
            ->join('orders', 'orders.id', '=', 'payments.order_id')
            ->whereNotNull('payments.paid_at')
            ->where('orders.status', '!=', 'cancelled')
            ->sum('payments.amount');

        // Cost of goods sold for paid, non-cancelled orders
        $costOfGoodsSold = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('payments', 'payments.order_id', '=', 'orders.id')
            ->whereNotNull('payments.paid_at')
            ->where('orders.status', '!=', 'cancelled')
            ->sum(DB::raw('order_items.unit_cost * order_items.quantity'));

        // Total operating expenses
        $totalExpenses = DB::table('expenses')->sum('amount');

        // Net profit
        $netProfit = $totalSales - $costOfGoodsSold - $totalExpenses;

        // ROI
        $totalInvestment = $costOfGoodsSold + $totalExpenses;

        $roi = $totalInvestment > 0
            ? ($netProfit / $totalInvestment) * 100
            : 0;

        // Product statistics
        $totalProducts = DB::table('products')->count();

        $activeProducts = DB::table('products')
            ->where('is_active', true)
            ->count();

        // Calculate current stock from inventory movements
        $stockLevels = DB::table('inventory_movements')
            ->select(
                'product_id',
                DB::raw('SUM(quantity) as stock_quantity')
            )
            ->groupBy('product_id');

        // Inventory value using current product unit cost
        $inventoryValue = DB::table('products')
            ->leftJoinSub($stockLevels, 'stock_levels', function ($join) {
                $join->on('products.id', '=', 'stock_levels.product_id');
            })
            ->selectRaw('
                COALESCE(
                    SUM(
                        GREATEST(COALESCE(stock_levels.stock_quantity, 0), 0)
                        * products.unit_cost
                    ),
                    0
                ) as inventory_value
            ')
            ->value('inventory_value') ?? 0;

        // Products whose stock is at or below their reorder point
        $lowStockProducts = DB::table('products')
            ->leftJoinSub($stockLevels, 'stock_levels', function ($join) {
                $join->on('products.id', '=', 'stock_levels.product_id');
            })
            ->where('products.is_active', true)
            ->whereRaw('COALESCE(stock_levels.stock_quantity, 0) <= products.reorder_point')
            ->count();

        // Order statistics
        $pendingOrders = DB::table('orders')
            ->where('status', 'pending')
            ->count();

        $totalOrders = DB::table('orders')
            ->where('status', '!=', 'cancelled')
            ->count();

        $stats = [
            'total_sales' => $totalSales,
            'net_profit' => $netProfit,
            'roi' => $roi,
            'total_products' => $totalProducts,
            'active_products' => $activeProducts,
            'inventory_value' => $inventoryValue,
            'pending_orders' => $pendingOrders,
            'total_orders' => $totalOrders,
            'low_stock_products' => $lowStockProducts,
            'total_expenses' => $totalExpenses,
        ];

        return view('manager.dashboard', compact('stats'));
    }

    public function orders()
    {
        // Get the orders and a short summary of their products.
        $itemsSummary = DB::table('order_items')
            ->select(
                'order_id',
                DB::raw("
                    STRING_AGG(
                        CONCAT(product_name, ' (x', quantity, ')'),
                        ', '
                        ORDER BY id
                    ) as products_order
                ")
            )
            ->groupBy('order_id');

        $orders = DB::table('orders')
            ->leftJoinSub($itemsSummary, 'items_summary', function ($join) {
                $join->on('orders.id', '=', 'items_summary.order_id');
            })
            ->select(
                'orders.*',
                'items_summary.products_order'
            )
            ->orderByDesc('orders.created_at')
            ->paginate(15);

        $orderIds = $orders->pluck('id');

        // Load the individual products for the details modal.
        $orderItems = DB::table('order_items')
            ->whereIn('order_id', $orderIds)
            ->orderBy('id')
            ->get()
            ->groupBy('order_id');

        // Load payments for the orders on this page.
        $payments = DB::table('payments')
            ->whereIn('order_id', $orderIds)
            ->get()
            ->keyBy('order_id');

        $statusCounts = DB::table('orders')
    ->select('status', DB::raw('COUNT(*) as total'))
    ->groupBy('status')
    ->pluck('total', 'status');

    return view('manager.orders', compact(
        'orders',
        'orderItems',
        'payments',
        'statusCounts'
    ));
    }

    public function sales_receipt(){

    }

    public function stock_receipts(){

    }

    public function notifications(){

    }

    
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Product_category;


class CustomerController extends Controller
{
    public function products(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category');

        // Retrieve active categories
        $categories = Product_category::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Retrieve active products
        $products = Product::with('category')
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', 'yes');
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'ILIKE', "%{$search}%")
                      ->orWhere('reference', 'ILIKE', "%{$search}%")
                      ->orWhere('description', 'ILIKE', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('product_category_id', $categoryId);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('customer.products', compact(
            'products',
            'categories',
            'search',
            'categoryId'
        ));
    }


}

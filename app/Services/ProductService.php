<?php

namespace App\Services;
use App\Models\Product;
use App\Models\Product_category;

class ProductService
{
    public function createProductCategory(array $data)
    {
        $allowedFields = ['name', 'description', 'is_active'];

        $data = array_intersect_key($data, array_flip($allowedFields));

        return Product_category::create($data);
    }

    public function updateProductCategory(Product_category $category, array $data)
    {
        $allowedFields = ['name', 'description', 'is_active'];

        $data = array_intersect_key($data, array_flip($allowedFields));

        $category->update($data);

        return $category->fresh();
    }

    public function deleteProductCategory(Product_category $category)
    {
        // Prevent deleting a category that still contains products.
        $hasProducts = Product::where(
            'product_category_id',
            $category->id
        )->exists();

        if ($hasProducts) {
            return false;
        }

        return $category->delete();
    }

    public function createProduct(array $data)
    {
        return Product::create($data);
    }

    public function updateProduct(Product $product, array $data)
    {
        //Fields allowed for modification
        $allowedFields = ['title','reference','description','sell_price','image','characteristics','reorder_point','product_category_id','is_active'];

        // Filter the incoming array to only include allowed keys, then update & save
        $product->update(array_intersect_key($data, array_flip($allowedFields)));

        return $product;
    }

    public function deleteProduct(Product $product)
    {
        return $product->delete();
    }
}
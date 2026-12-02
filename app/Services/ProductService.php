<?php

namespace App\Services;
use App\Models\Product;
use App\Models\Product_category;

class ProductService
{
    public function createProductCategory(array $data)
    {
        return Product_category::create($data);
    }

    public function updateProductCategory(Product_category $category, array $data)
    {
        //Fields allowed for modification
        $allowedFields = ['name','description','is_active'];

        // Filter the incoming array to only include allowed keys, then update & save
        $category->update(array_intersect_key($data, array_flip($allowedFields)));

        return $category;
    }
    public function deleteProductCategory(Product_category $category)
    {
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
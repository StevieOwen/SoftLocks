<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Product_category;
use App\Services\ProductService;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


class ProductController extends Controller
{
    public function products()
    {
        $products=Product::with('category')->get();
        $categories=Product_category::get();
        return view('manager.products', compact('products', 'categories'));
    }

    
    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'reference' => 'required|string|max:255|unique:products,reference',
            'description' => 'nullable|string',
            'sell_price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'characteristics' => 'nullable|json',
            'reorder_point' => 'required|integer|min:0',
            'product_category_id' => 'required|exists:product_categories,id',
            'is_active' => 'sometimes|boolean',
        ]);

        $imagePath = null;

        try {
            // Decode characteristics JSON
            $data['characteristics'] = !empty($data['characteristics'])
                ? json_decode($data['characteristics'], true, 512, JSON_THROW_ON_ERROR)
                : null;

            // Upload image to Cloudflare R2
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 's3');

                if (!$imagePath) {
                    throw new \RuntimeException('Product image upload failed.');
                }
            }

            unset($data['image']);

            $data['image_path'] = $imagePath;

            // Create product and audit log in one database transaction
            $product = DB::transaction(function () use ($data) {

                $product = app(ProductService::class)->createProduct($data);

                app(AuditLogService::class)->log(
                    'product_created',
                    "Created product: {$product->title} (Reference: {$product->reference})",
                    'Product',
                    (string) $product->id
                );

                return $product;
            });

            return redirect()
                ->route('manager.products')
                ->with('success', 'Product created successfully.');

        } catch (\Throwable $e) {

            // Clean up R2 image if database transaction fails
            if ($imagePath) {
                try {
                    Storage::disk('s3')->delete($imagePath);
                } catch (\Throwable $storageException) {
                    Log::error('Failed to delete uploaded product image', [
                        'image_path' => $imagePath,
                        'error' => $storageException->getMessage(),
                    ]);
                }
            }

            Log::error('Product creation failed', [
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to create product. Please try again.');
        }
    }

        
    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'reference' => 'sometimes|required|string|max:255|unique:products,reference,' . $product->id,
            'description' => 'nullable|string',
            'sell_price' => 'sometimes|required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'characteristics' => 'nullable|json',
            'reorder_point' => 'sometimes|required|integer|min:0',
            'product_category_id' => 'sometimes|required|exists:product_categories,id',
            'is_active' => 'sometimes|boolean',
        ]);

        $newImagePath = null;
        $oldImagePath = $product->image_path;

        try {
            // Decode characteristics JSON into a PHP associative array
            if (array_key_exists('characteristics', $data)) {
                $data['characteristics'] = !empty($data['characteristics'])
                    ? json_decode(
                        $data['characteristics'],
                        true,
                        512,
                        JSON_THROW_ON_ERROR
                    )
                    : null;
            }

            // Upload new image to Cloudflare R2 if provided
            if ($request->hasFile('image')) {
                $newImagePath = $request->file('image')
                    ->store('products', 's3');

                if (!$newImagePath) {
                    throw new \RuntimeException('Product image upload failed.');
                }

                unset($data['image']);

                // Save the new image path in PostgreSQL
                $data['image_path'] = $newImagePath;
            }

            // Update product and audit log in one transaction
            $updatedProduct = DB::transaction(function () use ($product, $data) {

                $updatedProduct = app(ProductService::class)
                    ->updateProduct($product, $data);

                app(AuditLogService::class)->log(
                    'product_updated',
                    "Updated product: {$updatedProduct->title} (Reference: {$updatedProduct->reference})",
                    'Product',
                    (string) $updatedProduct->id
                );

                return $updatedProduct;
            });

            // Delete old image only after successful database transaction
            if ($newImagePath && $oldImagePath) {
                try {
                    Storage::disk('s3')->delete($oldImagePath);
                } catch (\Throwable $storageException) {
                    Log::error('Failed to delete old product image', [
                        'image_path' => $oldImagePath,
                        'error' => $storageException->getMessage(),
                    ]);
                }
            }

            return redirect()
                ->route('manager.products')
                ->with('success', 'Product updated successfully.');

        } catch (\Throwable $e) {

            // Remove newly uploaded image if the database transaction fails
            if ($newImagePath) {
                try {
                    Storage::disk('s3')->delete($newImagePath);
                } catch (\Throwable $storageException) {
                    Log::error('Failed to delete newly uploaded product image', [
                        'image_path' => $newImagePath,
                        'error' => $storageException->getMessage(),
                    ]);
                }
            }

            Log::error('Product update failed', [
                'product_id' => $product->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update product. Please try again.');
        }
    }


   
    public function deleteProduct(Product $product)
    {
        $imagePath = $product->image_path;

        // Preserve product information for the audit log
        $productTitle = $product->title;
        $productReference = $product->reference;
        $productId = $product->id;

        try {

            // Delete product and record audit log in one transaction
            DB::transaction(function () use (
                $product,
                $productTitle,
                $productReference,
                $productId
            ) {

                // Record the deletion before deleting the product
                app(AuditLogService::class)->log(
                    'product_deleted',
                    "Deleted product: {$productTitle} (Reference: {$productReference})",
                    'Product',
                    (string) $productId
                );

                // Delete product from PostgreSQL
                app(ProductService::class)->deleteProduct($product);
            });

            // Delete product image from R2 after successful database transaction
            if ($imagePath) {
                try {
                    Storage::disk('s3')->delete($imagePath);

                } catch (\Throwable $storageException) {

                    Log::error('Failed to delete product image from R2', [
                        'product_id' => $productId,
                        'image_path' => $imagePath,
                        'error' => $storageException->getMessage(),
                    ]);
                }
            }

            return redirect()
                ->route('manager.products')
                ->with('success', 'Product deleted successfully.');

        } catch (\Throwable $e) {

            Log::error('Product deletion failed', [
                'product_id' => $productId,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Unable to delete product. Please try again.');
        }
    }

}

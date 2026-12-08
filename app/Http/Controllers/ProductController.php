<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Product_category;
use App\Services\ProductService;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;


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

            'characteristics' => 'nullable|array',
            'characteristics.*.name' => 'nullable|string|max:255',
            'characteristics.*.value' => 'nullable|string|max:1000',

            'reorder_point' => 'required|integer|min:0',
            'product_category_id' => 'required|exists:product_categories,id',
            'is_active' => 'sometimes|boolean',
        ]);

        $imagePath = null;

        try {

            /*
            |--------------------------------------------------------------------------
            | Prepare Product Characteristics
            |--------------------------------------------------------------------------
            */

            $characteristics = collect($data['characteristics'] ?? [])
                ->filter(function ($item) {
                    return filled(trim($item['name'] ?? ''))
                        && filled(trim($item['value'] ?? ''));
                })
                ->mapWithKeys(function ($item) {
                    return [
                        trim($item['name']) => trim($item['value'])
                    ];
                })
                ->all();

            $data['characteristics'] = !empty($characteristics)
                ? $characteristics
                : null;

            /*
            |--------------------------------------------------------------------------
            | Prepare Active Status
            |--------------------------------------------------------------------------
            */

            $data['is_active'] = $request->boolean('is_active');

            /*
            |--------------------------------------------------------------------------
            | Upload Product Image to Cloudflare R2
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('image')) {

                $image = $request->file('image');

                if (!$image->isValid()) {
                    throw new \RuntimeException(
                        'The uploaded image is invalid: ' . $image->getErrorMessage()
                    );
                }

                try {

                    $imagePath = Storage::disk('s3')->putFile(
                        'products',
                        $image
                    );

                    if (!$imagePath) {
                        throw new \RuntimeException(
                            'Cloudflare R2 did not return an image path. Check bucket permissions and storage configuration.'
                        );
                    }

                } catch (\Throwable $storageException) {

                    Log::error('Cloudflare R2 product image upload failed', [
                        'filename' => $image->getClientOriginalName(),
                        'mime_type' => $image->getMimeType(),
                        'size' => $image->getSize(),
                        'error' => $storageException->getMessage(),
                    ]);

                    throw new \RuntimeException(
                        'Product image upload failed: ' . $storageException->getMessage(),
                        0,
                        $storageException
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Prepare Data for Product Service
            |--------------------------------------------------------------------------
            */

            unset($data['image']);

            $data['image_path'] = $imagePath;

            /*
            |--------------------------------------------------------------------------
            | Create Product and Audit Log
            |--------------------------------------------------------------------------
            */

            $product = DB::transaction(function () use ($data) {

                $product = app(ProductService::class)
                    ->createProduct($data);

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

            /*
            |--------------------------------------------------------------------------
            | Clean Up Uploaded Image if Product Creation Fails
            |--------------------------------------------------------------------------
            */

            if ($imagePath) {

                try {

                    Storage::disk('s3')->delete($imagePath);

                } catch (\Throwable $storageException) {

                    Log::error('Failed to clean up product image from Cloudflare R2', [
                        'image_path' => $imagePath,
                        'error' => $storageException->getMessage(),
                    ]);
                }
            }

            Log::error('Product creation failed', [
                'product_reference' => $data['reference'] ?? null,
                'error' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to create product. Please check the uploaded image and try again.');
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

            // Characteristics are submitted as an array.
            'characteristics' => 'sometimes|nullable|array',
            'characteristics.*.name' => 'nullable|string|max:255',
            'characteristics.*.value' => 'nullable|string|max:1000',

            'reorder_point' => 'sometimes|required|integer|min:0',
            'product_category_id' => 'sometimes|required|exists:product_categories,id',
            'is_active' => 'sometimes|boolean',
        ]);

        $newImagePath = null;
        $oldImagePath = $product->image_path;

        try {

            // Only update characteristics if the field was submitted.
            if (array_key_exists('characteristics', $data)) {

                $characteristics = collect($data['characteristics'] ?? [])
                    ->filter(function ($item) {
                        return filled(trim($item['name'] ?? ''))
                            && filled(trim($item['value'] ?? ''));
                    })
                    ->mapWithKeys(function ($item) {
                        return [
                            trim($item['name']) => trim($item['value'])
                        ];
                    })
                    ->all();

                $data['characteristics'] = !empty($characteristics)
                    ? $characteristics
                    : null;
            }

            // Convert is_active to boolean only if submitted.
            if (array_key_exists('is_active', $data)) {
                $data['is_active'] = $request->boolean('is_active');
            }

            // Upload new image to Cloudflare R2 if provided.
            if ($request->hasFile('image')) {

                $newImagePath = $request->file('image')
                    ->store('products', 's3');

                if (!$newImagePath) {
                    throw new \RuntimeException('Product image upload failed.');
                }

                $data['image_path'] = $newImagePath;
            }

            // Never pass the uploaded file object to ProductService.
            unset($data['image']);

            // Update product and audit log in one database transaction.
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

            // Delete old image only after successful database transaction.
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

            // Remove newly uploaded image if database operation fails.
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



    public function storeProductCategory(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:product_categories,name',
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'in:yes,no'],
        ]);

        $data['is_active'] = $data['is_active'] ?? 'yes';

        try {
            DB::transaction(function () use ($data) {

                $category = app(ProductService::class)
                    ->createProductCategory($data);

                app(AuditLogService::class)->log(
                    'product_category_created',
                    "Created product category: {$category->name}",
                    'Product Category',
                    (string) $category->id
                );
            });

            return redirect()
                ->route('manager.products')
                ->with('success', 'Product category created successfully.');

        } catch (\Throwable $e) {

            Log::error('Product category creation failed.', [
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to create the product category. Please try again.');
        }
    }

    public function updateProductCategory(Request $request,Product_category $category) 
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('product_categories', 'name')->ignore($category->id),
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'in:yes,no'],
        ]);

        try {
            DB::transaction(function () use ($category, $data) {

                $updatedCategory =  app(ProductService::class)
                    ->updateProductCategory($category, $data);

                app(AuditLogService::class)->log(
                    'product_category_updated',
                    "Updated product category: {$updatedCategory->name}",
                    'Product Category',
                    (string) $updatedCategory->id
                );
            });

            return redirect()
                ->route('manager.products')
                ->with('success', 'Product category updated successfully.');

        } catch (\Throwable $e) {

            Log::error('Product category update failed.', [
                'category_id' => $category->id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update the product category. Please try again.');
        }
    }

    public function deleteProductCategory(Product_category $category)
    {
        $categoryId = $category->id;
        $categoryName = $category->name;

        try {
            $deleted = DB::transaction(function () use ($category) {

                $deleted =  app(ProductService::class)
                    ->deleteProductCategory($category);

                if (!$deleted) {
                    return false;
                }

                app(AuditLogService::class)->log(
                    'product_category_deleted',
                    "Deleted product category: {$category->name}",
                    'Product Category',
                    (string) $category->id
                );

                return true;
            });

            if (!$deleted) {
                return redirect()
                    ->route('manager.products')
                    ->with('error', 'This category cannot be deleted because it contains products.');
            }

            return redirect()
                ->route('manager.products')
                ->with('success', 'Product category deleted successfully.');

        } catch (\Throwable $e) {

            Log::error('Product category deletion failed.', [
                'category_id' => $categoryId,
                'category_name' => $categoryName,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('manager.products')
                ->with('error', 'Unable to delete the product category. Please try again.');
        }
    }

}

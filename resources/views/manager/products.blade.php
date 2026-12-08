<x-manager-layout title="Products">

    @php
        $failedForm = $errors->any() ? old('_form') : null;
    @endphp

    <div class="space-y-8">

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                <i data-lucide="check-circle" class="h-5 w-5"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <i data-lucide="alert-circle" class="h-5 w-5"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <div class="mb-2 flex items-center gap-2 font-semibold">
                    <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                    Please correct the following errors:
                </div>

                <ul class="list-disc space-y-1 pl-6">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- PAGE HEADER --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Products</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Manage your products, prices, categories and product information.
                </p>
            </div>

            <button
                type="button"
                onclick="openModal('addProductModal')"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-pink-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-pink-700"
            >
                <i data-lucide="plus" class="h-4 w-4"></i>
                Add Product
            </button>
        </div>


        {{-- ====================================================== --}}
        {{-- PRODUCT CATEGORIES --}}
        {{-- ====================================================== --}}

        <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

            <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Product Categories</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Organize your products into categories.
                    </p>
                </div>

                <button
                    type="button"
                    onclick="openModal('addCategoryModal')"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-pink-200 bg-pink-50 px-4 py-2.5 text-sm font-semibold text-pink-700 hover:bg-pink-100"
                >
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    Add Category
                </button>
            </div>

            @if($categories->isEmpty())
                <div class="rounded-xl border border-dashed border-gray-300 py-10 text-center">
                    <i data-lucide="folder-open" class="mx-auto h-9 w-9 text-gray-400"></i>
                    <p class="mt-3 text-sm font-medium text-gray-700">No categories created yet</p>
                    <p class="mt-1 text-xs text-gray-500">
                        Create a category to organize your products.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                    @foreach($categories as $category)
                        @php
                            $categoryProductCount = $products
                                ->where('product_category_id', $category->id)
                                ->count();

                            $categoryActive = $category->is_active === 'yes';
                        @endphp

                        <div class="rounded-xl border border-gray-200 p-4 transition hover:border-pink-200 hover:shadow-sm">

                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="truncate font-semibold text-gray-900">
                                        {{ $category->name }}
                                    </h3>

                                    <p class="mt-1 min-h-9 text-sm text-gray-500">
                                        {{ $category->description ?: 'No description provided.' }}
                                    </p>
                                </div>

                                <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold
                                    {{ $categoryActive ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $categoryActive ? 'Active' : 'Inactive' }}
                                </span>
                            </div>

                            <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3">
                                <span class="text-xs text-gray-500">
                                    {{ $categoryProductCount }}
                                    {{ Str::plural('product', $categoryProductCount) }}
                                </span>

                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        onclick="openModal('editCategoryModal{{ $category->id }}')"
                                        class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-600 hover:bg-blue-50"
                                    >
                                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                        Edit
                                    </button>

                                    <button
                                        type="button"
                                        onclick="openModal('deleteCategoryModal{{ $category->id }}')"
                                        {{ $categoryProductCount > 0 ? 'disabled' : '' }}
                                        title="{{ $categoryProductCount > 0 ? 'Remove assigned products before deleting this category.' : 'Delete category' }}"
                                        class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold
                                            {{ $categoryProductCount > 0 ? 'cursor-not-allowed text-gray-300' : 'text-red-600 hover:bg-red-50' }}"
                                    >
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>


                        {{-- EDIT CATEGORY MODAL --}}
                        <div
                            id="editCategoryModal{{ $category->id }}"
                            class="modal fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/50 p-4"
                        >
                            <div class="my-auto w-full max-w-lg rounded-2xl bg-white shadow-xl">

                                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                                    <div>
                                        <h3 class="font-bold text-gray-900">Edit Category</h3>
                                        <p class="mt-1 text-xs text-gray-500">Update category information.</p>
                                    </div>

                                    <button type="button" onclick="closeModal('editCategoryModal{{ $category->id }}')" class="text-gray-400 hover:text-gray-700">
                                        <i data-lucide="x" class="h-5 w-5"></i>
                                    </button>
                                </div>

                                <form
                                    action="{{ route('manager.product_categories.update', $category->id) }}"
                                    method="POST"
                                    class="space-y-5 p-6"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="_form" value="edit_category_{{ $category->id }}">

                                    @php
                                        $editingThisCategory = $failedForm === 'edit_category_'.$category->id;
                                    @endphp

                                    <div>
                                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                            Category Name <span class="text-red-500">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            name="name"
                                            value="{{ $editingThisCategory ? old('name') : $category->name }}"
                                            required
                                            maxlength="255"
                                            class="w-full rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                                        >
                                    </div>

                                    <div>
                                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                            Description
                                        </label>

                                        <textarea
                                            name="description"
                                            rows="3"
                                            class="w-full rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                                        >{{ $editingThisCategory ? old('description') : $category->description }}</textarea>
                                    </div>

                                    <div>
                                        <input type="hidden" name="is_active" value="no">

                                        <label class="flex items-center gap-3">
                                            <input
                                                type="checkbox"
                                                name="is_active"
                                                value="yes"
                                                {{ ($editingThisCategory ? old('is_active', $category->is_active) : $category->is_active) === 'yes' ? 'checked' : '' }}
                                                class="rounded border-gray-300 text-pink-600 focus:ring-pink-500"
                                            >

                                            <span class="text-sm text-gray-700">Active category</span>
                                        </label>
                                    </div>

                                    <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                                        <button
                                            type="button"
                                            onclick="closeModal('editCategoryModal{{ $category->id }}')"
                                            class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50"
                                        >
                                            Cancel
                                        </button>

                                        <button
                                            type="submit"
                                            class="rounded-xl bg-pink-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-pink-700"
                                        >
                                            Save Changes
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>


                        {{-- DELETE CATEGORY MODAL --}}
                        <div
                            id="deleteCategoryModal{{ $category->id }}"
                            class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
                        >
                            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">

                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">
                                    <i data-lucide="trash-2" class="h-6 w-6"></i>
                                </div>

                                <h3 class="mt-4 text-center text-lg font-bold text-gray-900">
                                    Delete Category
                                </h3>

                                <p class="mt-2 text-center text-sm text-gray-500">
                                    Are you sure you want to delete
                                    <strong>{{ $category->name }}</strong>?
                                    This action cannot be undone.
                                </p>

                                <form
                                    action="{{ route('manager.product_categories.delete', $category->id) }}"
                                    method="POST"
                                    class="mt-6 flex justify-center gap-3"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="button"
                                        onclick="closeModal('deleteCategoryModal{{ $category->id }}')"
                                        class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50"
                                    >
                                        Cancel
                                    </button>

                                    <button
                                        type="submit"
                                        class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700"
                                    >
                                        Delete Category
                                    </button>
                                </form>
                            </div>
                        </div>

                    @endforeach
                </div>
            @endif
        </section>


        {{-- ====================================================== --}}
        {{-- PRODUCTS --}}
        {{-- ====================================================== --}}

        <section>

            <div class="mb-5">
                <h2 class="text-lg font-bold text-gray-900">All Products</h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $products->count() }} products in your catalog.
                </p>
            </div>

            @if($products->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white py-16 text-center">
                    <i data-lucide="package" class="mx-auto h-12 w-12 text-gray-300"></i>
                    <h3 class="mt-4 font-semibold text-gray-800">No products available</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Add your first product to start building your catalog.
                    </p>

                    <button
                        type="button"
                        onclick="openModal('addProductModal')"
                        class="mt-5 rounded-xl bg-pink-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-pink-700"
                    >
                        Add Product
                    </button>
                </div>
            @else
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">

                    @foreach($products as $product)

                        @php
                            $editingThisProduct = $failedForm === 'edit_product_'.$product->id;

                            $editCharacteristics = $editingThisProduct
                                ? old('characteristics', [])
                                : ($product->characteristics ?? []);

                            $editCharacteristics = collect($editCharacteristics)
                                ->map(function ($value, $key) {
                                    if (is_array($value) && isset($value['name'])) {
                                        return [
                                            'name' => $value['name'],
                                            'value' => $value['value'] ?? '',
                                        ];
                                    }

                                    return [
                                        'name' => is_string($key) ? $key : '',
                                        'value' => is_scalar($value) ? $value : '',
                                    ];
                                })
                                ->values();

                            if ($editCharacteristics->isEmpty()) {
                                $editCharacteristics = collect([
                                    ['name' => '', 'value' => '']
                                ]);
                            }
                        @endphp

                        <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">

                            <div class="relative aspect-[4/3] bg-gray-100">

                                @if($product->image_path)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->url($product->image_path) }}"
                                        alt="{{ $product->title }}"
                                        class="w-full h-full object-cover"
                                    >
                                @else
                                    <div class="flex h-full items-center justify-center text-gray-300">
                                        <i data-lucide="image" class="h-14 w-14"></i>
                                    </div>
                                @endif

                                <span class="absolute right-3 top-3 rounded-full px-3 py-1 text-xs font-semibold
                                    {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>

                            <div class="p-4">

                                <h3 class="truncate font-semibold text-gray-900">
                                    {{ $product->title }}
                                </h3>

                                <p class="mt-1 text-xs text-gray-500">
                                    Ref: {{ $product->reference }}
                                </p>

                                <div class="mt-3 flex items-center justify-between gap-2">
                                    <p class="text-lg font-bold text-pink-600">
                                        {{ number_format($product->sell_price, 2) }}
                                    </p>

                                    <span class="max-w-[50%] truncate rounded-full bg-gray-100 px-2.5 py-1 text-xs text-gray-600">
                                        {{ $product->category->name ?? 'Uncategorized' }}
                                    </span>
                                </div>

                                <div class="mt-4 grid grid-cols-3 gap-2 border-t border-gray-100 pt-3">

                                    <button
                                        type="button"
                                        onclick="openModal('productDetailsModal{{ $product->id }}')"
                                        class="inline-flex items-center justify-center gap-1 rounded-lg bg-gray-50 px-2 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-100"
                                    >
                                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                        Details
                                    </button>

                                    <button
                                        type="button"
                                        onclick="openModal('editProductModal{{ $product->id }}')"
                                        class="inline-flex items-center justify-center gap-1 rounded-lg bg-blue-50 px-2 py-2 text-xs font-semibold text-blue-600 hover:bg-blue-100"
                                    >
                                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                        Edit
                                    </button>

                                    <button
                                        type="button"
                                        onclick="openModal('deleteProductModal{{ $product->id }}')"
                                        class="inline-flex items-center justify-center gap-1 rounded-lg bg-red-50 px-2 py-2 text-xs font-semibold text-red-600 hover:bg-red-100"
                                    >
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                        Delete
                                    </button>

                                </div>
                            </div>
                        </article>


                        {{-- PRODUCT DETAILS MODAL --}}
                        <div
                            id="productDetailsModal{{ $product->id }}"
                            class="modal fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/50 p-4"
                        >
                            <div class="my-auto w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-xl">

                                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                                    <div>
                                        <h3 class="font-bold text-gray-900">Product Details</h3>
                                        <p class="mt-1 text-xs text-gray-500">{{ $product->reference }}</p>
                                    </div>

                                    <button type="button" onclick="closeModal('productDetailsModal{{ $product->id }}')" class="text-gray-400 hover:text-gray-700">
                                        <i data-lucide="x" class="h-5 w-5"></i>
                                    </button>
                                </div>

                                <div class="grid gap-6 p-6 sm:grid-cols-2">

                                    <div>
                                        @if($product->image_path)
                                            <img
                                                src="{{ Storage::disk('s3')->url($product->image_path) }}"
                                                alt="{{ $product->title }}"
                                                class="aspect-square w-full rounded-xl bg-gray-100 object-cover"
                                            >
                                        @else
                                            <div class="flex aspect-square items-center justify-center rounded-xl bg-gray-100 text-gray-300">
                                                <i data-lucide="image" class="h-16 w-16"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="space-y-4">

                                        <div>
                                            <h4 class="text-xl font-bold text-gray-900">
                                                {{ $product->title }}
                                            </h4>
                                            <p class="mt-1 text-sm text-gray-500">
                                                {{ $product->reference }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-gray-500">Selling Price</p>
                                            <p class="text-xl font-bold text-pink-600">
                                                {{ number_format($product->sell_price, 2) }}
                                            </p>
                                        </div>

                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <p class="text-xs text-gray-500">Unit Cost</p>
                                                <p class="mt-1 text-sm font-semibold text-gray-800">
                                                    {{ number_format($product->unit_cost ?? 0, 2) }}
                                                </p>
                                            </div>

                                            <div>
                                                <p class="text-xs text-gray-500">Reorder Point</p>
                                                <p class="mt-1 text-sm font-semibold text-gray-800">
                                                    {{ $product->reorder_point }}
                                                </p>
                                            </div>
                                        </div>

                                        <div>
                                            <p class="text-xs text-gray-500">Category</p>
                                            <p class="mt-1 text-sm font-semibold text-gray-800">
                                                {{ $product->category->name ?? 'Uncategorized' }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-gray-500">Status</p>
                                            <span class="mt-1 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold
                                                {{ $product->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <p class="text-sm font-semibold text-gray-800">Description</p>
                                        <p class="mt-1 whitespace-pre-line text-sm text-gray-600">
                                            {{ $product->description ?: 'No description provided.' }}
                                        </p>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <p class="mb-3 text-sm font-semibold text-gray-800">
                                            Product Characteristics
                                        </p>

                                        @if(!empty($product->characteristics))
                                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                                @foreach($product->characteristics as $key => $value)
                                                    <div class="rounded-xl bg-gray-50 p-3">
                                                        <p class="text-xs text-gray-500">
                                                            {{ is_string($key) ? $key : 'Characteristic' }}
                                                        </p>

                                                        <p class="mt-1 text-sm font-medium text-gray-800">
                                                            {{ is_scalar($value) ? $value : json_encode($value) }}
                                                        </p>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-sm text-gray-400">
                                                No characteristics added.
                                            </p>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        </div>


                        {{-- EDIT PRODUCT MODAL --}}
                        <div
                            id="editProductModal{{ $product->id }}"
                            class="modal fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/50 p-4"
                        >
                            <div class="my-auto w-full max-w-2xl rounded-2xl bg-white shadow-xl">

                                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                                    <div>
                                        <h3 class="font-bold text-gray-900">Edit Product</h3>
                                        <p class="mt-1 text-xs text-gray-500">Update product information.</p>
                                    </div>

                                    <button type="button" onclick="closeModal('editProductModal{{ $product->id }}')" class="text-gray-400 hover:text-gray-700">
                                        <i data-lucide="x" class="h-5 w-5"></i>
                                    </button>
                                </div>

                                <form
                                    action="{{ route('manager.products.update', $product->id) }}"
                                    method="POST"
                                    enctype="multipart/form-data"
                                    class="space-y-5 p-6"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="_form" value="edit_product_{{ $product->id }}">

                                    <div class="grid gap-4 sm:grid-cols-2">

                                        <div>
                                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                                Product Title <span class="text-red-500">*</span>
                                            </label>

                                            <input
                                                type="text"
                                                name="title"
                                                value="{{ $editingThisProduct ? old('title') : $product->title }}"
                                                required
                                                class="w-full rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                                            >
                                        </div>

                                        <div>
                                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                                Reference <span class="text-red-500">*</span>
                                            </label>

                                            <input
                                                type="text"
                                                name="reference"
                                                value="{{ $editingThisProduct ? old('reference') : $product->reference }}"
                                                required
                                                class="w-full rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                                            >
                                        </div>

                                        <div>
                                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                                Selling Price <span class="text-red-500">*</span>
                                            </label>

                                            <input
                                                type="number"
                                                name="sell_price"
                                                min="0"
                                                step="0.01"
                                                value="{{ $editingThisProduct ? old('sell_price') : $product->sell_price }}"
                                                required
                                                class="w-full rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                                            >
                                        </div>

                                        <div>
                                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                                Reorder Point <span class="text-red-500">*</span>
                                            </label>

                                            <input
                                                type="number"
                                                name="reorder_point"
                                                min="0"
                                                value="{{ $editingThisProduct ? old('reorder_point') : $product->reorder_point }}"
                                                required
                                                class="w-full rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                                            >
                                        </div>

                                        <div class="sm:col-span-2">
                                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                                Category <span class="text-red-500">*</span>
                                            </label>

                                            <select
                                                name="product_category_id"
                                                required
                                                class="w-full rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                                            >
                                                <option value="">Select a category</option>

                                                @foreach($categories as $category)
                                                    <option
                                                        value="{{ $category->id }}"
                                                        {{ (string) ($editingThisProduct ? old('product_category_id') : $product->product_category_id) === (string) $category->id ? 'selected' : '' }}
                                                    >
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="sm:col-span-2">
                                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                                Description
                                            </label>

                                            <textarea
                                                name="description"
                                                rows="3"
                                                class="w-full rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                                            >{{ $editingThisProduct ? old('description') : $product->description }}</textarea>
                                        </div>


                                        {{-- CHARACTERISTICS --}}
                                        <div class="sm:col-span-2">

                                            <div class="mb-3 flex items-center justify-between gap-3">
                                                <div>
                                                    <label class="block text-sm font-semibold text-gray-700">
                                                        Product Characteristics
                                                    </label>
                                                    <p class="mt-1 text-xs text-gray-500">
                                                        Add optional details such as material, length, weight or colors.
                                                    </p>
                                                </div>

                                                <button
                                                    type="button"
                                                    onclick="addCharacteristic('edit-characteristics-{{ $product->id }}')"
                                                    class="shrink-0 text-sm font-semibold text-pink-600 hover:text-pink-700"
                                                >
                                                    + Add
                                                </button>
                                            </div>

                                            <div id="edit-characteristics-{{ $product->id }}" class="space-y-2">

                                                @foreach($editCharacteristics as $index => $characteristic)
                                                    <div class="characteristic-row grid grid-cols-12 gap-2">

                                                        <div class="col-span-5">
                                                            <input
                                                                type="text"
                                                                name="characteristics[{{ $index }}][name]"
                                                                value="{{ $characteristic['name'] }}"
                                                                placeholder="e.g. Material"
                                                                class="w-full rounded-lg border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                                                            >
                                                        </div>

                                                        <div class="col-span-6">
                                                            <input
                                                                type="text"
                                                                name="characteristics[{{ $index }}][value]"
                                                                value="{{ $characteristic['value'] }}"
                                                                placeholder="e.g. Synthetic Fiber"
                                                                class="w-full rounded-lg border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                                                            >
                                                        </div>

                                                        <div class="col-span-1 flex items-center justify-center">
                                                            <button
                                                                type="button"
                                                                onclick="removeCharacteristic(this)"
                                                                class="text-red-500 hover:text-red-700"
                                                                title="Remove characteristic"
                                                            >
                                                                &times;
                                                            </button>
                                                        </div>

                                                    </div>
                                                @endforeach

                                            </div>
                                        </div>


                                        <div class="sm:col-span-2">
                                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                                Replace Product Image
                                            </label>

                                            <input
                                                type="file"
                                                name="image"
                                                accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                                                class="w-full rounded-xl border border-gray-300 p-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-pink-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-pink-700"
                                            >

                                            <p class="mt-1 text-xs text-gray-500">
                                                Leave empty to keep the current image.
                                            </p>
                                        </div>

                                        <div class="sm:col-span-2">
                                            <input type="hidden" name="is_active" value="0">

                                            <label class="flex items-center gap-3">
                                                <input
                                                    type="checkbox"
                                                    name="is_active"
                                                    value="1"
                                                    {{ (string) ($editingThisProduct
                                                        ? old('is_active', $product->is_active ? '1' : '0')
                                                        : ($product->is_active ? '1' : '0')) === '1' ? 'checked' : '' }}
                                                    class="rounded border-gray-300 text-pink-600 focus:ring-pink-500"
                                                >

                                                <span class="text-sm text-gray-700">Active product</span>
                                            </label>
                                        </div>

                                    </div>

                                    <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                                        <button
                                            type="button"
                                            onclick="closeModal('editProductModal{{ $product->id }}')"
                                            class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50"
                                        >
                                            Cancel
                                        </button>

                                        <button
                                            type="submit"
                                            class="rounded-xl bg-pink-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-pink-700"
                                        >
                                            Save Changes
                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>


                        {{-- DELETE PRODUCT MODAL --}}
                        <div
                            id="deleteProductModal{{ $product->id }}"
                            class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
                        >
                            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">

                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">
                                    <i data-lucide="trash-2" class="h-6 w-6"></i>
                                </div>

                                <h3 class="mt-4 text-center text-lg font-bold text-gray-900">
                                    Delete Product
                                </h3>

                                <p class="mt-2 text-center text-sm text-gray-500">
                                    Are you sure you want to delete
                                    <strong>{{ $product->title }}</strong>?
                                    This action cannot be undone.
                                </p>

                                <form
                                    action="{{ route('manager.products.delete', $product->id) }}"
                                    method="POST"
                                    class="mt-6 flex justify-center gap-3"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="button"
                                        onclick="closeModal('deleteProductModal{{ $product->id }}')"
                                        class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50"
                                    >
                                        Cancel
                                    </button>

                                    <button
                                        type="submit"
                                        class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700"
                                    >
                                        Delete Product
                                    </button>
                                </form>
                            </div>
                        </div>

                    @endforeach
                </div>
            @endif
        </section>

    </div>


    {{-- ====================================================== --}}
    {{-- ADD CATEGORY MODAL --}}
    {{-- ====================================================== --}}

    <div
        id="addCategoryModal"
        class="modal fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/50 p-4"
    >
        <div class="my-auto w-full max-w-lg rounded-2xl bg-white shadow-xl">

            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <div>
                    <h3 class="font-bold text-gray-900">Add Category</h3>
                    <p class="mt-1 text-xs text-gray-500">Create a new product category.</p>
                </div>

                <button type="button" onclick="closeModal('addCategoryModal')" class="text-gray-400 hover:text-gray-700">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form action="{{ route('manager.product_categories.store') }}" method="POST" class="space-y-5 p-6">
                @csrf

                <input type="hidden" name="_form" value="add_category">

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">
                        Category Name <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ $failedForm === 'add_category' ? old('name') : '' }}"
                        required
                        maxlength="255"
                        placeholder="e.g. Soft Locs"
                        class="w-full rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                    >
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700">
                        Description
                    </label>

                    <textarea
                        name="description"
                        rows="3"
                        placeholder="Describe this category..."
                        class="w-full rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                    >{{ $failedForm === 'add_category' ? old('description') : '' }}</textarea>
                </div>

                <div>
                    <input type="hidden" name="is_active" value="no">

                    <label class="flex items-center gap-3">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="yes"
                            {{ ($failedForm === 'add_category' ? old('is_active', 'yes') : 'yes') === 'yes' ? 'checked' : '' }}
                            class="rounded border-gray-300 text-pink-600 focus:ring-pink-500"
                        >

                        <span class="text-sm text-gray-700">Active category</span>
                    </label>
                </div>

                <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                    <button
                        type="button"
                        onclick="closeModal('addCategoryModal')"
                        class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-xl bg-pink-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-pink-700"
                    >
                        Create Category
                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- ====================================================== --}}
    {{-- ADD PRODUCT MODAL --}}
    {{-- ====================================================== --}}

    <div
        id="addProductModal"
        class="modal fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/50 p-4"
    >
        <div class="my-auto w-full max-w-2xl rounded-2xl bg-white shadow-xl">

            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                <div>
                    <h3 class="font-bold text-gray-900">Add Product</h3>
                    <p class="mt-1 text-xs text-gray-500">
                        Enter the product information below.
                    </p>
                </div>

                <button type="button" onclick="closeModal('addProductModal')" class="text-gray-400 hover:text-gray-700">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form
                action="{{ route('manager.products.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-5 p-6"
            >
                @csrf

                <input type="hidden" name="_form" value="add_product">

                <div class="grid gap-4 sm:grid-cols-2">

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Product Title <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ $failedForm === 'add_product' ? old('title') : '' }}"
                            required
                            placeholder="e.g. 24-inch Soft Locs"
                            class="w-full p-2 rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                        >
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Reference <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="reference"
                            value="{{ $failedForm === 'add_product' ? old('reference') : '' }}"
                            required
                            placeholder="e.g. SL-001"
                            class="w-full p-2 rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                        >
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Selling Price <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            name="sell_price"
                            min="0"
                            step="0.01"
                            value="{{ $failedForm === 'add_product' ? old('sell_price') : '' }}"
                            required
                            placeholder="0.00"
                            class="w-full p-2 rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                        >
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Reorder Point <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            name="reorder_point"
                            min="0"
                            value="{{ $failedForm === 'add_product' ? old('reorder_point', 5) : 5 }}"
                            required
                            class="w-full p-2 rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                        >
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Category <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="product_category_id"
                            required
                            class="w-full rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                        >
                            <option value="">Select a category</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ (string) ($failedForm === 'add_product' ? old('product_category_id') : '') === (string) $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="3"
                            placeholder="Write a short description of the product..."
                            class="w-full p-2 rounded-xl border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                        >{{ $failedForm === 'add_product' ? old('description') : '' }}</textarea>
                    </div>


                    {{-- OPTIONAL CHARACTERISTICS --}}
                    <div class="sm:col-span-2">

                        <div class="mb-3 flex items-center justify-between gap-3">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700">
                                    Product Characteristics
                                    <span class="font-normal text-gray-400">(Optional)</span>
                                </label>

                                <p class="mt-1 text-xs text-gray-500">
                                    Add extra details such as material, length, weight or available colors.
                                </p>
                            </div>

                            <button
                                type="button"
                                onclick="addCharacteristic('add-characteristics-list')"
                                class="shrink-0 text-sm font-semibold text-pink-600 hover:text-pink-700"
                            >
                                + Add
                            </button>
                        </div>

                        <div id="add-characteristics-list" class="space-y-2">

                            @php
                                $addCharacteristics = $failedForm === 'add_product'
                                    ? old('characteristics', [])
                                    : [];

                                if (empty($addCharacteristics)) {
                                    $addCharacteristics = [
                                        ['name' => '', 'value' => '']
                                    ];
                                }
                            @endphp

                            @foreach($addCharacteristics as $index => $characteristic)
                                <div class="characteristic-row grid grid-cols-12 gap-2">

                                    <div class="col-span-5">
                                        <input
                                            type="text"
                                            name="characteristics[{{ $index }}][name]"
                                            value="{{ $characteristic['name'] ?? '' }}"
                                            placeholder="e.g. Material"
                                            class="w-full p-2 rounded-lg border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                                        >
                                    </div>

                                    <div class="col-span-6">
                                        <input
                                            type="text"
                                            name="characteristics[{{ $index }}][value]"
                                            value="{{ $characteristic['value'] ?? '' }}"
                                            placeholder="e.g. Synthetic Fiber"
                                            class="w-full p-2 rounded-lg border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500"
                                        >
                                    </div>

                                    <div class="col-span-1 flex items-center justify-center">
                                        <button
                                            type="button"
                                            onclick="removeCharacteristic(this)"
                                            class="text-red-500 hover:text-red-700"
                                            title="Remove characteristic"
                                        >
                                            &times;
                                        </button>
                                    </div>

                                </div>
                            @endforeach

                        </div>
                    </div>


                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Product Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                            class="w-full rounded-xl border border-gray-300 p-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-pink-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-pink-700"
                        >

                        <p class="mt-1 text-xs text-gray-500">
                            Accepted formats: JPG, JPEG, PNG, GIF and WEBP. Maximum size: 2MB.
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <input type="hidden" name="is_active" value="0">

                        <label class="flex items-center gap-3">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                {{ ($failedForm === 'add_product' ? (string) old('is_active', '1') : '1') === '1' ? 'checked' : '' }}
                                class="rounded border-gray-300 text-pink-600 focus:ring-pink-500"
                            >

                            <span class="text-sm text-gray-700">Active product</span>
                        </label>
                    </div>

                </div>

                <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                    <button
                        type="button"
                        onclick="closeModal('addProductModal')"
                        class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-xl bg-pink-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-pink-700"
                    >
                        Create Product
                    </button>
                </div>

            </form>
        </div>
    </div>


    {{-- ====================================================== --}}
    {{-- JAVASCRIPT --}}
    {{-- ====================================================== --}}

    <script>
        function openModal(id) {
            const modal = document.getElementById(id);

            if (!modal) return;

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.body.classList.add('overflow-hidden');

            if (window.lucide) {
                window.lucide.createIcons();
            }
        }

        function closeModal(id) {
            const modal = document.getElementById(id);

            if (!modal) return;

            modal.classList.add('hidden');
            modal.classList.remove('flex');

            const anotherModalIsOpen = document.querySelector('.modal.flex');

            if (!anotherModalIsOpen) {
                document.body.classList.remove('overflow-hidden');
            }
        }

        function addCharacteristic(containerId) {
            const container = document.getElementById(containerId);

            if (!container) return;

            const index = Date.now() + Math.floor(Math.random() * 1000);

            const row = document.createElement('div');
            row.className = 'characteristic-row grid grid-cols-12 gap-2';

            const nameColumn = document.createElement('div');
            nameColumn.className = 'col-span-5';

            const nameInput = document.createElement('input');
            nameInput.type = 'text';
            nameInput.name = `characteristics[${index}][name]`;
            nameInput.placeholder = 'e.g. Material';
            nameInput.className = 'w-full rounded-lg border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500';

            nameColumn.appendChild(nameInput);

            const valueColumn = document.createElement('div');
            valueColumn.className = 'col-span-6';

            const valueInput = document.createElement('input');
            valueInput.type = 'text';
            valueInput.name = `characteristics[${index}][value]`;
            valueInput.placeholder = 'e.g. Synthetic Fiber';
            valueInput.className = 'w-full rounded-lg border-gray-300 text-sm focus:border-pink-500 focus:ring-pink-500';

            valueColumn.appendChild(valueInput);

            const buttonColumn = document.createElement('div');
            buttonColumn.className = 'col-span-1 flex items-center justify-center';

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.textContent = '×';
            removeButton.title = 'Remove characteristic';
            removeButton.className = 'text-red-500 hover:text-red-700';

            removeButton.addEventListener('click', function () {
                removeCharacteristic(this);
            });

            buttonColumn.appendChild(removeButton);

            row.appendChild(nameColumn);
            row.appendChild(valueColumn);
            row.appendChild(buttonColumn);

            container.appendChild(row);

            nameInput.focus();
        }

        function removeCharacteristic(button) {
            const row = button.closest('.characteristic-row');

            if (row) {
                row.remove();
            }
        }

        // Close modal when clicking its backdrop.
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModal(modal.id);
                }
            });
        });

        // Close open modals using Escape.
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal.flex').forEach(modal => {
                    closeModal(modal.id);
                });
            }
        });

        // Reopen the form that failed validation.
        const failedForm = @json($failedForm);

        if (failedForm === 'add_product') {
            openModal('addProductModal');
        } else if (failedForm === 'add_category') {
            openModal('addCategoryModal');
        } else if (failedForm) {
            const modalId = failedForm.startsWith('edit_product_')
                ? 'editProductModal' + failedForm.replace('edit_product_', '')
                : failedForm.startsWith('edit_category_')
                    ? 'editCategoryModal' + failedForm.replace('edit_category_', '')
                    : null;

            if (modalId) {
                openModal(modalId);
            }
        }

        if (window.lucide) {
            window.lucide.createIcons();
        }
    </script>

</x-manager-layout>

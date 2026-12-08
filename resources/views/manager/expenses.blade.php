
<x-manager-layout>
    <div x-data="expensePage()" class="space-y-8">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Expenses</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Manage expense categories and track your business expenses.
                </p>
            </div>

            <button
                type="button"
                @click="openExpenseCreate()"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700"
            >
                <i class="fa-solid fa-plus"></i>
                Record expense
            </button>
        </div>

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div class="flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-center gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="mb-2 font-semibold">Please correct the following errors:</p>
                <ul class="list-inside list-disc space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- ====================================================== --}}
        {{-- SECTION 1: EXPENSE CATEGORIES --}}
        {{-- ====================================================== --}}

        <section class="space-y-4">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600">
                            <i class="fa-solid fa-layer-group"></i>
                        </span>

                        <h2 class="text-lg font-bold text-gray-900">
                            Expense categories
                        </h2>

                        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600">
                            {{ $categories->count() }}
                        </span>
                    </div>

                    <p class="mt-1 text-sm text-gray-500">
                        Organize expenses into categories for easier tracking.
                    </p>
                </div>

                <button
                    type="button"
                    @click="openCategoryCreate()"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-indigo-600 px-4 py-2 text-sm font-semibold text-indigo-600 hover:bg-indigo-50"
                >
                    <i class="fa-solid fa-plus"></i>
                    Add category
                </button>
            </div>

            @if($categories->isEmpty())
                <div class="rounded-xl border border-dashed border-gray-300 bg-white px-6 py-12 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                        <i class="fa-solid fa-folder-open text-xl"></i>
                    </div>

                    <h3 class="mt-3 font-semibold text-gray-900">
                        No expense categories yet
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Create your first category to start organizing expenses.
                    </p>

                    <button
                        type="button"
                        @click="openCategoryCreate()"
                        class="mt-4 text-sm font-semibold text-indigo-600 hover:text-indigo-700"
                    >
                        Create a category
                    </button>
                </div>
            @else
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach($categories as $category)
                        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                        <i class="fa-solid fa-folder text-lg"></i>
                                    </div>

                                    <div class="min-w-0">
                                        <h3 class="truncate font-semibold text-gray-900">
                                            {{ $category->name }}
                                        </h3>

                                        <p class="mt-0.5 text-xs text-gray-500">
                                            {{ $category->expenses_count ?? $category->expenses()->count() }}
                                            {{ Str::plural('expense', $category->expenses_count ?? $category->expenses()->count()) }}
                                        </p>
                                    </div>
                                </div>

                                @if($category->is_active)
                                    <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                        Inactive
                                    </span>
                                @endif
                            </div>

                            <p class="mt-4 min-h-10 text-sm leading-5 text-gray-500">
                                {{ $category->description ?: 'No description provided.' }}
                            </p>

                            <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-4">

                                <button
                                    type="button"
                                    data-name="{{ $category->name }}"
                                    data-description="{{ $category->description }}"
                                    data-active="{{ $category->is_active ? '1' : '0' }}"
                                    data-url="{{ route('manager.expenses_category.update', ['expense_category' => $category->id]) }}"
                                    @click="openCategoryEdit($event.currentTarget)"
                                    class="inline-flex items-center gap-2 text-sm font-medium text-indigo-600 hover:text-indigo-800"
                                >
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    Edit
                                </button>

                                @if(($category->expenses_count ?? $category->expenses()->count()) > 0)
                                    <span
                                        class="text-xs text-gray-400"
                                        title="This category has associated expenses and cannot be deleted."
                                    >
                                        <i class="fa-solid fa-lock mr-1"></i>
                                        In use
                                    </span>
                                @else
                                    <button
                                        type="button"
                                        data-url="{{ route('manager.expenses_category.delete', ['expense_category' => $category->id]) }}"
                                        data-name="{{ $category->name }}"
                                        @click="openCategoryDelete($event.currentTarget)"
                                        class="inline-flex items-center gap-2 text-sm font-medium text-red-600 hover:text-red-800"
                                    >
                                        <i class="fa-solid fa-trash-can"></i>
                                        Delete
                                    </button>
                                @endif

                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </section>


        {{-- ====================================================== --}}
        {{-- SECTION 2: EXPENSES --}}
        {{-- ====================================================== --}}

        <section class="space-y-5">

            <div class="flex items-center gap-2 border-t border-gray-200 pt-7">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-100 text-rose-600">
                    <i class="fa-solid fa-money-bill-transfer"></i>
                </span>

                <div>
                    <h2 class="text-lg font-bold text-gray-900">
                        Recorded expenses
                    </h2>

                    <p class="text-sm text-gray-500">
                        View, record and manage your business expenses.
                    </p>
                </div>
            </div>


            {{-- EXPENSE SUMMARY --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">
                            Total expenses
                        </p>

                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                            <i class="fa-solid fa-wallet"></i>
                        </span>
                    </div>

                    <p class="mt-3 text-2xl font-bold text-gray-900">
                        {{ number_format($totalExpenses, 2) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        All recorded expenses
                    </p>
                </div>


                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">
                            This month
                        </p>

                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                            <i class="fa-solid fa-calendar-days"></i>
                        </span>
                    </div>

                    <p class="mt-3 text-2xl font-bold text-gray-900">
                        {{ number_format($monthlyExpenses, 2) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        {{ now()->format('F Y') }}
                    </p>
                </div>


                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">
                            Expense records
                        </p>

                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                            <i class="fa-solid fa-receipt"></i>
                        </span>
                    </div>

                    <p class="mt-3 text-2xl font-bold text-gray-900">
                        {{ number_format($expenseCount) }}
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Total transactions recorded
                    </p>
                </div>

            </div>


            {{-- SEARCH AND FILTER --}}
            <div class="flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:flex-row">

                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>

                    <input
                        type="text"
                        x-model="search"
                        placeholder="Search description, category or payment method..."
                        class="w-full rounded-lg border border-gray-300 py-2.5 pl-10 pr-4 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <select
                    x-model="categoryFilter"
                    class="rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 sm:w-56"
                >
                    <option value="">All categories</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

            </div>


            {{-- EXPENSE TABLE --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                @if($expenses->isEmpty())
                    <div class="px-6 py-14 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                            <i class="fa-solid fa-receipt text-xl"></i>
                        </div>

                        <h3 class="mt-3 font-semibold text-gray-900">
                            No expenses recorded
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Your recorded expenses will appear here.
                        </p>

                        <button
                            type="button"
                            @click="openExpenseCreate()"
                            class="mt-4 text-sm font-semibold text-indigo-600 hover:text-indigo-700"
                        >
                            Record your first expense
                        </button>
                    </div>
                @else

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Expense
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Category
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Date
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Payment method
                                    </th>

                                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Amount
                                    </th>

                                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @foreach($expenses as $expense)
                                    <tr
                                        x-show="
                                            {{ Illuminate\Support\Js::from(strtolower(($expense->description ?? '') . ' ' . ($expense->category?->name ?? '') . ' ' . $expense->payment_method)) }}.includes(search.toLowerCase())
                                            &&
                                            (categoryFilter === '' || categoryFilter === '{{ $expense->expense_category_id }}')
                                        "
                                        class="hover:bg-gray-50"
                                    >

                                        <td class="whitespace-nowrap px-5 py-4">
                                            <p class="max-w-xs truncate text-sm font-semibold text-gray-900">
                                                {{ $expense->description ?: 'Expense #' . $expense->id }}
                                            </p>

                                            <p class="mt-1 text-xs text-gray-400">
                                                Reference #{{ $expense->id }}
                                            </p>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">
                                                {{ $expense->category?->name ?? 'Uncategorized' }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                            {{ \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                            {{ $expense->payment_method }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-semibold text-gray-900">
                                            {{ number_format($expense->amount, 2) }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-right">
                                            <div class="flex items-center justify-end gap-3">

                                                {{-- EDIT --}}
                                                <button
                                                    type="button"
                                                    data-category="{{ $expense->expense_category_id }}"
                                                    data-amount="{{ $expense->amount }}"
                                                    data-description="{{ $expense->description }}"
                                                    data-date="{{ \Carbon\Carbon::parse($expense->expense_date)->format('Y-m-d') }}"
                                                    data-method="{{ $expense->payment_method }}"
                                                    data-receipt="{{ $expense->receipt_path }}"
                                                    data-url="{{ route('manager.expenses.update', ['expenses' => $expense->id]) }}"
                                                    @click="openExpenseEdit($event.currentTarget)"
                                                    class="text-indigo-600 hover:text-indigo-800"
                                                    title="Edit expense"
                                                >
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>

                                                {{-- DELETE --}}
                                                <button
                                                    type="button"
                                                    data-url="{{ route('manager.expenses.delete', ['expenses' => $expense->id]) }}"
                                                    data-description="{{ $expense->description ?: 'Expense #' . $expense->id }}"
                                                    @click="openExpenseDelete($event.currentTarget)"
                                                    class="text-red-600 hover:text-red-800"
                                                    title="Delete expense"
                                                >
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>

                                            </div>
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    <div class="border-t border-gray-200 px-5 py-4">
                        {{ $expenses->links() }}
                    </div>

                @endif

            </div>

        </section>


        {{-- ====================================================== --}}
        {{-- CATEGORY CREATE / EDIT MODAL --}}
        {{-- ====================================================== --}}

        <div
            x-cloak
            x-show="categoryModal"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-900/50 p-4"
            @keydown.escape.window="categoryModal = false"
        >
            <div
                @click.outside="categoryModal = false"
                class="w-full max-w-lg rounded-xl bg-white shadow-xl"
            >

                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <div>
                        <h3
                            class="font-bold text-gray-900"
                            x-text="categoryMode === 'create' ? 'Create category' : 'Update category'"
                        ></h3>

                        <p class="mt-1 text-xs text-gray-500">
                            Provide the category information.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="categoryModal = false"
                        class="text-gray-400 hover:text-gray-600"
                    >
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <form :action="categoryAction" method="POST" class="space-y-4 p-6">
                    @csrf

                    <template x-if="categoryMode === 'edit'">
                        <input type="hidden" name="_method" value="PATCH">
                    </template>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Category name
                        </label>

                        <input
                            type="text"
                            name="name"
                            x-model="categoryName"
                            required
                            maxlength="255"
                            placeholder="e.g. Transport, Utilities, Rent..."
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Description
                        </label>

                        <textarea
                            name="description"
                            x-model="categoryDescription"
                            rows="3"
                            maxlength="1000"
                            placeholder="Describe this expense category..."
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        ></textarea>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            Status
                        </label>

                        <select
                            name="is_active"
                            x-model="categoryActive"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                        <button
                            type="button"
                            @click="categoryModal = false"
                            class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
                            x-text="categoryMode === 'create' ? 'Create category' : 'Save changes'"
                        ></button>
                    </div>
                </form>

            </div>
        </div>


        {{-- ====================================================== --}}
        {{-- CATEGORY DELETE MODAL --}}
        {{-- ====================================================== --}}

        <div
            x-cloak
            x-show="categoryDeleteModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4"
            @keydown.escape.window="categoryDeleteModal = false"
        >
            <div
                @click.outside="categoryDeleteModal = false"
                class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl"
            >
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <i class="fa-solid fa-trash-can text-lg"></i>
                </div>

                <h3 class="mt-4 text-center text-lg font-bold text-gray-900">
                    Delete category?
                </h3>

                <p class="mt-2 text-center text-sm text-gray-500">
                    Are you sure you want to delete
                    <strong class="text-gray-800" x-text="deleteCategoryName"></strong>?
                    This action cannot be undone.
                </p>

                <form :action="categoryDeleteAction" method="POST" class="mt-6 flex justify-center gap-3">
                    @csrf
                    @method('DELETE')

                    <button
                        type="button"
                        @click="categoryDeleteModal = false"
                        class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700"
                    >
                        Delete category
                    </button>
                </form>
            </div>
        </div>


        {{-- ====================================================== --}}
        {{-- EXPENSE CREATE / EDIT MODAL --}}
        {{-- ====================================================== --}}

        <div
            x-cloak
            x-show="expenseModal"
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-900/50 p-4"
            @keydown.escape.window="expenseModal = false"
        >
            <div
                @click.outside="expenseModal = false"
                class="my-8 w-full max-w-2xl rounded-xl bg-white shadow-xl"
            >

                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <div>
                        <h3
                            class="font-bold text-gray-900"
                            x-text="expenseMode === 'create' ? 'Record new expense' : 'Update expense'"
                        ></h3>

                        <p class="mt-1 text-xs text-gray-500">
                            Enter the expense details below.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="expenseModal = false"
                        class="text-gray-400 hover:text-gray-600"
                    >
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <form :action="expenseAction" method="POST" class="space-y-5 p-6">
                    @csrf

                    <template x-if="expenseMode === 'edit'">
                        <input type="hidden" name="_method" value="PATCH">
                    </template>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                Expense category <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="expense_category_id"
                                x-model="expenseCategory"
                                required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Select a category</option>

                                @foreach($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        @disabled(!$category->is_active)
                                    >
                                        {{ $category->name }}{{ !$category->is_active ? ' (Inactive)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>


                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                Amount <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="number"
                                name="amount"
                                x-model="expenseAmount"
                                required
                                min="0.01"
                                step="0.01"
                                placeholder="0.00"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>


                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                Expense date <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="date"
                                name="expense_date"
                                x-model="expenseDate"
                                required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>


                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                Payment method <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="payment_method"
                                x-model="expenseMethod"
                                required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Select payment method</option>
                                <option value="Cash">Cash</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Mobile Money">Mobile Money</option>
                                <option value="Card">Card</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>


                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                Description
                            </label>

                            <textarea
                                name="description"
                                x-model="expenseDescription"
                                rows="3"
                                maxlength="1000"
                                placeholder="Provide additional details about this expense..."
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            ></textarea>
                        </div>


                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                Receipt path
                            </label>

                            <input
                                type="text"
                                name="receipt_path"
                                x-model="expenseReceipt"
                                maxlength="2048"
                                placeholder="Optional receipt reference or file path"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            <p class="mt-1 text-xs text-gray-400">
                                This field stores a path or reference, not an uploaded file.
                            </p>
                        </div>

                    </div>

                    <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                        <button
                            type="button"
                            @click="expenseModal = false"
                            class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
                            x-text="expenseMode === 'create' ? 'Record expense' : 'Save changes'"
                        ></button>
                    </div>

                </form>
            </div>
        </div>


        {{-- ====================================================== --}}
        {{-- EXPENSE DELETE MODAL --}}
        {{-- ====================================================== --}}

        <div
            x-cloak
            x-show="expenseDeleteModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4"
            @keydown.escape.window="expenseDeleteModal = false"
        >
            <div
                @click.outside="expenseDeleteModal = false"
                class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl"
            >
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <i class="fa-solid fa-trash-can text-lg"></i>
                </div>

                <h3 class="mt-4 text-center text-lg font-bold text-gray-900">
                    Delete expense?
                </h3>

                <p class="mt-2 text-center text-sm text-gray-500">
                    Are you sure you want to delete
                    <strong class="text-gray-800" x-text="deleteExpenseName"></strong>?
                    This action cannot be undone.
                </p>

                <form :action="expenseDeleteAction" method="POST" class="mt-6 flex justify-center gap-3">
                    @csrf
                    @method('DELETE')

                    <button
                        type="button"
                        @click="expenseDeleteModal = false"
                        class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700"
                    >
                        Delete expense
                    </button>
                </form>
            </div>
        </div>

    </div>


    {{-- ALPINE COMPONENT --}}
    <script>
        function expensePage() {
            return {
                search: '',
                categoryFilter: '',

                // Category modal state
                categoryModal: false,
                categoryDeleteModal: false,
                categoryMode: 'create',
                categoryAction: '',
                categoryDeleteAction: '',
                deleteCategoryName: '',
                categoryName: '',
                categoryDescription: '',
                categoryActive: '1',

                // Expense modal state
                expenseModal: false,
                expenseDeleteModal: false,
                expenseMode: 'create',
                expenseAction: '',
                expenseDeleteAction: '',
                deleteExpenseName: '',
                expenseCategory: '',
                expenseAmount: '',
                expenseDate: '',
                expenseMethod: '',
                expenseDescription: '',
                expenseReceipt: '',

                // Create category
                openCategoryCreate() {
                    this.categoryMode = 'create';
                    this.categoryAction = @js(route('manager.expenses_category.store'));

                    this.categoryName = '';
                    this.categoryDescription = '';
                    this.categoryActive = '1';

                    this.categoryModal = true;
                },

                // Edit category
                openCategoryEdit(button) {
                    this.categoryMode = 'edit';
                    this.categoryAction = button.dataset.url;

                    this.categoryName = button.dataset.name || '';
                    this.categoryDescription = button.dataset.description || '';
                    this.categoryActive = button.dataset.active || '1';

                    this.categoryModal = true;
                },

                // Delete category
                openCategoryDelete(button) {
                    this.categoryDeleteAction = button.dataset.url;
                    this.deleteCategoryName = button.dataset.name || '';

                    this.categoryDeleteModal = true;
                },

                // Create expense
                openExpenseCreate() {
                    this.expenseMode = 'create';
                    this.expenseAction = @js(route('manager.expenses.store'));

                    this.expenseCategory = '';
                    this.expenseAmount = '';
                    this.expenseDate = new Date().toISOString().slice(0, 10);
                    this.expenseMethod = '';
                    this.expenseDescription = '';
                    this.expenseReceipt = '';

                    this.expenseModal = true;
                },

                // Edit expense
                openExpenseEdit(button) {
                    this.expenseMode = 'edit';
                    this.expenseAction = button.dataset.url;

                    this.expenseCategory = button.dataset.category || '';
                    this.expenseAmount = button.dataset.amount || '';
                    this.expenseDate = button.dataset.date || '';
                    this.expenseMethod = button.dataset.method || '';
                    this.expenseDescription = button.dataset.description || '';
                    this.expenseReceipt = button.dataset.receipt || '';

                    this.expenseModal = true;
                },

                // Delete expense
                openExpenseDelete(button) {
                    this.expenseDeleteAction = button.dataset.url;
                    this.deleteExpenseName = button.dataset.description || '';

                    this.expenseDeleteModal = true;
                }
            };
        }
    </script>

</x-manager-layout>


<x-admin-layout title="Manage Users">

    <div class="space-y-6">

        {{-- Page heading --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-semibold text-[#292326]">Users</h1>
                <p class="mt-1 text-sm text-[#927D85]">
                    Manage administrator and manager accounts.
                </p>
            </div>

            <button type="button"
                    onclick="openModal('createUserModal')"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#E83E78] px-5 py-3 text-sm font-semibold text-white shadow-md shadow-[#E83E78]/15 transition hover:bg-[#D82F70]">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 5v14m-7-7h14"/>
                </svg>

                Add New User
            </button>
        </div>

        {{-- Notifications --}}
        @if(session('success'))
            <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- Users table --}}
        <div class="overflow-hidden rounded-2xl border border-[#F0E4E8] bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-2 border-b border-[#F2E8EC] px-5 py-5 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-semibold text-[#292326]">All Users</h2>
                    <p class="mt-1 text-xs text-[#A18D95]">
                        {{ $users->count() }} user account(s)
                    </p>
                </div>

                <span class="w-fit rounded-full bg-[#FFF1F4] px-3 py-1 text-xs font-medium text-[#D82F70]">
                    User Management
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[750px] text-left">

                    <thead class="bg-[#FFFCFD]">
                        <tr class="border-b border-[#F2E8EC]">
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-[#A18D95]">
                                User
                            </th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-[#A18D95]">
                                Email
                            </th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-[#A18D95]">
                                Role
                            </th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-[#A18D95]">
                                Status
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-[#A18D95]">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#F5EDF0]">

                        @forelse($users as $user)
                            <tr class="transition hover:bg-[#FFFCFD]">

                                {{-- Name --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FFE7ED] text-sm font-semibold text-[#D82F70]">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>

                                        <div>
                                            <p class="text-sm font-semibold text-[#292326]">
                                                {{ $user->name }}
                                            </p>
                                            <p class="mt-0.5 text-xs text-[#A18D95]">
                                                User account
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Email --}}
                                <td class="px-6 py-4 text-sm text-[#75636B]">
                                    {{ $user->email }}
                                </td>

                                {{-- Role --}}
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium
                                        {{ $user->role === 'admin'
                                            ? 'bg-purple-50 text-purple-700'
                                            : 'bg-blue-50 text-blue-700' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>

                                {{-- Active status --}}
                                <td class="px-6 py-4">
                                    @if($user->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">

                                        {{-- Edit button --}}
                                        <button
                                            type="button"
                                            onclick="openEditModal(this)"
                                            data-update-url="{{ route('admin.users.update', $user->user_id) }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-role="{{ $user->role }}"
                                            data-active="{{ $user->is_active ? '1' : '0' }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-[#F0DCE3] px-3 py-2 text-xs font-medium text-[#D82F70] transition hover:bg-[#FFF1F4]">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-4 w-4"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 20h9"/>
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M16.5 3.5a2.12 2.12 0 013 3L8 18l-4 1 1-4 11.5-11.5z"/>
                                            </svg>

                                            Edit
                                        </button>

                                        {{-- Delete button --}}
                                        <button
                                            type="button"
                                            onclick="openDeleteModal(this)"
                                            data-delete-url="{{ route('admin.users.delete', $user->user_id) }}"
                                            data-name="{{ $user->name }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-red-100 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-50">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-4 w-4"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M3 6h18M8 6V4h8v2m-9 0l1 14h8l1-14M10 11v5m4-5v5"/>
                                            </svg>

                                            Delete
                                        </button>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#FFF1F4] text-[#E83E78]">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-7 w-7"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="1.7">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                                            <circle cx="10" cy="7" r="4"/>
                                        </svg>
                                    </div>

                                    <h3 class="mt-4 text-sm font-semibold text-[#292326]">
                                        No users found
                                    </h3>

                                    <p class="mt-1 text-xs text-[#A18D95]">
                                        Start by creating your first user account.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
    </div>


    {{-- ================================================= --}}
    {{-- CREATE USER MODAL --}}
    {{-- ================================================= --}}

    <div id="createUserModal"
         class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/40 px-4 py-8">

        <div class="my-auto w-full max-w-lg rounded-2xl bg-white shadow-2xl">

            <div class="flex items-center justify-between border-b border-[#F2E8EC] px-6 py-5">
                <div>
                    <h2 class="text-lg font-semibold text-[#292326]">Add New User</h2>
                    <p class="mt-1 text-xs text-[#A18D95]">
                        Create an administrator or manager account.
                    </p>
                </div>

                <button type="button"
                        onclick="closeModal('createUserModal')"
                        class="rounded-lg p-2 text-[#A18D95] transition hover:bg-[#FFF1F4] hover:text-[#D82F70]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5 p-6">
                @csrf

                <input type="hidden" name="_form" value="create">

                {{-- Name --}}
                <div>
                    <label for="create_name" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        Full name
                    </label>
                    <input type="text"
                           id="create_name"
                           name="name"
                           value="{{ old('_form') === 'create' ? old('name') : '' }}"
                           required
                           placeholder="Enter full name"
                           class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">

                    @if(old('_form') === 'create')
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                {{-- Email --}}
                <div>
                    <label for="create_email" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        Email address
                    </label>
                    <input type="email"
                           id="create_email"
                           name="email"
                           value="{{ old('_form') === 'create' ? old('email') : '' }}"
                           required
                           placeholder="name@example.com"
                           class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">

                    @if(old('_form') === 'create')
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                {{-- Password --}}
                <div>
                    <label for="create_password" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        Password
                    </label>
                    <input type="password"
                           id="create_password"
                           name="password"
                           required
                           placeholder="Create a password"
                           autocomplete="new-password"
                           class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">

                    @if(old('_form') === 'create')
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                {{-- Password confirmation --}}
                <div>
                    <label for="create_password_confirmation" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        Confirm password
                    </label>
                    <input type="password"
                           id="create_password_confirmation"
                           name="password_confirmation"
                           required
                           placeholder="Confirm password"
                           autocomplete="new-password"
                           class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">
                </div>

                {{-- Role --}}
                <div>
                    <label for="create_role" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        User role
                    </label>
                    <select id="create_role"
                            name="role"
                            required
                            class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">
                        <option value="">Select a role</option>
                        <option value="admin" {{ old('_form') === 'create' && old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="manager" {{ old('_form') === 'create' && old('role') === 'manager' ? 'selected' : '' }}>Manager</option>
                    </select>

                    @if(old('_form') === 'create')
                        @error('role')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-[#F2E8EC] pt-5 sm:flex-row sm:justify-end">
                    <button type="button"
                            onclick="closeModal('createUserModal')"
                            class="rounded-xl border border-[#E8DDE1] px-5 py-3 text-sm font-medium text-[#75636B] transition hover:bg-[#FFF8FA]">
                        Cancel
                    </button>

                    <button type="submit"
                            class="rounded-xl bg-[#E83E78] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#D82F70]">
                        Create User
                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- ================================================= --}}
    {{-- EDIT USER MODAL --}}
    {{-- ================================================= --}}

    <div id="editUserModal"
         class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-black/40 px-4 py-8">

        <div class="my-auto w-full max-w-lg rounded-2xl bg-white shadow-2xl">

            <div class="flex items-center justify-between border-b border-[#F2E8EC] px-6 py-5">
                <div>
                    <h2 class="text-lg font-semibold text-[#292326]">Edit User</h2>
                    <p class="mt-1 text-xs text-[#A18D95]">
                        Update the user's account information.
                    </p>
                </div>

                <button type="button"
                        onclick="closeModal('editUserModal')"
                        class="rounded-lg p-2 text-[#A18D95] transition hover:bg-[#FFF1F4] hover:text-[#D82F70]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="editUserForm" method="POST" class="space-y-5 p-6">
                @csrf
                @method('PATCH')

                <input type="hidden" name="_form" value="edit">
                <input type="hidden" name="_user_id" id="edit_user_id"
                       value="{{ old('_form') === 'edit' ? old('_user_id') : '' }}">

                {{-- Name --}}
                <div>
                    <label for="edit_name" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        Full name
                    </label>
                    <input type="text"
                           id="edit_name"
                           name="name"
                           value="{{ old('_form') === 'edit' ? old('name') : '' }}"
                           required
                           class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">

                    @if(old('_form') === 'edit')
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                {{-- Email --}}
                <div>
                    <label for="edit_email" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        Email address
                    </label>
                    <input type="email"
                           id="edit_email"
                           name="email"
                           value="{{ old('_form') === 'edit' ? old('email') : '' }}"
                           required
                           class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">

                    @if(old('_form') === 'edit')
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                {{-- Password --}}
                <div>
                    <label for="edit_password" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        New password <span class="font-normal text-[#A18D95]">(optional)</span>
                    </label>
                    <input type="password"
                           id="edit_password"
                           name="password"
                           autocomplete="new-password"
                           placeholder="Leave blank to keep current password"
                           class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">

                    @if(old('_form') === 'edit')
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                {{-- Password confirmation --}}
                <div>
                    <label for="edit_password_confirmation" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        Confirm new password
                    </label>
                    <input type="password"
                           id="edit_password_confirmation"
                           name="password_confirmation"
                           autocomplete="new-password"
                           placeholder="Confirm new password"
                           class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">
                </div>

                {{-- Role --}}
                <div>
                    <label for="edit_role" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        User role
                    </label>
                    <select id="edit_role"
                            name="role"
                            required
                            class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">
                        <option value="admin">Admin</option>
                        <option value="manager">Manager</option>
                    </select>

                    @if(old('_form') === 'edit')
                        @error('role')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                {{-- Account status --}}
                <div>
                    <label for="edit_is_active" class="mb-2 block text-sm font-medium text-[#4B3D43]">
                        Account status
                    </label>
                    <select id="edit_is_active"
                            name="is_active"
                            required
                            class="w-full rounded-xl border border-[#E8DDE1] bg-[#FFFCFD] px-4 py-3 text-sm outline-none transition focus:border-[#E83E78] focus:ring-4 focus:ring-[#E83E78]/10">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>

                    @if(old('_form') === 'edit')
                        @error('is_active')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-[#F2E8EC] pt-5 sm:flex-row sm:justify-end">
                    <button type="button"
                            onclick="closeModal('editUserModal')"
                            class="rounded-xl border border-[#E8DDE1] px-5 py-3 text-sm font-medium text-[#75636B] transition hover:bg-[#FFF8FA]">
                        Cancel
                    </button>

                    <button type="submit"
                            class="rounded-xl bg-[#E83E78] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#D82F70]">
                        Confirm Update
                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- ================================================= --}}
    {{-- DELETE CONFIRMATION MODAL --}}
    {{-- ================================================= --}}

    <div id="deleteUserModal"
         class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/40 px-4">

        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">

            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-50 text-red-600">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-7 w-7"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 9v4m0 4h.01M10.3 3.9L2.5 17.4A2 2 0 004.2 20h15.6a2 2 0 001.7-2.6L13.7 3.9a2 2 0 00-3.4 0z"/>
                </svg>
            </div>

            <div class="mt-5 text-center">
                <h2 class="text-lg font-semibold text-[#292326]">
                    Delete User?
                </h2>

                <p class="mt-2 text-sm leading-6 text-[#927D85]">
                    Are you sure you want to delete
                    <span id="deleteUserName" class="font-semibold text-[#292326]"></span>?
                    This action cannot be undone.
                </p>
            </div>

            <form id="deleteUserForm" method="POST" class="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-center">
                @csrf
                @method('DELETE')

                <button type="button"
                        onclick="closeModal('deleteUserModal')"
                        class="rounded-xl border border-[#E8DDE1] px-6 py-3 text-sm font-medium text-[#75636B] transition hover:bg-[#FFF8FA]">
                    Cancel
                </button>

                <button type="submit"
                        class="rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                    Yes, Delete User
                </button>
            </form>

        </div>
    </div>


    {{-- ================================================= --}}
    {{-- MODAL JAVASCRIPT --}}
    {{-- ================================================= --}}

    <script>
        function openModal(id) {
            const modal = document.getElementById(id);

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            document.body.classList.add('overflow-hidden');
        }

        function closeModal(id) {
            const modal = document.getElementById(id);

            modal.classList.add('hidden');
            modal.classList.remove('flex');

            document.body.classList.remove('overflow-hidden');
        }

        function openEditModal(button) {
            const form = document.getElementById('editUserForm');

            form.action = button.dataset.updateUrl;

            document.getElementById('edit_user_id').value = button.dataset.userId || '';
            document.getElementById('edit_name').value = button.dataset.name;
            document.getElementById('edit_email').value = button.dataset.email;
            document.getElementById('edit_role').value = button.dataset.role;
            document.getElementById('edit_is_active').value = button.dataset.active;

            document.getElementById('edit_password').value = '';
            document.getElementById('edit_password_confirmation').value = '';

            openModal('editUserModal');
        }

        function openDeleteModal(button) {
            document.getElementById('deleteUserForm').action = button.dataset.deleteUrl;
            document.getElementById('deleteUserName').textContent = button.dataset.name;

            openModal('deleteUserModal');
        }

        // Close a modal by clicking outside its content.
        document.querySelectorAll('[id$="Modal"]').forEach(modal => {
            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeModal(modal.id);
                }
            });
        });

        // Close modals using the Escape key.
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('[id$="Modal"]').forEach(modal => {
                    if (!modal.classList.contains('hidden')) {
                        closeModal(modal.id);
                    }
                });
            }
        });

        // Reopen the appropriate modal after a validation failure.
        document.addEventListener('DOMContentLoaded', function() {
            const formType = @json(old('_form'));

            if (formType === 'create') {
                openModal('createUserModal');
            }

            if (formType === 'edit') {
                const userId = @json(old('_user_id'));

                const editButton = Array.from(
                    document.querySelectorAll('[data-update-url]')
                ).find(button => {
                    return button.dataset.updateUrl.endsWith('/' + userId);
                });

                if (editButton) {
                    openEditModal(editButton);

                    // Restore submitted values after opening the modal.
                    document.getElementById('edit_name').value = @json(old('name'));
                    document.getElementById('edit_email').value = @json(old('email'));
                    document.getElementById('edit_role').value = @json(old('role'));
                    document.getElementById('edit_is_active').value = @json(old('is_active'));
                }
            }
        });
    </script>

</x-admin-layout>

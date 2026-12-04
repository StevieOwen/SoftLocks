<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;
use Illuminate\Support\Facades\Hash;
use App\Actions\Fortify\PasswordValidationRules;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class AdminController extends Controller
{
    use PasswordValidationRules;

    private UserService $userService;

    private AuditLogService $auditLogService;

    public function __construct(
        UserService $userService,
        AuditLogService $auditLogService
    ) {
        $this->userService = $userService;
        $this->auditLogService = $auditLogService;
    }

    /**
     * Admin dashboard
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Display all users
     */
    public function users()
    {
        $users = User::latest()->get();

        return view('admin.users', compact('users'));
    }

    /**
     * Create a new user
     */
    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',

            'email' => 'required|string|email|max:255|unique:users,email',

            'password' => $this->passwordRules(),

            'role' => 'required|in:admin,manager',
        ]);

        try {

            DB::transaction(function () use ($data) {

                // Create user
                $user = $this->userService->createUser($data);

                // Record audit log
                $this->auditLogService->log(
                    'user_created',
                    "Created user account for {$user->name} ({$user->email}) with role {$user->role}.",
                    'User',
                    (string) $user->user_id
                );
            });

            return redirect()
                ->back()
                ->with('success', 'User created successfully.');

        } catch (\Throwable $e) {

            Log::error('User creation failed', [
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Failed to create user. Please try again.');
        }
    }

    /**
     * Update an existing user
     */
    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->user_id, 'user_id'),
            ],

            // Password is optional during updates
            'password' => [
                'nullable',
                ...array_slice($this->passwordRules(), 1),
            ],

            'role' => 'required|in:admin,manager',

            'is_active' => 'required|boolean',
        ]);

        // Do not overwrite the existing password with null
        if (empty($data['password'])) {
            unset($data['password']);
        }

        try {

            DB::transaction(function () use ($user, $data) {

                // Update user
                $this->userService->updateUser($user, $data);

                $updatedUser = $user->refresh();

                // Record audit log
                $this->auditLogService->log(
                    'user_updated',
                    "Updated user account for {$updatedUser->name} ({$updatedUser->email}).",
                    'User',
                    (string) $updatedUser->user_id
                );
            });

            return redirect()
                ->back()
                ->with('success', 'User updated successfully.');

        } catch (\Throwable $e) {

            Log::error('User update failed', [
                'user_id' => $user->user_id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Failed to update user. Please try again.');
        }
    }

    /**
     * Delete a user account
     */
    public function deleteUser(User $user)
    {
        // Prevent an administrator from deleting their own account
        if ((string) Auth::id() === (string) $user->user_id) {
            return back()
                ->with('error', 'You cannot delete your own account.');
        }

        // Preserve user details before deletion
        $userId = $user->user_id;
        $userName = $user->name;
        $userEmail = $user->email;

        try {

            DB::transaction(function () use (
                $user,
                $userId,
                $userName,
                $userEmail
            ) {

                // Record audit log before deleting the user
                $this->auditLogService->log(
                    'user_deleted',
                    "Deleted user account for {$userName} ({$userEmail}).",
                    'User',
                    (string) $userId
                );

                // Delete user
                $this->userService->deleteUser($user);
            });

            return redirect()
                ->back()
                ->with('success', 'User deleted successfully.');

        } catch (\Throwable $e) {

            Log::error('User deletion failed', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Failed to delete user. Please try again.');
        }
    }

    /**
     * Admin settings
     */
    public function settings()
    {
        return view('admin.settings');
    }
}
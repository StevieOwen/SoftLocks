<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

use App\Models\User;
use App\Models\Audit_log;
use App\Services\UserService;
use App\Services\AuditLogService;

class AdminController extends Controller
{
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
     * Password validation rules
     */
    protected function passwordRules(): array
    {
        return [
            'required',
            'string',
            'min:8',
            'confirmed',
            'regex:/[a-z]/',
            'regex:/[A-Z]/',
            'regex:/[0-9]/',
            'regex:/[@$!%*#?&]/',
        ];
    }

    /**
     * Admin dashboard
     */
    public function dashboard()
    {
        $audits = Audit_log::latest()->paginate(15);
        $totalUsers =User::count();
        $activeUsers =User::where('is_active', 'yes')->count();
        $adminUsers =User::where('role', 'admin')->count();
        $managerUsers =User::where('role', 'manager')->count();

        return view('admin.dashboard', compact(['audits','totalUsers','activeUsers','adminUsers','managerUsers']));
         
        
    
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

                $user = $this->userService->createUser($data);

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

            'password' => [
                'nullable',
                ...array_slice($this->passwordRules(), 1),
            ],

            'role' => 'required|in:admin,manager',

            // Database enum values
            'is_active' => 'required|in:yes,no',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        try {
            DB::transaction(function () use ($user, $data) {

                $this->userService->updateUser($user, $data);

                $updatedUser = $user->refresh();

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
        if ((string) auth()->user()->user_id === (string) $user->user_id) {
            return back()
                ->with('error', 'You cannot delete your own account.');
        }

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

                $this->auditLogService->log(
                    'user_deleted',
                    "Deleted user account for {$userName} ({$userEmail}).",
                    'User',
                    (string) $userId
                );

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

    /**
     * Update admin profile information
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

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
        ]);

        try {
            DB::transaction(function () use ($user, $data) {

                $user->update($data);

                $this->auditLogService->log(
                    'profile_updated',
                    "Updated personal information for {$user->name} ({$user->email}).",
                    'User',
                    (string) $user->user_id
                );
            });

            return back()
                ->with('success', 'Your information was updated successfully.');

        } catch (\Throwable $e) {

            Log::error('Admin profile update failed', [
                'user_id' => $user->user_id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Unable to update your information. Please try again.');
        }
    }

    /**
     * Update admin password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],

            'password' => [
                'required',
                ...array_slice($this->passwordRules(), 1),
            ],
        ]);

        $user = auth()->user();

        try {
            DB::transaction(function () use ($user, $request) {

                $user->update([
                    'password' => Hash::make($request->password),
                ]);

                $this->auditLogService->log(
                    'password_updated',
                    "Changed account password for {$user->name} ({$user->email}).",
                    'User',
                    (string) $user->user_id
                );
            });

            return back()
                ->with('success', 'Your password was changed successfully.');

        } catch (\Throwable $e) {

            Log::error('Admin password update failed', [
                'user_id' => $user->user_id,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'Unable to update your password. Please try again.');
        }
    }
}
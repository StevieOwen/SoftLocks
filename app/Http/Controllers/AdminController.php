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
    private $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function users()
    {

        $users = User::get();
        return view('admin.users',compact('users'));
    }

    public function storeUser(Request $request){

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => '$this->passwordRules()',
            'password_confirmation' => 'required|same:password',
            'role' => 'required|in:admin,manager',
        ]);

        try{
            $this->userService->createUser($request->only(['name', 'email', 'password', 'role']));
            return redirect()->back()->with('success', 'User created successfully.');
        }catch(\Exception $e){
            Log::error('User creation failed: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Failed to create user: ' . $e->getMessage()]);
        }
        

    }

    public function updateUser(Request $request, User $user){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->user_id,
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,manager',
            'is_active' => 'required|boolean',
        ]);

        try{
            $this->userService->updateUser($user, $request->only(['name', 'email', 'password', 'role', 'is_active']));
            return redirect()->back()->with('success', 'User updated successfully.');
        }catch(\Exception $e){
            Log::error('User update failed: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Failed to update user: ' . $e->getMessage()]);
        }
    }

    public function deleteUser(User $user){
        try{
            $this->userService->deleteUser($user);
            return redirect()->back()->with('success', 'User deleted successfully.');
        }catch(\Exception $e){
            Log::error('User deletion failed: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Failed to delete user: ' . $e->getMessage()]);
        }
    }

    public function settings()
    {
        return view('admin.settings');
    }
}

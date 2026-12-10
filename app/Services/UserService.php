<?php

namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function createUser(array $data)
    {
        return User::create($data);
    }

    public function updateUser(User $user, array $data)
    {
        //Fields allowed for modification
        $allowedFields = ['name','role','is_active','email','password'];

        // Filter the incoming array to only include allowed keys, then update & save
        $user->update(array_intersect_key($data, array_flip($allowedFields)));

        return $user;
    }

    public function deleteUser(User $user)
    {
        return $user->delete();
    }

    public function updatePersonalInformation(User $user, array $data)
    {
        // Only fields allowed for personal profile updates
        $allowedFields = ['name', 'email'];

        $user->update(
            array_intersect_key($data, array_flip($allowedFields))
        );

        return $user;
    }

    public function updatePassword(User $user, string $password)
    {
        $user->update([
            'password' => Hash::make($password),
        ]);

        return $user;
    }

}

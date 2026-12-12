<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's default user.
     */
    public function run(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name'              => 'Test User',
                'password'          => Hash::make('password'),
                'status'            => User::STATUS_ACTIVE,
                'email_verified_at' => now(),
            ],
        );

        $user->forceFill([
            'status'            => User::STATUS_ACTIVE,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        $superAdminId = Role::superAdminId();

        if ($superAdminId !== null) {
            $user->roles()->syncWithoutDetaching([$superAdminId]);
        }
    }
}

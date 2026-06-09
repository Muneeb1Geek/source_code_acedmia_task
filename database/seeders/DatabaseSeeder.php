<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['users.view', 'users.edit', 'users.delete', 'users.import'] as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $rolePermissions = [
            'admin' => ['users.view', 'users.edit', 'users.delete', 'users.import'],
            'staff' => ['users.view', 'users.edit', 'users.import'],
            'user' => ['users.view'],
        ];

        foreach ($rolePermissions as $role => $permissions) {
            Role::firstOrCreate(['name' => $role])->syncPermissions($permissions);
        }

        $users = [
            ['name' => 'Admin', 'email' => 'admin@gmail.com', 'password' => 'admin123', 'role' => 'admin'],
            ['name' => 'Staff', 'email' => 'staff@gmail.com', 'password' => 'staff123', 'role' => 'staff'],
            ['name' => 'User',  'email' => 'user@gmail.com',  'password' => 'user123',  'role' => 'user'],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make($data['password']),
                    'email_verified_at' => now(),
                ],
            );

            $user->syncRoles([$data['role']]);
        }
    }
}

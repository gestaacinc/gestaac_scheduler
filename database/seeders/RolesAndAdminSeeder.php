<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['ADMIN','FINANCE_REVIEWER','REGISTRAR','STUDENT'] as $role) {
            Role::findOrCreate($role, 'web');
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@gestaac.local'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('Password123!'), // change after first login
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole('ADMIN');
    }
}

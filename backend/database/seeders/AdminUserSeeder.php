<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('herramientasya.admin.email');
        $password = config('herramientasya.admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('AdminUserSeeder omitido: define ADMIN_EMAIL y ADMIN_PASSWORD en backend/.env.');

            return;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = config('herramientasya.admin.name', 'Administrador');
        $user->password = $password;
        $user->is_admin = true;
        $user->email_verified_at ??= now();
        $user->save();
    }
}

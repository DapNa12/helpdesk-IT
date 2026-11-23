<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class ProductionSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('helpdesk.admin.password');

        if (blank($password)) {
            Log::warning('Production admin seeding skipped because HELPDESK_ADMIN_PASSWORD is not set.');

            return;
        }

        User::firstOrCreate(
            ['username' => config('helpdesk.admin.username')],
            [
                'name' => config('helpdesk.admin.name'),
                'email' => config('helpdesk.admin.email'),
                'password' => $password,
                'role' => User::ROLE_ADMIN,
            ]
        );
    }
}

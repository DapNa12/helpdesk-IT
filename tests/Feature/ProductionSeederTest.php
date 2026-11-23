<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProductionSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_seeding_skips_demo_data_without_admin_password(): void
    {
        $this->app['env'] = 'production';
        config(['helpdesk.admin.password' => null]);

        (new DatabaseSeeder)->run();

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('articles', 0);
        $this->assertDatabaseCount('categories', 0);
    }

    public function test_production_seeding_creates_admin_from_configuration(): void
    {
        $this->app['env'] = 'production';
        config([
            'helpdesk.admin.username' => 'ADM999',
            'helpdesk.admin.name' => 'Admin Produksi',
            'helpdesk.admin.email' => 'admin-produksi@test.id',
            'helpdesk.admin.password' => 'password-produksi',
        ]);

        (new DatabaseSeeder)->run();

        $admin = User::where('username', 'ADM999')->firstOrFail();

        $this->assertSame('Admin Produksi', $admin->name);
        $this->assertSame('admin-produksi@test.id', $admin->email);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue(Hash::check('password-produksi', $admin->password));
        $this->assertDatabaseCount('articles', 0);
        $this->assertDatabaseCount('categories', 0);
    }
}

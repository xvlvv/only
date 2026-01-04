<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::create(['name' => 'tier.1.access']);
        Permission::create(['name' => 'tier.2.access']);
        Permission::create(['name' => 'tier.3.access']);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}

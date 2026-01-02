<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Permission::create(['name' => 'tier.1.access']);
        Permission::create(['name' => 'tier.2.access']);
        Permission::create(['name' => 'tier.3.access']);
    }
}

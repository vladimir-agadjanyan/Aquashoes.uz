<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::updateOrCreate(
            ['name' => 'admin'],
            ['description' => 'Полный доступ к административной панели']
        );

        Role::updateOrCreate(
            ['name' => 'manager'],
            ['description' => 'Ограниченный доступ к административной панели']
        );

        Role::updateOrCreate(
            ['name' => 'customer'],
            ['description' => 'Покупатель интернет-магазина']
        );
    }
}

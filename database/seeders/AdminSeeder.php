<?php

namespace Database\Seeders;

use App\Enums\AdminRole;
use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::query()->updateOrCreate(
            ['email' => 'admin@miaozhua.test'],
            [
                'name' => '喵爪超級管理者',
                'password' => 'password',
                'role' => AdminRole::SuperAdmin,
                'is_active' => true,
            ],
        );
    }
}

<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'manager@shop.local'],
            ['name' => 'Quản lý', 'password' => '12345678', 'role' => 'manager']);
        User::firstOrCreate(['email' => 'staff@shop.local'],
            ['name' => 'Nhân viên', 'password' => '12345678', 'role' => 'staff']);
        Category::firstOrCreate(['name' => 'Giày']);
        Brand::firstOrCreate(['name' => 'Nike']);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::query()->updateOrCreate(
            ['email' => 'admin@Mata3em.com'],
            [
                'name' => 'Super Admin',
                'password' => 'password',
            ]
        );
    }
}

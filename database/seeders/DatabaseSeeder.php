<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $mohamed = User::firstOrCreate(
            ['email' => 'mohamed@arab.com'],
            [
                'name' => 'Mohamed El Araby',
                'phone' => '01069880640',
                'password' => '123456789',
            ]
        );

        $mohamed->assignRole('super_admin');

        $heba = User::firstOrCreate(
            ['email' => 'heba@arab.com'],
            [
                'name' => 'Heba Samer',
                'phone' => '01069880641',
                'password' => '123456789',
            ]
        );

        $heba->assignRole('super_admin');

    }
}

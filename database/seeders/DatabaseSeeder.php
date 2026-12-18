<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call(RolesAndPermissionsSeeder::class);

        $admins = User::factory(2)->create([
            [
                'name' => 'Mohamed El Araby',
                'email' => 'mohamed@arab.com',
                'phone' => '01069880640',
                'password' => bcrypt('3302856777'),
            ],
            [
                'name' => 'Heba Samer',
                'email' => 'heba@arab.com',
                'phone' => '01069880641',
                'password' => bcrypt('123456789'),
            ]
        ]);

        $admins[0]->assignRole('super_admin');
        $admins[1]->assignRole('super_admin');
    }
}

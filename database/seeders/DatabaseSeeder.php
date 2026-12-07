<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@pendmat.cic.ac.id'],
            [
                'name' => 'Admin Prodi Pendmat UCIC',
                'password' => bcrypt('password'),
            ]
        );

        $this->call(ProdiPendmatSeeder::class);
    }
}
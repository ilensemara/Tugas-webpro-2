<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Merk::create(['nama_merk' => 'Honda']);
        \App\Models\Merk::create(['nama_merk' => 'Yamaha']);
        \App\Models\Merk::create(['nama_merk' => 'Suzuki']);
        \App\Models\Merk::create(['nama_merk' => 'Kawasaki']);

        \App\Models\User::create([
            'name' => 'Admin Penjualan',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('admin123'),
        ]);
    }
}

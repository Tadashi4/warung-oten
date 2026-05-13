<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::create([
            'nama' => 'Wonton Lava',
            'harga' => 15000,
            'gambar' => 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=800&q=80',
            'deskripsi' => 'Pedas level 1-3'
        ]);

        Menu::create([
            'nama' => 'Wonton Sayur',
            'harga' => 12000,
            'gambar' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624',
            'deskripsi' => 'Sehat dan lezat'
        ]);

        Menu::create([
            'nama' => 'Wonton Basah',
            'harga' => 14000,
            'gambar' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19',
            'deskripsi' => 'Gurih dan nikmat'
        ]);

    }
}

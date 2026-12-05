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
        $menus = [
            ['Pizza Quatro Formaggi', 'food', 125000, 21],
            ['Signora Pizza', 'food', 125000, 3],
            ['Pizza Margherita', 'food', 125000, 10],
            ['Spaghetti Carbonara', 'food', 55000, 15],
            ['Spaghetti Aglio Olio', 'food', 55000, 21],
            ['Lasagna Bolognese', 'food', 65000, 28],
            ['Sparkling Water', 'beverage', 17000, 0],
            ['Lemonade', 'beverage', 21000, 19],
            ['Cappucciono', 'beverage', 25000, 19],
            ['Mineral Water', 'beverage', 15000, 19],
            ['Panna Cotta', 'dessert', 35000, 5],
            ['Tiramisu', 'dessert', 40000, 17],
            ['Creme Brulee', 'dessert', 37000, 1],
            ['Chocolate Lava Cake', 'dessert', 45000, 17],
        ];

        foreach ($menus as [$nama_menus, $kategori_menus, $harga_menus, $stok_menus]) {
            Menu::updateOrCreate(
                ['nama_menus' => $nama_menus],
                ['kategori_menus' => $kategori_menus, 'harga_menus' => $harga_menus, 'stok_menus' => $stok_menus]);
        }
    }
}

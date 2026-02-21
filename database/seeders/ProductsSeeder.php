<?php

namespace Database\Seeders;

use App\Models\Products; 
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $products = [
            [
                "code" => "PRD-001",
                "products_name" => "Indomie Nyemek Jaktim",
                "price" => 110000,
                "stock" => 500,
                "image" => "indomie-nyemek.jpg",
                "description" => "Indomie nyemek aseli jaktim.",
                "category" => "Food",
                "rating" => "5.00",
                "expired_date" => "2026-08-31"
            ],
            [
                "code" => "PRD-002",
                "products_name" => "Kopi Hytam",
                "price" => 17000,
                "stock" => 150,
                "image" => "kopi-hytam.jpg",
                "description" => "Kopi hytam dengan biji kopi pilihan.",
                "category" => "Beverages",
                "rating" => "4.90",
                "expired_date" => "2026-05-20"
            ],
            [
                "code" => "PRD-003",
                "products_name" => "Keripik bonteng",
                "price" => 25000,
                "stock" => 100,
                "image" => "keripik-bonteng.jpg",
                "description" => "The one and only keripik bonteng.",
                "category" => "Snacks",
                "rating" => "5.00",
                "expired_date" => "2077-05-20"
            ],
            [
                "code" => "PRD-004",
                "products_name" => "Roti Rebus",
                "price" => 45000,
                "stock" => 100,
                "image" => "roti-rebus.jpg",
                "description" => "The one and only roti rebus khas gunung kidul.",
                "category" => "Food",
                "rating" => "4.60",
                "expired_date" => "2026-06-21"
            ],
            [
                "code" => "PRD-005",
                "products_name" => "Bebek balap pak kris",
                "price" => 10000,
                "stock" => 500,
                "image" => "bebek-balap.jpg",
                "description" => "Bebek balap aseli lamongan.",
                "category" => "Food",
                "rating" => "5.90",
                "expired_date" => "2026-08-31"
            ],
        ];

        Products::insert($products);
    }
}
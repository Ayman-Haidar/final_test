<?php

namespace Database\Seeders;

use App\Models\products;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['laptop'=> 900, 'phone'=> 500, 'tablet'=> 300, 'monitor'=> 200 ,'mouse'=> 20 , 'keyboard'=> 50] as $name => $price) {
            products::create([
                'name' => $name,
                'price' => $price,
            ]);
        }
    }
}

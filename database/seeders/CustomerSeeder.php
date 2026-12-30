<?php

namespace Database\Seeders;

use App\Models\customers;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(1, 10) as $index) {
            customers::create([
                'name' => 'Customer ' . $index,
                'email' => 'customer' . $index . '@example.com',
                'phone' => '123456789' . $index,
                'password' => bcrypt('password'),
            ])->assignRole('customer');
        }
    }
}

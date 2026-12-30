<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(1, 10) as $index) {
            Customer::firstOrCreate(['email' => 'customer'.$index.'@example.com'], [
                'name' => 'Customer '.$index,
                'phone' => '123456789'.$index,
                'password' => bcrypt('password'),
            ])->assignRole('customer');
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Discount;

class DiscountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Discount::insert([
            [
                'type' => 'long_stay',
                'value' => 12, // 10% discount
                'min_nights' => 4, // stay >= 5 nights
                'valid_days_before_checkin' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
			[
                'type' => 'long_stay',
                'value' => 20, // 10% discount
                'min_nights' => 6, // stay >= 5 nights
                'valid_days_before_checkin' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'last_minute',
                'value' => 5, // 15% discount
                'min_nights' => null,
                'valid_days_before_checkin' => 3, // booking <= 3 days before check-in
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RoomType;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        RoomType::insert([
            [
                'name' => 'Standard',
                'total_rooms' => 5,
                'max_adults' => 3,
                'description' => 'Clean and cozy room with queen bed, work desk, and natural light. Perfect for small families or solo travelers.',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTF1XBn66RtHW55lMUef0v63sf1AAba9BiySw&s',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Deluxe',
                'total_rooms' => 5,
                'max_adults' => 3,
                'description' => 'Spacious room with king bed, seating area, and panoramic views. Ideal for couples or larger families.',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTF1XBn66RtHW55lMUef0v63sf1AAba9BiySw&s',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

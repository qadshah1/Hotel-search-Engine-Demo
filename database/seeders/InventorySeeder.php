<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inventory;
use App\Models\RoomType;
use Carbon\Carbon;


class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
		
		$standardRoom = RoomType::where('name', 'Standard')->first();
        $deluxeRoom = RoomType::where('name', 'Deluxe')->first();

        // Define date range
        $startDate = Carbon::parse('2026-03-25');
        $endDate = Carbon::parse('2026-04-23');
		
		 // Loop through dates
        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
			 // Standard Room
            Inventory::create([
                'room_type_id' => $standardRoom->id,
                'date' => $date->format('Y-m-d'),
                'available_rooms' => 5,
                'price' => 2000,          
                'two_person_price' => 2500,
                'three_person_price' => 3000,
 				
                'breakfast_price' => 400,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
			
			// Deluxe Room
            Inventory::create([
                'room_type_id' => $deluxeRoom->id,
                'date' => $date->format('Y-m-d'),
                'available_rooms' => 5,
                'price' => 2000,          
                'two_person_price' => 2500,
                'three_person_price' => 3000,
                'breakfast_price' => 400,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
		}

		
    }
}

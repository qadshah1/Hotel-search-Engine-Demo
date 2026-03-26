<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\RoomType;
use App\Models\Inventory;
use App\Models\Discount;

class SearchController extends Controller
{
    public function search(Request $request)
    {
		$checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $adults = $request->adults;
		
		$nights = $checkIn->diffInDays($checkOut);
		$roomTypes = RoomType::all();
		
		$results = [];
		
		foreach ($roomTypes as $roomType) 
		{
			// 1. Fetch inventories in date range
            $inventories = Inventory::where('room_type_id', $roomType->id)
                ->whereBetween('date', [$checkIn, $checkOut->copy()->subDay()])
                ->get();
				
		    // 2. Check availability
            if ($inventories->count() != $nights) {
                $available = false;
            } else {
                $available = $inventories->min('available_rooms') > 0;
            }
			
			// 3. Base price (sum of daily prices)
			if($adults == 1)
               $basePrice = $inventories->sum('price');
			else if($adults == 2)
               $basePrice = $inventories->sum('two_person_price');
			else if($adults == 3)
               $basePrice = $inventories->sum('three_person_price');
		    else
				$basePrice = $inventories->sum('price');
			   
			$breakfast_price = $inventories->sum('breakfast_price') * $adults;
			$finalPrice = $basePrice;
			
			$priceWithBreakfast = $basePrice + $breakfast_price;
			
			// 4. Apply discounts
            $discount = $this->calculateDiscount($checkIn, $nights);
			
			if($discount['long_stay'])
			{
				$finalPrice = $finalPrice - ($finalPrice * $discount['long_stay'] / 100); 
				$priceWithBreakfast = $priceWithBreakfast - ($priceWithBreakfast * $discount['long_stay'] / 100); 
			}
			
			if($discount['last_minute'])
			{
				$finalPrice = $finalPrice - ($finalPrice * $discount['last_minute'] / 100); 
				$priceWithBreakfast = $priceWithBreakfast - ($priceWithBreakfast * $discount['last_minute'] / 100); 
			}
			
			//$finalPrice = $basePrice - ($basePrice * $discount / 100);
			
			 
			
			
			if($available)
			{
				$results[] = [
					'room_type' => $roomType->name,
					'description' => $roomType->description,
					'available' => $available,
					'price' => round($finalPrice),
					'priceWithBreakfast' => round($priceWithBreakfast),
					'base_price' => $basePrice,
					'discount' => $discount,
					'image_url'   => $roomType->image_url,  
					'breakfast_price' => $breakfast_price,
					'nights' => $nights
				];
			}
			
 		}
		
		return response()->json($results);
	}
	
	
	private function calculateDiscount($checkIn, $nights)
    {
		$today = Carbon::today();
        $daysBefore = $today->diffInDays($checkIn, false);
	   
	    // Long stay discount
		$longStay = Discount::where('type', 'long_stay')
			->where('min_nights', '<=', $nights)
			->orderByDesc('value')
			->first();
        
			// Last minute discount
		$lastMinute = Discount::where('type', 'last_minute')
			->where('valid_days_before_checkin', '>=', $daysBefore)
			->first();
			
		$discounts = [
				'long_stay' => $longStay->value ?? 0,
				'last_minute' => $lastMinute->value ?? 0
			];
			
		return 	$discounts;
		//return max($discounts); // apply best discount
	}
}

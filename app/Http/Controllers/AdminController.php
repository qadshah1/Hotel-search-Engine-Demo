<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\RoomType;
use App\Models\Discount;

class AdminController extends Controller
{
    // GET INVENTORY (API)
    public function getInventory()
    {
        $standard = RoomType::where('name', 'Standard')->first();
        $deluxe = RoomType::where('name', 'Deluxe')->first();

        return response()->json([
            'standard' => Inventory::with('roomType')->where('room_type_id', $standard->id)->orderBy('date')->get(),
            'deluxe' => Inventory::with('roomType')->where('room_type_id', $deluxe->id)->orderBy('date')->get(),
        ]);
    }
	
	// UPDATE INVENTORY
    public function updateInventory(Request $request)
    {
        $inv = Inventory::find($request->id);

        if (!$inv) return response()->json(['success' => false]);

        $inv->update($request->only([
            'available_rooms',
            'price',
            'two_person_price',
            'three_person_price',
            'breakfast_price'
        ]));

        return response()->json(['success' => true]);
    }
	
	//  GET DISCOUNTS
    public function getLongStayDiscounts() {
        $discounts = Discount::where('type','long_stay')->orderBy('min_nights')->get();
        return response()->json($discounts);
    }
	
	
	public function getLastMinuteDiscounts() {
        $discounts = Discount::where('type','last_minute')->orderBy('valid_days_before_checkin')->get();
        return response()->json($discounts);
    }
	
	 // Update single entry
    public function updateLongStayDiscount(Request $request) {
        $discount = Discount::find($request->id);
        if(!$discount) return response()->json(['success'=>false]);

        $discount->update($request->only(['min_nights','value']));
        return response()->json(['success'=>true]);
    }
	
	
	
	public function updateLastMinuteDiscount(Request $request) {
        $discount = Discount::find($request->id);
        if(!$discount) return response()->json(['success'=>false]);

        $discount->update($request->only(['valid_days_before_checkin','value']));
        return response()->json(['success'=>true]);
    }

}

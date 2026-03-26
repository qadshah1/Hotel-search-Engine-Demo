<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;
	
	protected $table = 'inventories';

    // Mass assignable fields
    protected $fillable = [
        'room_type_id',
        'date',
        'available_rooms',
        'price',
        'breakfast_price',
    ];
	
	
    protected $casts = [
        'date' => 'date',
    ];
	
	public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }
}

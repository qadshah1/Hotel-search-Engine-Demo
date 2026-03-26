<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasFactory;
	
	protected $table = 'room_types';

    // Mass assignable fields
    protected $fillable = [
        'name',
        'total_rooms',
        'max_adults',
        'description',
        'image_url',
    ];

    /**
     * Relationship: RoomType has many inventories
     */
    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }
	
}

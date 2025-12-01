<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TouristDestinations extends Model
{
    /** @use HasFactory<\Database\Factories\TouristDestinationsFactory> */
    use HasFactory;
    protected $guarded = ['id'];

    public function images()
    {
        return $this->hasOne(DestinationImage::class, 'tourist_destination_id');
    }

    public function category()
    {
        return $this->belongsTo(DestinationCategory::class, 'destination_category_id');
    }

    public function transaction()
    {
        return $this->hasMany(TouristDestinationTransactions::class, 'tourist_destination_id');
    }
}

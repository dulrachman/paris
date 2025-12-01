<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DestinationImage extends Model
{
    /** @use HasFactory<\Database\Factories\DestinationImageFactory> */
    use HasFactory;
    protected $guarded = ['id'];

    protected $casts = [
        'image' => 'array',
    ];

    public function destination()
    {
        return $this->belongsTo(TouristDestinations::class, 'tourist_destination_id');
    }
}

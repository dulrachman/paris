<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tourist extends Model
{
    /** @use HasFactory<\Database\Factories\TouristFactory> */
    use HasFactory;
    protected $guarded = ['id'];

    public function destination()
    {
        return $this->belongsTo(TouristDestinationTransactions::class, 'tourist_destinastion_transactions_id');
    }
}

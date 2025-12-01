<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TouristDestinationTransactions extends Model
{
    /** @use HasFactory<\Database\Factories\TouristDestinationTracsactionsFactory> */
    use HasFactory;
    use HasUlids;
    protected $guarded = ['id'];

    public function tourist()
    {
        return $this->hasMany(Tourist::class,'tourist_destination_transactions_id');
    }

    public function destination()
    {
        return $this->belongsTo(TouristDestinations::class,'tourist_destination_id');
    }
}

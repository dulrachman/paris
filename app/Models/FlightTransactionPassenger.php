<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightTransactionPassenger extends Model
{
    /** @use HasFactory<\Database\Factories\FlightTransactionPassengerFactory> */
    use HasFactory;
    protected $guarded = ['id'];

    public function flight()
    {
        return $this->belongsTo(FlightTransaction::class, 'flight_transaction_id');
    }
}

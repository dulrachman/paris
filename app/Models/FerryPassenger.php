<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FerryPassenger extends Model
{
    /** @use HasFactory<\Database\Factories\FerryPassengerFactory> */
    use HasFactory;
    use HasUlids;

    protected $guarded = ['id'];

    public function ferryTransaction()
    {
        return $this->belongsTo(FerryTransaction::class, 'ferry_transaction_id');
    }
}

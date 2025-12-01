<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SindoFerryPassenger extends Model
{
    /** @use HasFactory<\Database\Factories\SindoFerryPassengerFactory> */
    use HasFactory;
    use HasUlids;
    protected $guarded = ['id'];

    public function transaction()
    {
        return $this->belongsTo(SindoFerryTransaction::class, 'sindo_ferry_transaction_id');
    }
}

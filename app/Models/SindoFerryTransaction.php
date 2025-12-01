<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SindoFerryTransaction extends Model
{
    /** @use HasFactory<\Database\Factories\SindoFerryTransactionFactory> */
    use HasFactory;
    protected $guarded = ['id'];
    use HasUlids;

    public function penumpang()
    {
        return $this->hasMany(SindoFerryPassenger::class, 'sindo_ferry_transaction_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

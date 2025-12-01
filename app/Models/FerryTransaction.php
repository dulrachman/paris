<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FerryTransaction extends Model
{
    /** @use HasFactory<\Database\Factories\FerryTransactionFactory> */
    use HasFactory;
    use HasUlids;
    protected $guarded = ['id'];

    public function passengers()
    {
        return $this->hasMany(FerryPassenger::class, 'ferry_transaction_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

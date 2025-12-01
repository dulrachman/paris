<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PbbTransaction extends Model
{
    /** @use HasFactory<\Database\Factories\PbbTransactionFactory> */
    use HasFactory;
    use HasUlids;
    protected $guarded = ['id'];

    public function details()
    {
        return $this->hasMany(PbbTransactionDetail::class,'pbb_transaction_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

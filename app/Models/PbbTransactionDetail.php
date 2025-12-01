<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PbbTransactionDetail extends Model
{
    /** @use HasFactory<\Database\Factories\PbbTransactionDetailFactory> */
    use HasFactory;
    use HasUlids;
    protected $guarded = ['id'];

    public function PbbTransaction()
    {
        return $this->belongsTo(PbbTransaction::class,'pbb_transaction_id');
    }
}

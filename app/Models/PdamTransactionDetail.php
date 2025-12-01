<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PdamTransactionDetail extends Model
{
    /** @use HasFactory<\Database\Factories\PdamTransactionDetailFactory> */
    use HasFactory;
    use HasUlids;

    protected $guarded = ['id'];

    public function transaction()
    {
        return $this->belongsTo(PdamTransaction::class, 'pdam_transaction_id');
    }
}

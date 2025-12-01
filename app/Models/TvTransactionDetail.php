<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TvTransactionDetail extends Model
{
    /** @use HasFactory<\Database\Factories\TvTransactionDetailFactory> */
    use HasFactory;
    use HasUlids;

    protected $guarded = ['id'];
    public function transaction()
    {
        return $this->belongsTo(TvTransaction::class, 'tv_transaction_id');
    }
}

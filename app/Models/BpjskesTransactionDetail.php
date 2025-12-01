<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BpjskesTransactionDetail extends Model
{
    /** @use HasFactory<\Database\Factories\BpjskesTransactionDetailFactory> */
    use HasFactory;
    use HasUlids;
    protected $guarded = ['id'];

    public function transaction()
    {
        return $this->belongsTo(BpjskesTransactionDetail::class, 'bpjskes_transaction_id');
    }
}

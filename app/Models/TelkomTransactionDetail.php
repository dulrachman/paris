<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TelkomTransactionDetail extends Model
{
    /** @use HasFactory<\Database\Factories\TelkomTransactionDetailFactory> */
    use HasFactory;
    use HasUlids;
    protected $guarded = ['id'];

    public function transaction()
    {
        return $this->hasMany(TelkomTransaction::class, 'telkom_transaction_id');
    }
}

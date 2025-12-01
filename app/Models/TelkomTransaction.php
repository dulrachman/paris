<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TelkomTransaction extends Model
{
    /** @use HasFactory<\Database\Factories\TelkomTransactionFactory> */
    use HasFactory;
    use HasUlids;
    protected $guarded = ['id'];

    public function details()
    {
        return $this->hasMany(TelkomTransactionDetail::class, 'telkom_transaction_id');
    }
}

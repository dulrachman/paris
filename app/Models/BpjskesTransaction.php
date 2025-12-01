<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BpjskesTransaction extends Model
{
    /** @use HasFactory<\Database\Factories\BpjskesTransactionFactory> */
    use HasFactory;
    use HasUlids;
    protected $guarded = ['id'];

    public function details()
    {
        return $this->hasMany(BpjskesTransactionDetail::class, 'bpjskes_transaction_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

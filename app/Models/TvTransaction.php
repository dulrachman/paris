<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TvTransaction extends Model
{
    /** @use HasFactory<\Database\Factories\TvTransactionFactory> */
    use HasFactory;
    use HasUlids;

    protected $guarded = ['id'];

    public function detail()
    {
        return $this->hasMany(TvTransactionDetail::class, 'tv_transaction_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

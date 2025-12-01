<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TrainTransaction extends Model
{
    /** @use HasFactory<\Database\Factories\TrainTransactionFactory> */
    use HasFactory;
    use HasUlids;
    protected $guarded = ['id'];

    public function passenger()
    {
        return $this->hasMany(TrainPassenger::class,'train_transaction_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

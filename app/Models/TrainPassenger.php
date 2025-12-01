<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainPassenger extends Model
{
    /** @use HasFactory<\Database\Factories\TrainPassengerFactory> */
    use HasFactory;
    protected $guarded = ['id'];

    public function train()
    {
        return $this->belongsTo(TrainTransaction::class,'train_transaction_id');
    }
}

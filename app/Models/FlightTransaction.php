<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FlightTransaction extends Model
{
    /** @use HasFactory<\Database\Factories\FlightTransactionFactory> */
    use HasFactory;
    use HasUlids;
    protected $guarded = ['id'];
    
    public function passengers()
    {
        return $this->hasMany(FlightTransactionPassenger::class);
    }
}

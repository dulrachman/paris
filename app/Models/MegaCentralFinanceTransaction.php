<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MegaCentralFinanceTransaction extends Model
{
    /** @use HasFactory<\Database\Factories\MegaCentralFinanceTransactionFactory> */
    use HasFactory;
    use HasUlids;

    protected $guarded = ['id'];
}

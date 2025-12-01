<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MegaAutoFinanceTransaction extends Model
{
    /** @use HasFactory<\Database\Factories\MegaAutoFinanceTransactionFactory> */
    use HasFactory;
    use HasUlids;

    protected $guarded = ['id'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionErrorLog extends Model
{
    /** @use HasFactory<\Database\Factories\ProductionErrorLogFactory> */
    use HasFactory;
    protected $guarded = ['id'];
}

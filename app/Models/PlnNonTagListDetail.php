<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlnNonTagListDetail extends Model
{
    /** @use HasFactory<\Database\Factories\PlnNonTagListDetailFactory> */
    use HasFactory;
    use HasUlids;

    protected $guarded = ['id'];

    public function transaction()
    {
        return $this->belongsTo(PlnNonTagihanListrik::class, 'pln_nontaglist_id');
    }
}

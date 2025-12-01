<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlnNonTagihanListrik extends Model
{
    /** @use HasFactory<\Database\Factories\PlnNonTagihanListrikFactory> */
    use HasFactory;
    use HasUlids;
    protected $guarded = ['id'];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detail()
    {
        return $this->hasOne(PlnNonTagListDetail::class, 'pln_nontaglist_id');
    }
}

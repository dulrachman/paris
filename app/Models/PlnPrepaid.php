<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PlnPrepaid extends Model
{
    /** @use HasFactory<\Database\Factories\PlnPrepaidFactory> */
    use HasFactory;
    use HasUlids;
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

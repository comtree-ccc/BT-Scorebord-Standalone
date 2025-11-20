<?php

namespace App\Models\Bt;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Agent extends Model
{
    use HasFactory;

    protected $table = 'bt_scorebord_agent';

    protected $fillable = [
        'name',
        'active'
    ];

    protected $casts = [
        'updated_at'    => 'date:d-m-Y',
        'created_at'    => 'date:d-m-Y',
    ];
}

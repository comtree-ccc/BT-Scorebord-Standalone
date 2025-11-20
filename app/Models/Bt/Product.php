<?php

namespace App\Models\Bt;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $table = 'bt_scorebord_product';

    protected $casts = [
        'updated_at'    => 'date:d-m-Y',
        'created_at'    => 'date:d-m-Y',
    ];    
}

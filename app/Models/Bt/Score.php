<?php

namespace App\Models\Bt;

use App\Models\Bt\Agent;
use App\Models\Bt\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Score extends Model
{
    use HasFactory;

    protected $table = 'bt_score';

    protected $casts = [
        'updated_at'    => 'date:d-m-Y',
        'created_at'    => 'date:d-m-Y',
        'day'           => 'date:Y-m-d',
    ];

    public function Agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    public function Product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}

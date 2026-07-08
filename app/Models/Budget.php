<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    protected $fillable = [
        'category_id',
        'amount',
        'used',
        'fiscal_year'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}

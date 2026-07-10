<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'bypass_role_id'
    ];

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    public function currentBudget(): HasOne
    {
        return $this->hasOne(Budget::class)->where('fiscal_year', now()->year);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
}

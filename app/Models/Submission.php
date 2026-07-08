<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'submission_number',
        'submission_date',
        'amount',
        'description',
        'status',
        'current_approver_role_id'
    ];
}

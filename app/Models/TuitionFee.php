<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TuitionFee extends Model
{
    protected $table = 'tuition_fee';

    protected $fillable = [
        'grade_level',
        'tuition_fee',
        'misc_total',
        'breakdown',
    ];

    protected $casts = [
        'breakdown' => 'array',
    ];
}

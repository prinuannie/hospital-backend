<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Admission extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = [
        'patient_id',
        'patient_name',
        'admission_date',
        'discharge_date',
        'insurance_covered',
        'discharge_summary',
        'receipts',
    ];

    protected $casts = [
        'receipts' => 'array',
        'insurance_covered' => 'boolean',
    ];
}

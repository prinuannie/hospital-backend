<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Report extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'reports';

    protected $fillable = [
        'patient_id',
        'patient_name',
        'report_name',
        'report_type',
        'file',
        'notes',
    ];
}

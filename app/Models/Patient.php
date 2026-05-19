<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;
use MongoDB\Laravel\Eloquent\Model;

class Patient extends Model
{
    protected $connection = 'mongodb';

    /** Business id on the card (e.g. PAT1234), not Mongo _id. */
    public static function findByBusinessPatientId(string $patient_id): ?self
    {
        return static::where('patient_id', $patient_id)->first();
    }

    protected $fillable = [
        'patient_id',
        'name',
        'email',
        'phone',
        'dob',
        'gender',
        'blood_group',
        'address',
        'added_date',
        'patient_card_image',
    ];

    protected $appends = ['patient_card_image_url'];

    protected function patientCardImageUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->patient_card_image
            ? Storage::disk('public')->url($this->patient_card_image)
            : null);
    }
}

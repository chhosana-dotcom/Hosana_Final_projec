<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'Name',
        'DOB',
        'Age',
        'Sex',
        'ContactInfo',
    ];

    protected $casts = [
        'DOB' => 'date',
    ];

    protected $appends = ['PatientID'];

    public function getPatientIDAttribute()
    {
        return 'PAT-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'PatientID');
    }
}

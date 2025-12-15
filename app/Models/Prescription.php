<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'PatientID',
        'PharmacistID',
        'DocterName',
        'PrescriptionDate',
        'Status',
    ];

    protected $casts = [
        'PrescriptionDate' => 'datetime',
    ];

    protected $appends = ['PrescriptionID'];

    public function getPrescriptionIDAttribute()
    {
        return 'PRE-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'PatientID');
    }

    public function pharmacist()
    {
        return $this->belongsTo(Pharmacist::class, 'PharmacistID');
    }

    public function dispenses()
    {
        return $this->hasMany(Dispense::class, 'PrescriptionID');
    }
}

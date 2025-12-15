<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pharmacist extends Model
{
    use HasFactory;

    protected $fillable = [
        'Name',
        'LicenseNumber',
        'ContactInfo',
        'Status',
    ];

    protected $appends = ['PharmacistID'];

    public function getPharmacistIDAttribute()
    {
        return 'PHAR-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'PharmacistID');
    }
}

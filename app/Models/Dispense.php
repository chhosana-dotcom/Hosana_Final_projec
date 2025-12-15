<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dispense extends Model
{
    use HasFactory;

    protected $fillable = [
        'ItemID',
        'PrescriptionID',
        'QuantityDispensed',
        'BatchNumber',
        'ExpiryDate',
        'DispenseDate',
    ];

    protected $casts = [
        'DispenseDate' => 'datetime',
        'ExpiryDate' => 'date',
    ];

    protected $appends = ['DispenseID'];

    public function getDispenseIDAttribute()
    {
        return 'DIS-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'ItemID');
    }

    public function prescription()
    {
        return $this->belongsTo(Prescription::class, 'PrescriptionID');
    }
}

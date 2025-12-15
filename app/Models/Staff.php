<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $fillable = [
        'Name',
        'Department',
        'Position',
        'ContactInfo',
    ];

    protected $appends = ['StaffID'];

    public function getStaffIDAttribute()
    {
        return 'STF-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function issuances()
    {
        return $this->hasMany(Issuance::class, 'StaffID');
    }

    public function requisitions()
    {
        return $this->hasMany(Requisition::class, 'StaffID');
    }

    public function acknowledgments()
    {
        return $this->hasMany(Acknowledgment::class, 'StaffID');
    }
}

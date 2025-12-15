<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Acknowledgment extends Model
{
    use HasFactory;

    protected $fillable = [
        'RequisitionID',
        'StaffID',
        'AcknowledgmentDate',
        'Status',
    ];

    protected $casts = [
        'AcknowledgmentDate' => 'datetime',
    ];

    protected $appends = ['AcknowledgmentID'];

    public function getAcknowledgmentIDAttribute()
    {
        return 'ACK-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function requisition()
    {
        return $this->belongsTo(Requisition::class, 'RequisitionID');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'StaffID');
    }
}

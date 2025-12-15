<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Requisition extends Model
{
    use HasFactory;

    protected $fillable = [
        'StaffID',
        'ItemID',
        'QuantityRequested',
        'RequestedDate',
    ];

    protected $casts = [
        'RequestedDate' => 'datetime',
    ];

    protected $appends = ['RequisitionID'];

    public function getRequisitionIDAttribute()
    {
        return 'REQ-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'StaffID');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'ItemID');
    }

    public function acknowledgment()
    {
        return $this->hasOne(Acknowledgment::class, 'RequisitionID');
    }
}

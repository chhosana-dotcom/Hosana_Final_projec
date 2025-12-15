<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Issuance extends Model
{
    use HasFactory;

    protected $fillable = [
        'ItemID',
        'RecipientType',
        'RecipientID',
        'DateIssued',
        'ReasonOfIssuance',
    ];

    protected $casts = [
        'DateIssued' => 'datetime',
    ];

    protected $appends = ['IssuanceID'];

    public function getIssuanceIDAttribute()
    {
        return 'ISS-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'ItemID');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'RecipientID');
    }
}

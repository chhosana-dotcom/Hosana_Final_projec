<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'ItemID',
        'AdjustmentType',
        'QuantityAdjusted',
        'Reason',
        'DateAdjusted',
    ];

    protected $casts = [
        'DateAdjusted' => 'datetime',
    ];

    protected $appends = ['AdjustmentID'];

    public function getAdjustmentIDAttribute()
    {
        return 'ADJ-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'ItemID');
    }
}

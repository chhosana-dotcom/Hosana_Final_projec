<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'ItemName',
        'Category',
        'Description',
        'Supplier',
        'UnitPrice',
        'InitialQuantity',
        'ExpiryDate',
        'CurrentStock',
        'ReorderLevel',
        'Status',
    ];

    protected $casts = [
        'ExpiryDate' => 'datetime',
        'UnitPrice' => 'decimal:2',
    ];

    protected $appends = ['ItemID'];

    public function getItemIDAttribute()
    {
        return 'ITM-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function requisitions()
    {
        return $this->hasMany(Requisition::class, 'ItemID');
    }

    public function dispenses()
    {
        return $this->hasMany(Dispense::class, 'ItemID');
    }

    public function stockAdjustments()
    {
        return $this->hasMany(StockAdjustment::class, 'ItemID');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemReturn extends Model
{
    use HasFactory;

    protected $table = 'returns';

    protected $fillable = [
        'ItemID',
        'DispenseID',
        'QuantityReturned',
        'Condition',
        'ReturnDate',
    ];

    protected $casts = [
        'ReturnDate' => 'datetime',
    ];

    protected $appends = ['ReturnID'];

    public function getReturnIDAttribute()
    {
        return 'RET-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'ItemID');
    }

    public function dispense()
    {
        return $this->belongsTo(Dispense::class, 'DispenseID');
    }
}

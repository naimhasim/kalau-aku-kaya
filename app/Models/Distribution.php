<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distribution extends Model
{
    protected $fillable = [
        'type', // income, bonus
        'rate', // percentage rate
        'distribution_date',
        'financial_end_date',
        'asset_id',
    ];
    
    protected $dates = [
        'distribution_date',
        'financial_end_date',
    ];
    
    protected $casts = [
        'rate' => 'decimal:2',
    ];
    
    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
    
}

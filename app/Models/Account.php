<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Account extends Model
{
    protected $fillable = [
        'name',
        'principal_value',
        'dividend_value',
        'investment_value',
        'currency',
        'asset_id',
        'user_id',
    ];

    protected $casts = [
        'principal_value' => 'decimal:2',
        'dividend_value' => 'decimal:2',
        'investment_value' => 'decimal:2',
    ];
    
    public function holdings()
    {
        return $this->hasMany(Holding::class);
    }    
    
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

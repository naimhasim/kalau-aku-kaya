<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asset extends Model
{
    protected $fillable = [
        'name',
        'type',
        'amount',
        'user_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];
    
    public function holdings()
    {
        return $this->hasMany(Holding::class);
    }    
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

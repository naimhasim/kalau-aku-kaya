<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'name',
        'type',
    ];

    protected $casts = [
        'type' => 'string',
    ];
    
    public function accounts()
    {
        return $this->hasMany(Account::class);
    }
    
    public function distributions()
    {
        return $this->hasMany(Distribution::class);
    }
    
}

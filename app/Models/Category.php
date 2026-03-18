<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    // This tells Laravel that one category has many celebrities
    public function celebrities(): HasMany
    {
        return $this->hasMany(Celebrity::class);
    }

    
}

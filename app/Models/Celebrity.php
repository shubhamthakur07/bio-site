<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Celebrity extends Model
{
    protected $fillable = ['category_id', 'user_id', 'name', 'slug', 'profession', 'biography', 'birth_date', 'birth_place', 'profile_image', 'is_featured'];

public function category()
{
    return $this->belongsTo(Category::class);
}

public function posts()
{
    return $this->hasMany(Post::class);
}

public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


}

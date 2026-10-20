<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Hidden(['created_at', 'updated_at'])]
#[Fillable(['name', 'url'])]

class Platform extends Model
{
    use HasFactory;

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function movies(): BelongsToMany
    {
        return $this->belongsToMany(Movie::class)
                    ->withPivot('url')
                    ->withTimestamps();
    }
    
}

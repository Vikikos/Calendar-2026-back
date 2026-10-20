<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Hidden(['created_at', 'updated_at'])]
#[Fillable(['title', 'synopsis', 'image_url'])]

class Movie extends Model
{
    use HasFactory;
    
    protected function casts(): array
    {
        return [
            'id' => 'integer',
        ];
    }

    public function platforms(): BelongsToMany
    {
        return $this->belongsToMany(Platform::class)
                    ->withPivot('url') 
                    ->withTimestamps();
    }
    public function viewers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'movie_user')
                    ->withTimestamps();
    }
}

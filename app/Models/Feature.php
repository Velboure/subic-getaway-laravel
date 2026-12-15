<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Feature extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image',
    ];

    public function hotels(): BelongsToMany
    {
        return $this->belongsToMany(Hotel::class)
                    ->withTimestamps();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    protected $fillable = ['title', 'duration', 'description', 'country', 'poster'];

    public function sessions(): HasMany
    {
        return $this->hasMany(MovieSession::class);
    }
}
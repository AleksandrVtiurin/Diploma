<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $fillable = ['movie_session_id', 'seat_id', 'booking_code'];

    public function session(): BelongsTo
    {
        return $this->belongsTo(MovieSession::class, 'movie_session_id');
    }

    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }
}
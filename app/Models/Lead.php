<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    protected $fillable = [
        'type', 'name', 'phone', 'email', 'city',
        'club_id', 'message', 'meta', 'status', 'ip_address',
    ];

    protected function casts(): array
    {
        return ['meta' => 'array'];
    }

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }
}

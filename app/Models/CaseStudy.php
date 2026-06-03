<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseStudy extends Model
{
    protected $table = 'cases';

    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'client_name',
        'result_metric', 'image_before', 'image_after',
        'is_published', 'members_only', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'members_only' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

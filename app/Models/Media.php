<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = ['title', 'type', 'genres', 'score', 'year', 'total_units','thumbnail'];

    protected function casts(): array
    {
        return [
            'genres' => 'array',
            'score'  => 'float',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user')->withTimestamps();
    }

    // Query scope: padanan Library::search() di Modul 3
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn ($q) => $q->where('title', 'like', "%{$keyword}%"));
    }
}

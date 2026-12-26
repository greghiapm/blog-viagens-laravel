<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Tag extends Model
{
    protected $fillable = ['name', 'slug'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }

    /** Recebe "praia, trilha" e devolve os ids, criando as tags que faltarem. */
    public static function idsFromList(?string $list): Collection
    {
        return collect(explode(',', (string) $list))
            ->map(fn ($name) => Str::limit(trim($name), 40, ''))
            ->filter(fn ($name) => Str::slug($name) !== '')
            ->unique(fn ($name) => Str::slug($name))
            ->map(fn ($name) => static::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id)
            ->values();
    }
}

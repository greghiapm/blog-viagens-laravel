<?php

namespace App\Models;

use App\Enums\CommentStatus;
use App\Enums\PostStatus;
use App\Services\ImageStore;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'title', 'slug', 'excerpt', 'body', 'status', 'published_at', 'is_featured',
        'location_name', 'state', 'latitude', 'longitude', 'cover_alt', 'meta_title', 'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'status' => PostStatus::class,
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->orderBy('name');
    }

    public function images(): HasMany
    {
        return $this->hasMany(PostImage::class)->orderBy('position')->orderBy('id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->comments()->where('status', CommentStatus::Approved)->oldest();
    }

    public function views(): HasMany
    {
        return $this->hasMany(PostView::class);
    }

    /** Publicados cuja data já chegou. Data futura funciona como agendamento. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PostStatus::Published)->where('published_at', '<=', now());
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        $like = '%'.addcslashes($term, '%_\\').'%';

        return $query->where(function (Builder $q) use ($like) {
            foreach (['title', 'excerpt', 'body', 'location_name'] as $column) {
                $q->orWhereLike($column, $like);
            }
            $q->orWhereHas('tags', fn (Builder $t) => $t->whereLike('name', $like));
        });
    }

    public function isLive(): bool
    {
        return $this->status === PostStatus::Published && $this->published_at?->isPast();
    }

    public function statusLabel(): string
    {
        return $this->status === PostStatus::Published && $this->published_at?->isFuture()
            ? 'Agendado'
            : $this->status->label();
    }

    public function hasLocation(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public function coverUrl(int|string $size = 960): ?string
    {
        return $this->cover_path ? ImageStore::url($this->cover_path, $size) : null;
    }

    public function readingMinutes(): int
    {
        return max(1, (int) round(count(preg_split('/\s+/u', trim(strip_tags($this->body)))) / 200));
    }

    public function recordView(): void
    {
        PostView::upsert(
            [['post_id' => $this->id, 'viewed_on' => today()->toDateString(), 'views' => 1]],
            ['post_id', 'viewed_on'],
            ['views' => DB::raw('post_views.views + 1')],
        );
    }

    public static function uniqueSlug(string $text, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($text) ?: 'post', 150, '');
        $slug = $base;

        for ($i = 2; static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}

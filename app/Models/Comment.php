<?php

namespace App\Models;

use App\Enums\CommentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use HidesRealEmails;

    protected $fillable = ['name', 'email', 'body'];

    protected $attributes = ['status' => 'pending'];

    protected function casts(): array
    {
        return ['status' => CommentStatus::class];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}

<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function update(User $user, Post $post): bool
    {
        return $user->canEditEverything() || $post->user_id === $user->id;
    }

    public function delete(User $user, Post $post): bool
    {
        return $this->update($user, $post);
    }

    /** Só editores e administradores escolhem o que vai para o destaque da capa. */
    public function feature(User $user): bool
    {
        return $user->canEditEverything();
    }
}

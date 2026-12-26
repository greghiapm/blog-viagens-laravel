<?php

namespace App\Models;

use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HidesRealEmails, Notifiable;

    /** O papel fica fora do preenchimento em massa de propósito. */
    protected $fillable = ['name', 'email', 'password', 'bio'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function isDemo(): bool
    {
        return $this->role === Role::Demo;
    }

    /** A conta de demonstração enxerga o que um administrador enxerga, mas só para leitura. */
    public function canManageSite(): bool
    {
        return in_array($this->role, [Role::Admin, Role::Demo], true);
    }

    public function canEditEverything(): bool
    {
        return $this->canManageSite() || $this->role === Role::Editor;
    }
}

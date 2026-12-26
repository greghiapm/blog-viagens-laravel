<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

/**
 * A conta de demonstração é pública. Ela só enxerga registros com e-mail
 * fictício (@example.com), nunca os dados de quem usou o site de verdade.
 */
trait HidesRealEmails
{
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query->when($user->isDemo(), fn (Builder $q) => $q->where($this->qualifyColumn('email'), 'like', '%@example.com'));
    }
}

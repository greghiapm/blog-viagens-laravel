<?php

namespace App\Enums;

enum CommentStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendentes',
            self::Approved => 'Aprovados',
            self::Rejected => 'Recusados',
        };
    }
}

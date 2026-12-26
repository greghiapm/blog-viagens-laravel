<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Author = 'author';
    case Demo = 'demo';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Editor => 'Editor',
            self::Author => 'Autor',
            self::Demo => 'Visitante da demonstração',
        };
    }

    /** Papéis que podem ser atribuídos pelo painel. */
    public static function assignable(): array
    {
        return [self::Admin, self::Editor, self::Author];
    }
}

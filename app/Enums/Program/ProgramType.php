<?php

namespace App\Enums\Program;

enum ProgramType: string {
    case PRESENCIAL = 'PRESENCIAL';
    case VIRTUAL = 'VIRTUAL';
    case HIBRIDO = 'HIBRIDO';
    public static function toArray(): array {
        return array_column(self::cases(), 'value', 'name');
    }
    public static function values(): array {
        return array_column(self::cases(), 'value');
    }
}

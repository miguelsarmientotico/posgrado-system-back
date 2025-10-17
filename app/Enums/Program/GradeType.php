<?php

namespace App\Enums\Program;

enum GradeType: string {
    case MAESTRIA = 'MAESTRIA';
    case DOCTORADO = 'DOCTORADO';
    public static function toArray(): array {
        return array_column(self::cases(), 'value', 'name');
    }
    public static function values(): array {
        return array_column(self::cases(), 'value');
    }
}

<?php

namespace App\Enums\Process;

enum ProcessState: string {
    case EN_REVISION = 'EN_REVISION';
    case ACTIVO = 'ACTIVO';
    case INACTIVO = 'INACTIVO';
    public static function toArray(): array {
        return array_column(self::cases(), 'value', 'name');
    }
    public static function values(): array {
        return array_column(self::cases(), 'value');
    }
}

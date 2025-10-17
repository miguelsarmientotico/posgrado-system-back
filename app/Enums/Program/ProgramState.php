<?php

namespace App\Enums\Program;

enum ProgramState: string {
    case PENDIENTE = 'PENDIENTE';
    case EN_REVISION = 'EN_REVISION';
    case OBSERVADO = 'OBSERVADO';
    case CORREGIDO = 'CORREGIDO';
    case APROBADO = 'APROBADO';
    case RECHAZADO = 'RECHAZADO';
    case INACTIVO = 'INACTIVO';
    public static function toArray(): array {
        return array_column(self::cases(), 'value', 'name');
    }
    public static function values(): array {
        return array_column(self::cases(), 'value');
    }
}

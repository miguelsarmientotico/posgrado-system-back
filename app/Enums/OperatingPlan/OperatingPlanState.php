<?php

namespace App\Enums\OperatingPlan;

enum OperatingPlanState: string {
    case PENDIENTE = 'PENDIENTE';
    case EN_REVISION = 'EN_REVISION';
    case OBSERVADO = 'OBSERVADO';
    case CORREGIDO = 'CORREGIDO';
    case PRE_APROBADO = 'PRE_APROBADO';
    case APROBADO = 'APROBADO';
    case RECHAZADO = 'RECHAZADO';
    public static function toArray(): array {
        return array_column(self::cases(), 'value', 'name');
    }
    public static function values(): array {
        return array_column(self::cases(), 'value');
    }
}

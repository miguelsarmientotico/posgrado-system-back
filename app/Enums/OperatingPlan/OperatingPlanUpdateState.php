<?php

namespace App\Enums\OperatingPlan;

enum OperatingPlanUpdateState: string {
    case ACTIVO = 'ACTIVO';
    case INACTIVO = 'INACTIVO';
    public static function toArray(): array {
        return array_column(self::cases(), 'value', 'name');
    }
    public static function values(): array {
        return array_column(self::cases(), 'value');
    }
}

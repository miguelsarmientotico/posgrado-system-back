<?php

namespace App\Enums\User;

enum Role: string {
    case SUPERADMIN = 'Superadmin';
    case ESCUELA_ADMIN = 'EscuelaAdmin';
    case ESCUELA_USER = 'EscuelaUser';
    case UNIDAD_ADMIN = 'UnidadAdmin';
    case UNIDAD_USER = 'UnidadUser';
    case DOCENTE = 'Docente';
    case ALUMNO = 'Alumno';
    case INVITADO = 'Invitado';
    public static function toArray(): array {
        return array_column(self::cases(), 'value', 'name');
    }
    public static function values(): array {
        return array_column(self::cases(), 'value');
    }
}

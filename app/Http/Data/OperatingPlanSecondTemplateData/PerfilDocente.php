<?php

namespace App\Http\Data\OperatingPlanSecondTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    Required,
    Size,
    Min,
    Max,
    Regex,
    In
};

class PerfilDocente extends Data
{
    public function __construct(
        #[Required, StringType, Size(5, 100)]
        public readonly string $nombre,

        #[Required, StringType, Size(10, 500)]
        public readonly string $perfil,

        #[Required, StringType, In(['tiempo_completo', 'medio_tiempo', 'parcial', 'contratado'])]
        public readonly string $tipo
    ) {}

    public static function rules(): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'min:5',      // Mínimo 5 caracteres
                'max:100',    // Máximo 100 caracteres
                'regex:/^[\p{L}\s\.]+$/u' // Solo letras, espacios y puntos
            ],
            'perfil' => [
                'required',
                'string',
                'min:10',     // Mínimo 10 caracteres
                'max:500',    // Máximo 500 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido con caracteres unicode
            ],
            'tipo' => [
                'required',
                'string',
                'in:tiempo_completo,medio_tiempo,parcial,contratado' // Tipos permitidos
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Nombre
            'nombre.required' => 'El nombre del docente es obligatorio',
            'nombre.min' => 'El nombre debe tener al menos 5 caracteres',
            'nombre.max' => 'El nombre no puede exceder 100 caracteres',
            'nombre.regex' => 'El nombre solo puede contener letras, espacios y puntos',

            // Perfil
            'perfil.required' => 'El perfil del docente es obligatorio',
            'perfil.min' => 'El perfil debe tener al menos 10 caracteres',
            'perfil.max' => 'El perfil no puede exceder 500 caracteres',
            'perfil.regex' => 'El perfil contiene caracteres no permitidos',

            // Tipo
            'tipo.required' => 'El tipo de contrato es obligatorio',
            'tipo.in' => 'El tipo de contrato debe ser: tiempo_completo, medio_tiempo, parcial o contratado'
        ];
    }

    public static function example(): array
    {
        return [
            'nombre' => 'Dr. Carlos Manuel Rodríguez Pérez',
            'perfil' => 'Doctor en Ciencias de la Computación con especialización en Inteligencia Artificial. 10 años de experiencia en investigación y publicaciones en revistas indexadas. Experto en machine learning y procesamiento de lenguaje natural.',
            'tipo' => 'tiempo_completo'
        ];
    }
}

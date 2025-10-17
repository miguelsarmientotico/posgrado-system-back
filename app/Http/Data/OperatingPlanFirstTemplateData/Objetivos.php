<?php

namespace App\Http\Data\OperatingPlanFirstTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    ArrayType,
    Required,
    Min,
    Max,
    Size
};

class Objetivos extends Data
{
    public function __construct(
        #[Required, ArrayType, Min(1), Max(10)]
        public readonly array $objetivos_generales,

        #[Required, ArrayType, Min(1), Max(15)]
        public readonly array $objetivos_especificos
    ) {}

    public static function rules(): array
    {
        return [
            'objetivos_generales' => [
                'required',
                'array',
                'min:1',     // Mínimo 1 objetivo general
                'max:10'     // Máximo 10 objetivos generales
            ],
            'objetivos_generales.*' => [
                'required',
                'string',
                'min:1',    // Mínimo 10 caracteres por objetivo
                'max:200',   // Máximo 200 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido con caracteres unicode
            ],

            'objetivos_especificos' => [
                'required',
                'array',
                'min:1',     // Mínimo 1 objetivo específico
                'max:15'     // Máximo 15 objetivos específicos
            ],
            'objetivos_especificos.*' => [
                'required',
                'string',
                'min:1',    // Mínimo 10 caracteres por objetivo
                'max:200',   // Máximo 200 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido con caracteres unicode
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Objetivos generales
            'objetivos_generales.required' => 'Los objetivos generales son obligatorios',
            'objetivos_generales.min' => 'Debe haber al menos 1 objetivo general',
            'objetivos_generales.max' => 'No puede haber más de 10 objetivos generales',
            'objetivos_generales.*.required' => 'Cada objetivo general es obligatorio',
            'objetivos_generales.*.min' => 'Cada objetivo general debe tener al menos 10 caracteres',
            'objetivos_generales.*.max' => 'Cada objetivo general no puede exceder 200 caracteres',
            'objetivos_generales.*.regex' => 'Cada objetivo general contiene caracteres no permitidos',

            // Objetivos específicos
            'objetivos_especificos.required' => 'Los objetivos específicos son obligatorios',
            'objetivos_especificos.min' => 'Debe haber al menos 1 objetivo específico',
            'objetivos_especificos.max' => 'No puede haber más de 15 objetivos específicos',
            'objetivos_especificos.*.required' => 'Cada objetivo específico es obligatorio',
            'objetivos_especificos.*.min' => 'Cada objetivo específico debe tener al menos 10 caracteres',
            'objetivos_especificos.*.max' => 'Cada objetivo específico no puede exceder 200 caracteres',
            'objetivos_especificos.*.regex' => 'Cada objetivo específico contiene caracteres no permitidos'
        ];
    }

    public static function example(): array
    {
        return [
            'objetivos_generales' => [
                'Fortalecer la calidad académica mediante la implementación de programas de actualización docente',
                'Promover la investigación científica y tecnológica en todas las áreas del conocimiento',
                'Ampliar la cobertura educativa con equidad e inclusión social'
            ],
            'objetivos_especificos' => [
                'Capacitar al 100% del cuerpo docente en metodologías activas de enseñanza para 2025',
                'Incrementar en un 30% las publicaciones indexadas en revistas científicas internacionales',
                'Implementar 5 nuevos programas de becas para estudiantes de bajos recursos económicos',
                'Desarrollar 10 proyectos de investigación aplicada con impacto en la comunidad'
            ]
        ];
    }
}

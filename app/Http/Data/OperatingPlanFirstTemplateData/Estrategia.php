<?php

namespace App\Http\Data\OperatingPlanFirstTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    ArrayType,
    Required,
    Min,
    Max,
    Size
};

class Estrategia extends Data
{
    public function __construct(
        #[Required, StringType, Size(10, 500)]
        public readonly string $estrategia,

        #[Required, ArrayType, Min(1), Max(10)]
        public readonly array $instrumentos
    ) {}

    public static function rules(): array
    {
        return [
            'estrategia' => [
                'required',
                'string',
                'min:10',    // Mínimo 10 caracteres
                'max:500',   // Máximo 500 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido con caracteres unicode
            ],
            'instrumentos' => [
                'required',
                'array',
                'min:1',     // Mínimo 1 instrumento
                'max:10'     // Máximo 10 instrumentos
            ],
            'instrumentos.*' => [
                'required',
                'string',
                'min:5',     // Mínimo 5 caracteres por instrumento
                'max:200',   // Máximo 200 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Estrategia
            'estrategia.required' => 'La estrategia es obligatoria',
            'estrategia.min' => 'La estrategia debe tener al menos 10 caracteres',
            'estrategia.max' => 'La estrategia no puede exceder 500 caracteres',
            'estrategia.regex' => 'La estrategia contiene caracteres no permitidos',

            // Instrumentos
            'instrumentos.required' => 'Los instrumentos son obligatorios',
            'instrumentos.min' => 'Debe haber al menos 1 instrumento',
            'instrumentos.max' => 'No puede haber más de 10 instrumentos',
            'instrumentos.*.required' => 'Cada instrumento es obligatorio',
            'instrumentos.*.min' => 'Cada instrumento debe tener al menos 5 caracteres',
            'instrumentos.*.max' => 'Cada instrumento no puede exceder 200 caracteres',
            'instrumentos.*.regex' => 'Cada instrumento contiene caracteres no permitidos'
        ];
    }

    public static function example(): array
    {
        return [
            'estrategia' => 'Implementar un sistema de gestión de calidad para mejorar los procesos académicos y administrativos de la facultad',
            'instrumentos' => [
                'Manual de procedimientos y protocolos',
                'Sistema de indicadores de gestión',
                'Planes de mejora continua',
                'Capacitaciones al personal'
            ]
        ];
    }
}

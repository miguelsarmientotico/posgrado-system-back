<?php

namespace App\Http\Data\OperatingPlanFirstTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    ArrayType,
    IntegerType,
    Required,
    Min,
    Max,
    Size
};

class AsignaturaWithCompetencias extends Data
{
    public function __construct(
        #[Required, IntegerType, Min(1), Max(12)]
        public readonly int $semestre,

        #[Required, StringType, Size(1, 200)]
        public readonly string $nombre,

        #[Required, ArrayType]
        public readonly array $competencias
    ) {}

    public static function rules(): array
    {
        return [
            'semestre' => [
                'required',
                'integer',
                'min:1', // Semestre mínimo
                'max:12' // Semestre máximo
            ],
            'nombre' => [
                'required',
                'string',
                'min:1',
                'max:200' // Nombre de asignatura
            ],
            'competencias' => [
                'required',
                'array',
                'min:1', // Mínimo 1 competencia
                'max:20' // Máximo 20 competencias
            ],
        ];
    }

    public static function messages(): array
    {
        return [
            'semestre.required' => 'El semestre es obligatorio',
            'semestre.min' => 'El semestre mínimo es 1',
            'semestre.max' => 'El semestre máximo es 12',

            'nombre.required' => 'El nombre de la asignatura es obligatorio',
            'nombre.min' => 'El nombre debe tener al menos 5 caracteres',
            'nombre.max' => 'El nombre no puede exceder 200 caracteres',

            'competencias.required' => 'Las competencias son obligatorias',
            'competencias.min' => 'Debe haber al menos 1 competencia',
            'competencias.max' => 'No puede haber más de 20 competencias',
        ];
    }

    public static function example(): array
    {
        return [
            'semestre' => 5,
            'nombre' => 'Desarrollo de Aplicaciones Web',
            'competencias' => [
                'abc',
                'def'
            ]
        ];
    }
}

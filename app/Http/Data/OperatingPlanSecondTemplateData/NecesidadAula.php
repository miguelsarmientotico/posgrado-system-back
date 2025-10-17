<?php

namespace App\Http\Data\OperatingPlanSecondTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    Required,
    Size,
    ArrayType,
    Min,
    Max,
    Regex
};

class NecesidadAula extends Data
{
    public function __construct(
        #[Required, StringType, Size(5, 200)]
        public readonly string $concepto,

        /** @var Necesidad[] */
        #[Required, ArrayType, Min(1), Max(10)]
        public readonly array $necesidades
    ) {}

    public static function rules(): array
    {
        return [
            'concepto' => [
                'required',
                'string',
                'min:5',      // Mínimo 5 caracteres
                'max:200',    // Máximo 200 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido con caracteres unicode
            ],
            'necesidades' => [
                'required',
                'array',
                'min:1',      // Mínimo 1 necesidad
                'max:10'      // Máximo 10 necesidades
            ],
            'necesidades.*.anio' => [
                'required',
                'string',
                'size:4',
                'regex:/^\d{4}$/',
                function ($attribute, $value, $fail) {
                    $year = (int) $value;
                    if ($year < 2000 || $year > 2100) {
                        $fail('El año debe estar entre 2000 y 2100');
                    }
                }
            ],
            'necesidades.*.semestre' => [
                'required',
                'string',
                'in:1,2'
            ],
            'necesidades.*.cantidad' => [
                'required',
                'integer',
                'min:0',
                'max:9999'
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Concepto
            'concepto.required' => 'El concepto es obligatorio',
            'concepto.min' => 'El concepto debe tener al menos 5 caracteres',
            'concepto.max' => 'El concepto no puede exceder 200 caracteres',
            'concepto.regex' => 'El concepto contiene caracteres no permitidos',

            // Necesidades
            'necesidades.required' => 'Las necesidades son obligatorias',
            'necesidades.min' => 'Debe haber al menos 1 necesidad',
            'necesidades.max' => 'No puede haber más de 10 necesidades',

            // Mensajes para las necesidades anidadas
            'necesidades.*.anio.required' => 'El año de la necesidad es obligatorio',
            'necesidades.*.semestre.required' => 'El semestre de la necesidad es obligatorio',
            'necesidades.*.cantidad.required' => 'La cantidad de la necesidad es obligatoria'
        ];
    }

    public static function example(): array
    {
        return [
            'concepto' => 'Aulas para prácticas de laboratorio',
            'necesidades' => [
                [
                    'anio' => '2024',
                    'semestre' => '1',
                    'cantidad' => 15
                ],
                [
                    'anio' => '2024',
                    'semestre' => '2',
                    'cantidad' => 18
                ]
            ]
        ];
    }
}

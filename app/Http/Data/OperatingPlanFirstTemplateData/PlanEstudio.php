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
    Size,
    Regex,
    In
};

class PlanEstudio extends Data
{
    public function __construct(
        #[Required, StringType, Size(2, 20), Regex('/^[A-Z0-9_-]+$/')]
        public readonly string $codigo,

        #[Required, StringType, Size(5, 200)]
        public readonly string $asignatura_nombre,

        #[Required, ArrayType, Max(5)]
        public readonly array $prerequisitos,

        #[Required, StringType, In(['obligatoria', 'electiva', 'taller', 'laboratorio', 'seminario'])]
        public readonly string $asignatura_tipo,

        #[Required, IntegerType, Min(1), Max(10)]
        public readonly int $creditos,

        #[Required, IntegerType, Min(1), Max(200)]
        public readonly int $total_hrs,

        #[Required, IntegerType, Min(0), Max(200)]
        public readonly int $presencial_hrs,

        #[Required, IntegerType, Min(0), Max(200)]
        public readonly int $virtual_hrs
    ) {}

    public static function rules(): array
    {
        return [
            'codigo' => [
                'required',
                'string',
                'min:2',      // Mínimo 2 caracteres
                'max:20',     // Máximo 20 caracteres
                'regex:/^[A-Z0-9_-]+$/' // Código en mayúsculas, números, guiones y underscores
            ],
            'asignatura_nombre' => [
                'required',
                'string',
                'min:5',      // Mínimo 5 caracteres
                'max:200'     // Máximo 200 caracteres
            ],
            'prerequisitos' => [
                'required',
                'array',
                'max:5'       // Máximo 5 prerrequisitos
            ],
            'prerequisitos.*' => [
                'required',
                'string',
                'min:2',      // Mínimo 2 caracteres por prerrequisito
                'max:20',     // Máximo 20 caracteres
                'regex:/^[A-Z0-9_-]+$/' // Mismo formato que código
            ],
            'asignatura_tipo' => [
                'required',
                'string',
                'in:obligatoria,electiva,taller,laboratorio,seminario' // Valores permitidos
            ],
            'creditos' => [
                'required',
                'integer',
                'min:1',      // Mínimo 1 crédito
                'max:10'      // Máximo 10 créditos
            ],
            'total_hrs' => [
                'required',
                'integer',
                'min:1',      // Mínimo 1 hora
                'max:200'     // Máximo 200 horas
            ],
            'presencial_hrs' => [
                'required',
                'integer',
                'min:0',      // Mínimo 0 horas
                'max:200'     // Máximo 200 horas
            ],
            'virtual_hrs' => [
                'required',
                'integer',
                'min:0',      // Mínimo 0 horas
                'max:200'     // Máximo 200 horas
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Código
            'codigo.required' => 'El código de la asignatura es obligatorio',
            'codigo.min' => 'El código debe tener al menos 2 caracteres',
            'codigo.max' => 'El código no puede exceder 20 caracteres',
            'codigo.regex' => 'El código solo puede contener letras mayúsculas, números, guiones y underscores',

            // Nombre de asignatura
            'asignatura_nombre.required' => 'El nombre de la asignatura es obligatorio',
            'asignatura_nombre.min' => 'El nombre debe tener al menos 5 caracteres',
            'asignatura_nombre.max' => 'El nombre no puede exceder 200 caracteres',

            // Prerrequisitos
            'prerequisitos.required' => 'Los prerrequisitos son obligatorios (puede ser array vacío)',
            'prerequisitos.max' => 'No puede haber más de 5 prerrequisitos',
            'prerequisitos.*.required' => 'Cada prerrequisito es obligatorio',
            'prerequisitos.*.min' => 'Cada prerrequisito debe tener al menos 2 caracteres',
            'prerequisitos.*.max' => 'Cada prerrequisito no puede exceder 20 caracteres',
            'prerequisitos.*.regex' => 'Cada prerrequisito solo puede contener letras mayúsculas, números, guiones y underscores',

            // Tipo de asignatura
            'asignatura_tipo.required' => 'El tipo de asignatura es obligatorio',
            'asignatura_tipo.in' => 'El tipo de asignatura debe ser: obligatoria, electiva, taller, laboratorio o seminario',

            // Créditos
            'creditos.required' => 'Los créditos son obligatorios',
            'creditos.min' => 'Los créditos no pueden ser menores a 1',
            'creditos.max' => 'Los créditos no pueden exceder 10',

            // Horas
            'total_hrs.required' => 'El total de horas es obligatorio',
            'total_hrs.min' => 'El total de horas no puede ser menor a 1',
            'total_hrs.max' => 'El total de horas no puede exceder 200',

            'presencial_hrs.required' => 'Las horas presenciales son obligatorias',
            'presencial_hrs.min' => 'Las horas presenciales no pueden ser negativas',
            'presencial_hrs.max' => 'Las horas presenciales no pueden exceder 200',

            'virtual_hrs.required' => 'Las horas virtuales son obligatorias',
            'virtual_hrs.min' => 'Las horas virtuales no pueden ser negativas',
            'virtual_hrs.max' => 'Las horas virtuales no pueden exceder 200'
        ];
    }

    public static function example(): array
    {
        return [
            'codigo' => 'MAT-101',
            'asignatura_nombre' => 'Matemáticas Básicas',
            'prerequisitos' => [],
            'asignatura_tipo' => 'obligatoria',
            'creditos' => 4,
            'total_hrs' => 64,
            'presencial_hrs' => 48,
            'virtual_hrs' => 16
        ];
    }
}

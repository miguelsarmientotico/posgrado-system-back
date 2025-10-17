<?php

namespace App\Http\Data\OperatingPlanFirstTemplateData;

use App\Http\Data\Transformers\EndOfDayTramsform;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    IntegerType,
    Date,
    AfterOrEqual,
    After,
    Required,
    Size,
    Min,
    Max,
    Regex
};
use Carbon\Carbon;
use DateTime;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;

class Estudio extends Data
{
    public function __construct(
        #[Required, StringType, Size(2, 20), Regex('/^[A-Z0-9_-]+$/')]
        public readonly string $codigo_asignatura,

        #[Required, StringType, Size(5, 200)]
        public readonly string $nombre_asignatura,

        #[Required, IntegerType, Min(1), Max(12)]
        public readonly int $semestre_asignatura,

        #[Required, StringType, Size(5, 100)]
        public readonly string $nombre_docente,

        #[Required]
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d\TH:i:s.v\Z')]
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d\TH:i:s.v\Z')]
        public readonly DateTime $fecha_inicio,

        #[Required]
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d\TH:i:s.v\Z')]
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d\TH:i:s.v\Z')]
        public readonly DateTime $fecha_fin
    ) {}

    public static function rules(): array
    {
        return [
            'codigo_asignatura' => [
                'required',
                'string',
                'min:2',      // Mínimo 2 caracteres
                'max:20',     // Máximo 20 caracteres
                'regex:/^[A-Z0-9_-]+$/' // Código en mayúsculas, números, guiones y underscores
            ],
            'nombre_asignatura' => [
                'required',
                'string',
                'min:5',      // Mínimo 5 caracteres
                'max:200'     // Máximo 200 caracteres
            ],
            'semestre_asignatura' => [
                'required',
                'integer',
                'min:1',      // Semestre mínimo
                'max:12'      // Semestre máximo
            ],
            'nombre_docente' => [
                'required',
                'string',
                'min:5',      // Mínimo 5 caracteres
                'max:100'     // Máximo 100 caracteres
            ],
            'fecha_inicio' => [
                'required',
                'date',
                'after_or_equal:today' // No puede ser en el pasado
            ],
            'fecha_fin' => [
                'required',
                'date',
                'after:fecha_inicio' // Debe ser después de la fecha de inicio
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Código de asignatura
            'codigo_asignatura.required' => 'El código de la asignatura es obligatorio',
            'codigo_asignatura.min' => 'El código debe tener al menos 2 caracteres',
            'codigo_asignatura.max' => 'El código no puede exceder 20 caracteres',
            'codigo_asignatura.regex' => 'El código solo puede contener letras mayúsculas, números, guiones y underscores',

            // Nombre de asignatura
            'nombre_asignatura.required' => 'El nombre de la asignatura es obligatorio',
            'nombre_asignatura.min' => 'El nombre debe tener al menos 5 caracteres',
            'nombre_asignatura.max' => 'El nombre no puede exceder 200 caracteres',

            // Semestre
            'semestre_asignatura.required' => 'El semestre de la asignatura es obligatorio',
            'semestre_asignatura.min' => 'El semestre mínimo es 1',
            'semestre_asignatura.max' => 'El semestre máximo es 12',

            // Nombre del docente
            'nombre_docente.required' => 'El nombre del docente es obligatorio',
            'nombre_docente.min' => 'El nombre del docente debe tener al menos 5 caracteres',
            'nombre_docente.max' => 'El nombre del docente no puede exceder 100 caracteres',

            // Fechas
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria',
            'fecha_inicio.after_or_equal' => 'La fecha de inicio no puede ser en el pasado',
            'fecha_fin.required' => 'La fecha de fin es obligatoria',
            'fecha_fin.after' => 'La fecha de fin debe ser posterior a la fecha de inicio'
        ];
    }

    public static function example(): array
    {
        return [
            'codigo_asignatura' => 'MAT-101',
            'nombre_asignatura' => 'Matemáticas Básicas',
            'semestre_asignatura' => 1,
            'nombre_docente' => 'Dr. Carlos Rodríguez Pérez',
            'fecha_inicio' => Carbon::now()->addWeek()->format('Y-m-d'),
            'fecha_fin' => Carbon::now()->addWeeks(16)->format('Y-m-d')
        ];
    }
}

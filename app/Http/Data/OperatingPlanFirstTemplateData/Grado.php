<?php

namespace App\Http\Data\OperatingPlanFirstTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    Required,
    Size,
};

class Grado extends Data
{
    public function __construct(
        #[Required, StringType, Size(1, 200)]
        public readonly string $denominacion_programa,

        #[Required, StringType, Size(1, 200)]
        public readonly string $denominacion_grado
    ) {}

    public static function rules(): array
    {
        return [
            'denominacion_programa' => [
                'required',
                'string',
                'min:1',      // Mínimo 5 caracteres
                'max:200',    // Máximo 200 caracteres
            ],
            'denominacion_grado' => [
                'required',
                'string',
                'min:1',      // Mínimo 5 caracteres
                'max:200',    // Máximo 200 caracteres
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Denominación del programa
            'denominacion_programa.required' => 'La denominación del programa es obligatoria',
            'denominacion_programa.min' => 'La denominación del programa debe tener al menos 5 caracteres',
            'denominacion_programa.max' => 'La denominación del programa no puede exceder 200 caracteres',
            'denominacion_programa.regex' => 'La denominación del programa contiene caracteres no permitidos',

            // Denominación del grado
            'denominacion_grado.required' => 'La denominación del grado es obligatoria',
            'denominacion_grado.min' => 'La denominación del grado debe tener al menos 5 caracteres',
            'denominacion_grado.max' => 'La denominación del grado no puede exceder 200 caracteres',
            'denominacion_grado.regex' => 'La denominación del grado contiene caracteres no permitidos'
        ];
    }

    public static function example(): array
    {
        return [
            'denominacion_programa' => 'Ingeniería de Sistemas e Informática',
            'denominacion_grado' => 'Bachiller en Ingeniería de Sistemas'
        ];
    }
}

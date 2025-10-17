<?php

namespace App\Http\Data\OperatingPlanFirstTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    Required,
    Size,
    Regex
};

class ProgramaGrado extends Data
{
    public function __construct(
        #[Required, StringType, Size(1, 200)]
        public readonly string $nombre_programa,

        #[Required, StringType, Size(1, 200)]
        public readonly string $denominacion_grado
    ) {}

    public static function rules(): array
    {
        return [
            'nombre_programa' => [
                'required',
                'string',
                'min:1',      // Mínimo 5 caracteres
                'max:200',    // Máximo 200 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido con caracteres unicode
            ],
            'denominacion_grado' => [
                'required',
                'string',
                'min:1',      // Mínimo 5 caracteres
                'max:200',    // Máximo 200 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido con caracteres unicode
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Nombre del programa
            'nombre_programa.required' => 'El nombre del programa es obligatorio',
            'nombre_programa.min' => 'El nombre del programa debe tener al menos 5 caracteres',
            'nombre_programa.max' => 'El nombre del programa no puede exceder 200 caracteres',
            'nombre_programa.regex' => 'El nombre del programa contiene caracteres no permitidos',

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
            'nombre_programa' => 'Ingeniería de Sistemas e Informática',
            'denominacion_grado' => 'Bachiller en Ingeniería de Sistemas'
        ];
    }
}

<?php

namespace App\Http\Data\OperatingPlanFirstTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    Required,
    Size,
    Regex
};

class LineaInvestigacionWithDocente extends Data
{
    public function __construct(
        #[Required, StringType, Size(5, 100)]
        public readonly string $docente_nombre,

        #[Required, StringType, Size(10, 300)]
        public readonly string $perfil_docente,

        #[Required, StringType, Size(10, 200)]
        public readonly string $linea_investigacion
    ) {}

    public static function rules(): array
    {
        return [
            'docente_nombre' => [
                'required',
                'string',
                'min:5',      // Mínimo 5 caracteres
                'max:100',    // Máximo 100 caracteres
                'regex:/^[\p{L}\s\.]+$/u' // Solo letras, espacios y puntos
            ],
            'perfil_docente' => [
                'required',
                'string',
                'min:10',     // Mínimo 10 caracteres
                'max:300',    // Máximo 300 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido con caracteres unicode
            ],
            'linea_investigacion' => [
                'required',
                'string',
                'min:10',     // Mínimo 10 caracteres
                'max:200',    // Máximo 200 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido con caracteres unicode
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Nombre del docente
            'docente_nombre.required' => 'El nombre del docente es obligatorio',
            'docente_nombre.min' => 'El nombre del docente debe tener al menos 5 caracteres',
            'docente_nombre.max' => 'El nombre del docente no puede exceder 100 caracteres',
            'docente_nombre.regex' => 'El nombre del docente solo puede contener letras, espacios y puntos',

            // Perfil del docente
            'perfil_docente.required' => 'El perfil del docente es obligatorio',
            'perfil_docente.min' => 'El perfil del docente debe tener al menos 10 caracteres',
            'perfil_docente.max' => 'El perfil del docente no puede exceder 300 caracteres',
            'perfil_docente.regex' => 'El perfil del docente contiene caracteres no permitidos',

            // Línea de investigación
            'linea_investigacion.required' => 'La línea de investigación es obligatoria',
            'linea_investigacion.min' => 'La línea de investigación debe tener al menos 10 caracteres',
            'linea_investigacion.max' => 'La línea de investigación no puede exceder 200 caracteres',
            'linea_investigacion.regex' => 'La línea de investigación contiene caracteres no permitidos'
        ];
    }

    public static function example(): array
    {
        return [
            'docente_nombre' => 'Dr. Carlos Manuel Rodríguez Pérez',
            'perfil_docente' => 'Doctor en Ciencias de la Computación con especialización en Inteligencia Artificial. 10 años de experiencia en investigación y publicaciones en revistas indexadas.',
            'linea_investigacion' => 'Inteligencia Artificial aplicada al procesamiento de lenguaje natural y machine learning para análisis de datos educativos'
        ];
    }
}

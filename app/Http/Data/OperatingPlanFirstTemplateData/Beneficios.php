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

class Beneficios extends Data
{
    public function __construct(
        #[Required, ArrayType]
        public readonly array $personal,

        #[Required, ArrayType]
        public readonly array $laboral,

        #[Required, ArrayType]
        public readonly array $formacion_docente
    ) {}

    public static function rules(): array
    {
        return [
            'personal' => [
                'required',
                'array',
                'min:1',    // Mínimo 1 beneficio personal
                'max:15'    // Máximo 15 beneficios personales
            ],
            'personal.*' => [
                'required',
                'string',
                'min:1',   // Mínimo 10 caracteres por beneficio
                'max:300',  // Máximo 300 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Solo texto válido
            ],

            'laboral' => [
                'required',
                'array',
                'min:1',
                'max:15'
            ],
            'laboral.*' => [
                'required',
                'string',
                'min:1',
                'max:300',
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u'
            ],

            'formacion_docente' => [
                'required',
                'array',
                'min:1',
                'max:15'
            ],
            'formacion_docente.*' => [
                'required',
                'string',
                'min:1',
                'max:300',
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u'
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Beneficios personales
            'personal.required' => 'Los beneficios personales son obligatorios',
            'personal.min' => 'Debe haber al menos 1 beneficio personal',
            'personal.max' => 'No puede haber más de 15 beneficios personales',
            'personal.*.required' => 'Cada beneficio personal es obligatorio',
            'personal.*.min' => 'Cada beneficio personal debe tener al menos 10 caracteres',
            'personal.*.max' => 'Cada beneficio personal no puede exceder 300 caracteres',
            'personal.*.regex' => 'Cada beneficio personal contiene caracteres no permitidos',

            // Beneficios laborales
            'laboral.required' => 'Los beneficios laborales son obligatorios',
            'laboral.min' => 'Debe haber al menos 1 beneficio laboral',
            'laboral.max' => 'No puede haber más de 15 beneficios laborales',
            'laboral.*.required' => 'Cada beneficio laboral es obligatorio',
            'laboral.*.min' => 'Cada beneficio laboral debe tener al menos 10 caracteres',
            'laboral.*.max' => 'Cada beneficio laboral no puede exceder 300 caracteres',
            'laboral.*.regex' => 'Cada beneficio laboral contiene caracteres no permitidos',

            // Formación docente
            'formacion_docente.required' => 'Los beneficios de formación docente son obligatorios',
            'formacion_docente.min' => 'Debe haber al menos 1 beneficio de formación docente',
            'formacion_docente.max' => 'No puede haber más de 15 beneficios de formación docente',
            'formacion_docente.*.required' => 'Cada beneficio de formación docente es obligatorio',
            'formacion_docente.*.min' => 'Cada beneficio de formación docente debe tener al menos 10 caracteres',
            'formacion_docente.*.max' => 'Cada beneficio de formación docente no puede exceder 300 caracteres',
            'formacion_docente.*.regex' => 'Cada beneficio de formación docente contiene caracteres no permitidos'
        ];
    }

    public static function example(): array
    {
        return [
            'personal' => [
                'Acceso a seguro médico integral para el empleado y su familia',
                'Programa de bienestar y salud mental con sesiones de terapia',
                'Bonos de alimentación y transporte mensuales'
            ],
            'laboral' => [
                'Horarios flexibles y posibilidad de trabajo híbrido',
                'Plan de carrera con oportunidades de crecimiento profesional',
                'Capacitaciones constantes y certificaciones pagadas'
            ],
            'formacion_docente' => [
                'Participación en congresos y seminarios académicos nacionales',
                'Becas para estudios de posgrado y especializaciones',
                'Tiempo remunerado para investigación y desarrollo académico'
            ]
        ];
    }
}

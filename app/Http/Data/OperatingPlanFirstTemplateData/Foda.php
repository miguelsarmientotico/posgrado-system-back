<?php

namespace App\Http\Data\OperatingPlanFirstTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    ArrayType,
    Max,
    Min,
    Sometimes,
};

class Foda extends Data
{
    public function __construct(
        #[Sometimes, ArrayType, Min(1), Max(20)]
        public readonly array $fortalezas,

        #[Sometimes, ArrayType, Min(1), Max(20)]
        public readonly array $oportunidades,

        #[Sometimes, ArrayType, Min(1), Max(20)]
        public readonly array $debilidades,

        #[Sometimes, ArrayType, Min(1), Max(20)]
        public readonly array $amenazas
    ) {}
     public static function rules(): array
    {
        return [
            'fortalezas' => [
                'required',
                'array',
                'min:1',    // Mínimo 1 fortaleza
                'max:20'    // Máximo 20 fortalezas
            ],
            'fortalezas.*' => [
                'required',
                'string',
                'min:1',   // Mínimo 10 caracteres por fortaleza
                'max:500',  // Máximo 500 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Solo texto válido
            ],

            'oportunidades' => [
                'required',
                'array',
                'min:1',
                'max:20'
            ],
            'oportunidades.*' => [
                'required',
                'string',
                'min:1',
                'max:500',
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u'
            ],

            'debilidades' => [
                'required',
                'array',
                'min:1',
                'max:20'
            ],
            'debilidades.*' => [
                'required',
                'string',
                'min:1',
                'max:500',
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u'
            ],

            'amenazas' => [
                'required',
                'array',
                'min:1',
                'max:20'
            ],
            'amenazas.*' => [
                'required',
                'string',
                'min:1',
                'max:500',
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u'
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Fortalezas
            'fortalezas.required' => 'Las fortalezas son obligatorias',
            'fortalezas.min' => 'Debe haber al menos 1 fortaleza',
            'fortalezas.max' => 'No puede haber más de 20 fortalezas',
            'fortalezas.*.required' => 'Cada fortaleza es obligatoria',
            'fortalezas.*.min' => 'Cada fortaleza debe tener al menos 10 caracteres',
            'fortalezas.*.max' => 'Cada fortaleza no puede exceder 500 caracteres',
            'fortalezas.*.regex' => 'Cada fortaleza contiene caracteres no permitidos',

            // Oportunidades
            'oportunidades.required' => 'Las oportunidades son obligatorias',
            'oportunidades.min' => 'Debe haber al menos 1 oportunidad',
            'oportunidades.max' => 'No puede haber más de 20 oportunidades',
            'oportunidades.*.required' => 'Cada oportunidad es obligatoria',
            'oportunidades.*.min' => 'Cada oportunidad debe tener al menos 10 caracteres',
            'oportunidades.*.max' => 'Cada oportunidad no puede exceder 500 caracteres',
            'oportunidades.*.regex' => 'Cada oportunidad contiene caracteres no permitidos',

            // Debilidades
            'debilidades.required' => 'Las debilidades son obligatorias',
            'debilidades.min' => 'Debe haber al menos 1 debilidad',
            'debilidades.max' => 'No puede haber más de 20 debilidades',
            'debilidades.*.required' => 'Cada debilidad es obligatoria',
            'debilidades.*.min' => 'Cada debilidad debe tener al menos 10 caracteres',
            'debilidades.*.max' => 'Cada debilidad no puede exceder 500 caracteres',
            'debilidades.*.regex' => 'Cada debilidad contiene caracteres no permitidos',

            // Amenazas
            'amenazas.required' => 'Las amenazas son obligatorias',
            'amenazas.min' => 'Debe haber al menos 1 amenaza',
            'amenazas.max' => 'No puede haber más de 20 amenazas',
            'amenazas.*.required' => 'Cada amenaza es obligatoria',
            'amenazas.*.min' => 'Cada amenaza debe tener al menos 10 caracteres',
            'amenazas.*.max' => 'Cada amenaza no puede exceder 500 caracteres',
            'amenazas.*.regex' => 'Cada amenaza contiene caracteres no permitidos'
        ];
    }

    public static function example(): array
    {
        return [
            'fortalezas' => [
                'Equipo técnico altamente capacitado y con experiencia en el sector',
                'Infraestructura tecnológica moderna y escalable',
                'Buena reputación en el mercado y cartera de clientes leales'
            ],
            'oportunidades' => [
                'Crecimiento del mercado y mayor demanda de servicios digitales',
                'Alianzas estratégicas con empresas complementarias',
                'Expansión a nuevos mercados internacionales'
            ],
            'debilidades' => [
                'Falta de diversificación en las fuentes de ingreso',
                'Procesos internos que necesitan optimización',
                'Dependencia de pocos proveedores críticos'
            ],
            'amenazas' => [
                'Aparición de nuevos competidores con precios más agresivos',
                'Cambios regulatorios que podrían afectar el modelo de negocio',
                'Inestabilidad económica global y fluctuaciones cambiarias'
            ]
        ];
    }
}

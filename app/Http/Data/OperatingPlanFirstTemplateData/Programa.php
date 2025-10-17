<?php

namespace App\Http\Data\OperatingPlanFirstTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    Required,
    Size,
    Regex,
    Sometimes
};

class Programa extends Data
{
    public function __construct(
        #[Sometimes, StringType]
        public readonly ?string $codigo,

        #[Sometimes, StringType]
        public readonly ?string $nombre,

        #[Sometimes, StringType]
        public readonly ?string $facultad,

        #[Sometimes, StringType]
        public readonly ?string $local,
    ) {}

    public static function messages(): array
    {
        return [
            // Código
            'codigo.required' => 'El código del programa es obligatorio',
            'codigo.min' => 'El código debe tener al menos 2 caracteres',
            'codigo.max' => 'El código no puede exceder 20 caracteres',
            'codigo.regex' => 'El código solo puede contener letras mayúsculas, números, guiones y underscores',

            // Nombre
            'nombre.required' => 'El nombre del programa es obligatorio',
            'nombre.min' => 'El nombre debe tener al menos 5 caracteres',
            'nombre.max' => 'El nombre no puede exceder 200 caracteres',

            // Facultad
            'facultad.required' => 'La facultad es obligatoria',
            'facultad.min' => 'La facultad debe tener al menos 3 caracteres',
            'facultad.max' => 'La facultad no puede exceder 100 caracteres',

            // Local
            'local.required' => 'El local es obligatorio',
            'local.min' => 'El local debe tener al menos 3 caracteres',
            'local.max' => 'El local no puede exceder 100 caracteres'
        ];
    }

    public static function example(): array
    {
        return [
            'codigo' => 'ING-SIS-2024',
            'nombre' => 'Ingeniería de Sistemas e Informática',
            'facultad' => 'Facultad de Ingeniería y Arquitectura',
            'local' => 'Campus Principal - Edificio A'
        ];
    }
}

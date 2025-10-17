<?php

namespace App\Http\Data;

use App\Http\Data\OperatingPlanSecondTemplateData\Ambiente;
use App\Http\Data\OperatingPlanSecondTemplateData\AmbienteDestinado;
use App\Http\Data\OperatingPlanSecondTemplateData\Caja;
use App\Http\Data\OperatingPlanSecondTemplateData\DistribucionIngreso;
use App\Http\Data\OperatingPlanSecondTemplateData\EstudianteSemestre;
use App\Http\Data\OperatingPlanSecondTemplateData\FlujoEgreso;
use App\Http\Data\OperatingPlanSecondTemplateData\FlujoIngreso;
use App\Http\Data\OperatingPlanSecondTemplateData\NecesidadAula;
use App\Http\Data\OperatingPlanSecondTemplateData\PerfilDocente;
use App\Http\Data\OperatingPlanSecondTemplateData\RatioSemestre;
use App\Http\Data\OperatingPlanSecondTemplateData\Requerimiento;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    ArrayType,
    Prohibited,
    Sometimes,
    StringType,
};

class OperatingPlanSecondTemplateData extends Data
{
    public function __construct(
        #[Sometimes, StringType]
        public readonly ?string $section_1_text,

        #[Sometimes, StringType]
        public readonly ?string $section_2_text,

        #[Sometimes, StringType]
        public readonly ?string $section_3_text,

        #[Sometimes, StringType]
        public readonly ?string $section_4_1_text,

        #[Sometimes, StringType]
        public readonly ?string $section_4_2_text,

        /** @var EstudianteSemestre[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_4_2_estudiantes_semestre,

        /** @var FlujoIngreso[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_4_2_flujo_ingresos,

        /** @var FlujoEgreso[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_4_2_flujo_egresos,

        /** @var Caja[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_4_2_flujo_caja,

        /** @var DistribucionIngreso[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_4_2_distribucion_ingresos,

        /** @var NecesidadAula[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_5_necesidades_aula,

        /** @var RatioSemestre[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_5_ratio_estudiantes,

        /** @var Ambiente[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_5_ambientes,

        /** @var AmbienteDestinado[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_5_ambientes_destinados,

        /** @var PerfilDocente[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_6_listado_docentes,

        /** @var Requerimiento[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_6_requerimientos,

        #[Prohibited]
        public readonly ?string $section_1_code_latex,
        #[Prohibited]
        public readonly ?string $section_1_guide,
        #[Prohibited]
        public readonly ?string $section_1_title,
        #[Prohibited]
        public readonly ?string $section_2_code_latex,
        #[Prohibited]
        public readonly ?string $section_2_guide,
        #[Prohibited]
        public readonly ?string $section_2_title,
        #[Prohibited]
        public readonly ?string $section_3_code_latex,
        #[Prohibited]
        public readonly ?string $section_3_guide,
        #[Prohibited]
        public readonly ?string $section_3_title,
        #[Prohibited]
        public readonly ?string $section_4_code_latex,
        #[Prohibited]
        public readonly ?string $section_4_title,
        #[Prohibited]
        public readonly ?string $section_4_1_code_latex,
        #[Prohibited]
        public readonly ?string $section_4_1_guide,
        #[Prohibited]
        public readonly ?string $section_4_1_title,
        #[Prohibited]
        public readonly ?string $section_4_2_code_latex,
        #[Prohibited]
        public readonly ?string $section_4_2_guide,
        #[Prohibited]
        public readonly ?string $section_4_2_title,
        #[Prohibited]
        public readonly ?string $section_5_code_latex,
        #[Prohibited]
        public readonly ?string $section_5_guide,
        #[Prohibited]
        public readonly ?string $section_5_title,
        #[Prohibited]
        public readonly ?string $section_6_code_latex,
        #[Prohibited]
        public readonly ?string $section_6_guide,
        #[Prohibited]
        public readonly ?string $section_6_title,
    ) {}
}

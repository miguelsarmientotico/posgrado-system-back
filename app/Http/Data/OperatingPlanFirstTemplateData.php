<?php

namespace App\Http\Data;

use App\Http\Data\OperatingPlanFirstTemplateData\AsignaturaWithCompetencias;
use App\Http\Data\OperatingPlanFirstTemplateData\Beneficios;
use App\Http\Data\OperatingPlanFirstTemplateData\Competencia;
use App\Http\Data\OperatingPlanFirstTemplateData\Estrategia;
use App\Http\Data\OperatingPlanFirstTemplateData\Estudio;
use App\Http\Data\OperatingPlanFirstTemplateData\Foda;
use App\Http\Data\OperatingPlanFirstTemplateData\Funcionamiento;
use App\Http\Data\OperatingPlanFirstTemplateData\Grado;
use App\Http\Data\OperatingPlanFirstTemplateData\LineaInvestigacionWithDocente;
use App\Http\Data\OperatingPlanFirstTemplateData\Objetivos;
use App\Http\Data\OperatingPlanFirstTemplateData\Organigrama;
use App\Http\Data\OperatingPlanFirstTemplateData\PlanEstudio;
use App\Http\Data\OperatingPlanFirstTemplateData\Programa;
use App\Http\Data\OperatingPlanFirstTemplateData\ProgramaGrado;
use App\Http\Data\OperatingPlanFirstTemplateData\Sumilla;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    ArrayType,
    Between,
    Prohibited,
    Size,
    Sometimes,
};

class OperatingPlanFirstTemplateData extends Data
{
    public function __construct(
        #[Sometimes, StringType, Between(1, 5000)]
        public readonly ?string $section_1_text,

        #[Sometimes, StringType, Between(1, 3000)]
        public readonly ?string $section_1_1_text,

        /** @var Organigrama */
        #[Sometimes]
        public readonly ?string $section_1_2_path,

        #[Sometimes, StringType]
        public readonly ?string $section_1_2_text,

        /** @var Foda */
        #[Sometimes]
        public readonly ?Foda $section_1_3_foda,

        /** @var Beneficios */
        #[Sometimes]
        public readonly ?Beneficios $section_1_4_beneficios,

        /** @var Programa */
        #[Sometimes]
        public readonly ?Programa $section_2_1_programa,

        /** @var Grado */
        #[Sometimes]
        public readonly ?Grado $section_2_2_grado,

        #[Sometimes, StringType]
        public readonly ?string $section_2_3_text,

        #[Sometimes, StringType]
        public readonly ?string $section_2_4_text,

        /** @var Funcionamiento[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_2_4_funcionamiento_list,

        #[Sometimes, StringType]
        public readonly ?string $section_2_5_text,

        /** @var Objetivos */
        #[Sometimes]
        public readonly ?Objetivos $section_2_6_objetivos,

        /** @var Competencia[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_2_7_competencias,

        /** @var AsignaturaWithCompetencias[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_2_7_asignaturas_competencias,

        #[Sometimes, StringType]
        public readonly ?string $section_2_8_text,

        #[Sometimes, StringType]
        public readonly ?string $section_2_9_text,

        #[Sometimes, StringType]
        public readonly ?string $section_2_10_text,

        /** @var Estudio[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_2_11_actualizacion,

        /** @var ProgramaGrado[] */
        #[Sometimes]
        public readonly ?ProgramaGrado $section_2_12_denominacion,

        /** @var PlanEstudio[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_2_12_plan_estudios,

        #[Sometimes, StringType]
        public readonly ?string $section_2_13_text,

        /** @var Estrategia[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_2_13_estrategias,

        #[Sometimes, StringType]
        public readonly ?string $section_2_14_text,

        #[Sometimes, StringType]
        public readonly ?string $section_2_15_text,

        #[Sometimes, StringType]
        public readonly ?string $section_2_16_text,

        #[Sometimes, StringType]
        public readonly ?string $section_2_16_1_path,

        /** @var Sumilla[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_2_16_2_sumillas,

        /** @var string[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_3_linea_investigaciones,

        /** @var LineaInvestigacionWithDocente[] */
        #[Sometimes, ArrayType]
        public readonly ?array $section_3_linea_investigacion_with_docente,

        #[Prohibited]
        public readonly ?int $operating_plan_id,

        #[Prohibited]
        public readonly ?string $section_1_guide,
        #[Prohibited]
        public readonly ?string $section_1_1_guide,
        #[Prohibited]
        public readonly ?string $section_1_2_guide,
        #[Prohibited]
        public readonly ?string $section_1_3_guide,
        #[Prohibited]
        public readonly ?string $section_1_4_guide,
        #[Prohibited]
        public readonly ?string $section_2_1_guide,
        #[Prohibited]
        public readonly ?string $section_2_2_guide,
        #[Prohibited]
        public readonly ?string $section_2_3_guide,
        #[Prohibited]
        public readonly ?string $section_2_4_guide,
        #[Prohibited]
        public readonly ?string $section_2_5_guide,
        #[Prohibited]
        public readonly ?string $section_2_6_guide,
        #[Prohibited]
        public readonly ?string $section_2_7_guide,
        #[Prohibited]
        public readonly ?string $section_2_8_guide,
        #[Prohibited]
        public readonly ?string $section_2_9_guide,
        #[Prohibited]
        public readonly ?string $section_2_10_guide,
        #[Prohibited]
        public readonly ?string $section_2_11_guide,
        #[Prohibited]
        public readonly ?string $section_2_12_guide,
        #[Prohibited]
        public readonly ?string $section_2_13_guide,
        #[Prohibited]
        public readonly ?string $section_2_14_guide,
        #[Prohibited]
        public readonly ?string $section_2_15_guide,
        #[Prohibited]
        public readonly ?string $section_2_16_guide,
        #[Prohibited]
        public readonly ?string $section_3_guide,
        #[Prohibited]
        public readonly ?string $section_1_title,
        #[Prohibited]
        public readonly ?string $section_1_1_title,
        #[Prohibited]
        public readonly ?string $section_1_2_title,
        #[Prohibited]
        public readonly ?string $section_1_3_title,
        #[Prohibited]
        public readonly ?string $section_1_4_title,
        #[Prohibited]
        public readonly ?string $section_2_title,
        #[Prohibited]
        public readonly ?string $section_2_1_title,
        #[Prohibited]
        public readonly ?string $section_2_2_title,
        #[Prohibited]
        public readonly ?string $section_2_3_title,
        #[Prohibited]
        public readonly ?string $section_2_4_title,
        #[Prohibited]
        public readonly ?string $section_2_5_title,
        #[Prohibited]
        public readonly ?string $section_2_6_title,
        #[Prohibited]
        public readonly ?string $section_2_7_title,
        #[Prohibited]
        public readonly ?string $section_2_8_title,
        #[Prohibited]
        public readonly ?string $section_2_9_title,
        #[Prohibited]
        public readonly ?string $section_2_10_title,
        #[Prohibited]
        public readonly ?string $section_2_11_title,
        #[Prohibited]
        public readonly ?string $section_2_12_title,
        #[Prohibited]
        public readonly ?string $section_2_13_title,
        #[Prohibited]
        public readonly ?string $section_2_14_title,
        #[Prohibited]
        public readonly ?string $section_2_15_title,
        #[Prohibited]
        public readonly ?string $section_2_16_title,
        #[Prohibited]
        public readonly ?string $section_2_16_1_title,
        #[Prohibited]
        public readonly ?string $section_2_16_2_title,
        #[Prohibited]
        public readonly ?string $section_3_title,
    ) {}
}

<?php

namespace App\Schemes;

use MongoDB\Laravel\Eloquent\Model;

class OperatingPlanSecondTemplate extends Model
{
    protected $collection = 'operating_plan_second_templates';
    protected $connection = 'mongodb';

    protected $fillable = [
        'operatingPlanId',
        // Caratula
        'caratula_code_latex',
        // Section 1
        'section_1_code_latex', 'section_1_guide', 'section_1_title', 'section_1_text',
        // Section 2
        'section_2_code_latex', 'section_2_guide', 'section_2_title', 'section_2_text',
        // Section 3
        'section_3_code_latex', 'section_3_guide', 'section_3_title', 'section_3_text',
        // Section 4
        'section_4_code_latex', 'section_4_title',
        // Section 4.1
        'section_4_1_code_latex', 'section_4_1_guide', 'section_4_1_title', 'section_4_1_text',
        // Section 4.2
        'section_4_2_code_latex', 'section_4_2_guide', 'section_4_2_title', 'section_4_2_text',
        // Section 5
        'section_5_code_latex', 'section_5_guide', 'section_5_title',
        // Section 6
        'section_6_code_latex', 'section_6_guide', 'section_6_title',
        // Forms
        'section_4_2_estudiantes_semestre',
        'section_4_2_flujo_ingresos',
        'section_4_2_flujo_egresos',
        'section_4_2_flujo_caja',
        'section_4_2_distribucion_ingresos',
        // Section 5
        'section_5_necesidades_aula',
        'section_5_ratio_estudiantes',
        'section_5_ambientes',
        'section_5_ambientes_destinados',
        // Section 6
        'section_6_listado_docentes',
        'section_6_requerimientos',
    ];
}

<?php

namespace App\Schemes;

use MongoDB\Laravel\Eloquent\Model;

class OperatingPlanFirstTemplate extends Model
{
    protected $collection = 'operating_plan_first_templates';
    protected $connection = 'mongodb';

    protected $fillable = [
        'operating_plan_id',
        // Caratula
        'caratula_code_latex',
        // Section 1
        'section_1_code_latex', 'section_1_guide', 'section_1_title', 'section_1_text',
        // Section 1.1
        'section_1_1_code_latex', 'section_1_1_guide', 'section_1_1_title', 'section_1_1_text',
        // Section 1.2
        'section_1_2_code_latex', 'section_1_2_guide', 'section_1_2_title', 'section_1_2_text',
        // Section 1.3
        'section_1_3_code_latex', 'section_1_3_guide', 'section_1_3_title',
        // Section 1.4
        'section_1_4_code_latex', 'section_1_4_guide', 'section_1_4_title',
        // Section 2
        'section_2_code_latex', 'section_2_guide', 'section_2_title',
        // Section 2.1
        'section_2_1_code_latex', 'section_2_1_guide', 'section_2_1_title',
        // Section 2.2
        'section_2_2_code_latex', 'section_2_2_guide', 'section_2_2_title',
        // Section 2.3
        'section_2_3_code_latex', 'section_2_3_guide', 'section_2_3_title', 'section_2_3_text',
        // Section 2.4
        'section_2_4_code_latex', 'section_2_4_guide', 'section_2_4_title', 'section_2_4_text',
        // Section 2.5
        'section_2_5_code_latex', 'section_2_5_guide', 'section_2_5_title', 'section_2_5_text',
        // Section 2.6
        'section_2_6_code_latex', 'section_2_6_guide', 'section_2_6_title',
        // Section 2.7
        'section_2_7_code_latex', 'section_2_7_guide', 'section_2_7_title', 'section_2_7_text',
        // Section 2.8
        'section_2_8_code_latex', 'section_2_8_guide', 'section_2_8_title', 'section_2_8_text',
        // Section 2.9
        'section_2_9_code_latex', 'section_2_9_guide', 'section_2_9_title', 'section_2_9_text',
        // Section 2.10
        'section_2_10_code_latex', 'section_2_10_guide', 'section_2_10_title', 'section_2_10_text',
        // Section 2.11
        'section_2_11_code_latex', 'section_2_11_guide', 'section_2_11_title', 'section_2_11_path',
        // Section 2.12
        'section_2_12_code_latex', 'section_2_12_guide', 'section_2_12_title',
        // Section 2.13
        'section_2_13_code_latex', 'section_2_13_guide', 'section_2_13_title', 'section_2_13_text',
        // Section 2.14
        'section_2_14_code_latex', 'section_2_14_guide', 'section_2_14_title', 'section_2_14_text',
        // Section 2.15
        'section_2_15_code_latex', 'section_2_15_guide', 'section_2_15_title', 'section_2_15_text',
        // Section 2.16
        'section_2_16_code_latex', 'section_2_16_guide', 'section_2_16_title', 'section_2_16_text',
        // Section 2.16.1
        'section_2_16_1_code_latex', 'section_2_16_1_guide', 'section_2_16_1_title', 'section_2_16_1_path',
        // Section 2.16.2
        'section_2_16_2_code_latex', 'section_2_16_2_guide', 'section_2_16_2_title',
        // Section 3
        'section_3_code_latex', 'section_3_guide', 'section_3_title',
        // Section 1.2
        'section_1_2_diagram' => 'array',
        // Section 1.3
        'section_1_3_foda' => 'array',
        // Section 1.4
        'section_1_4_beneficios' => 'array',
        // Section 2.1
        'section_2_1_programa' => 'array',
        // Section 2.2
        'section_2_2_grado' => 'array',
        // Section 2.4
        'section_2_4_funcionamiento_list' => 'array',
        // Section 2.6
        'section_2_6_objetivos' => 'array',
        // Section 2.7
        'section_2_7_competencias' => 'array',
        'section_2_7_asignaturas_competencias' => 'array',
        // Section 2.11
        'section_2_11_actualizacion' => 'array',
        // Section 2.12
        'section_2_12_denominacion' => 'array',
        'section_2_12_plan_estudios' => 'array',
        // Section 2.13
        'section_2_13_estrategias' => 'array',
        // Section 2.16.2
        'section_2_16_2_sumillas' => 'array',
        // Section 3
        'section_3_linea_investigaciones' => 'array',
        'section_3_linea_investigacion_with_docente' => 'array',
    ];

    protected $casts = [
    ];

}

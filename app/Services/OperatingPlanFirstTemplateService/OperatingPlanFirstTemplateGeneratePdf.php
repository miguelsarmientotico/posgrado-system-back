<?php

namespace App\Services\OperatingPlanFirstTemplateService;

use App\Schemes\OperatingPlanFirstTemplate;

class OperatingPlanFirstTemplateGeneratePdf
{
    public function generatePdf(OperatingPlanFirstTemplate $operatingPlanFirstTemplate): string
    {
        $begin = '
\\documentclass[a4paper,12pt]{article}
\\usepackage[a4paper,left=72pt,right=72pt,top=72pt,bottom=72pt]{geometry}
\\usepackage[spanish]{babel}
\\usepackage[utf8]{inputenc}
\\usepackage[T1]{fontenc}
\\usepackage{lmodern}
\\usepackage{hyperref}
\\usepackage{longtable}
\\usepackage{titlesec}
\\usepackage{tikz}
\\usetikzlibrary{shapes, arrows}
\\usepackage{tcolorbox}
\\usepackage{float}
\\usepackage{array}
\\usepackage{tabularx}
\\usepackage{enumitem}
\\usepackage{makecell}

\\tikzstyle{block} = [rectangle, draw, fill=white, text centered, minimum height=2em]
\\tikzstyle{line} = [draw, -latex\']

\\titleformat{\\section}
  {\\normalfont\\Large\\bfseries}
  {\\thesection.}
  {1em}
  {}
\\titleformat{\\subsection}
  {\\normalfont\\large\\bfseries}
  {\\thesubsection.}
  {1em}
  {}

\\begin{document}
';

        $end = '
\\end{document}
';

        $caratula = '
\\vspace{1.5cm}
\\textbf{\\LARGE ESCUELA DE POSGRADO}
\\vspace{1cm}
\\textbf{\\LARGE UNIDAD DE POSGRADO DE LA}\\\\
\\textbf{\\LARGE FACULTAD DE XXXXXXXXXXXXXX}
\\vspace{2cm}
\\textbf{\\Large PLAN DE FUNCIONAMIENTO DE}\\\\
\\textbf{\\Large DOCTORADO/MAESTRÍA}
\\vspace{0.8cm}
\\textbf{\\Large MODALIDAD: PRESENCIAL /}\\\\
\\textbf{\\Large SEMIPRESENCIAL / A DISTANCIA}
\\vfill
\\textbf{\\Large 2025}
';

        $indice = '
\\newpage
\\tableofcontents
\\newpage
';

        $contenido = [
            $begin,
            $caratula,
            $indice,
            $operatingPlanFirstTemplate->section_1_code_latex,
            $operatingPlanFirstTemplate->section_1_1_code_latex,
            $operatingPlanFirstTemplate->section_1_2_code_latex,
            $operatingPlanFirstTemplate->section_1_3_code_latex,
            $operatingPlanFirstTemplate->section_1_4_code_latex,
            $operatingPlanFirstTemplate->section_2_code_latex,
            $operatingPlanFirstTemplate->section_2_1_code_latex,
            $operatingPlanFirstTemplate->section_2_2_code_latex,
            $operatingPlanFirstTemplate->section_2_3_code_latex,
            $operatingPlanFirstTemplate->section_2_4_code_latex,
            $operatingPlanFirstTemplate->section_2_5_code_latex,
            $operatingPlanFirstTemplate->section_2_6_code_latex,
            $operatingPlanFirstTemplate->section_2_7_code_latex,
            $operatingPlanFirstTemplate->section_2_8_code_latex,
            $operatingPlanFirstTemplate->section_2_9_code_latex,
            $operatingPlanFirstTemplate->section_2_10_code_latex,
            $operatingPlanFirstTemplate->section_2_11_code_latex,
            $operatingPlanFirstTemplate->section_2_12_code_latex,
            $operatingPlanFirstTemplate->section_2_13_code_latex,
            $operatingPlanFirstTemplate->section_2_14_code_latex,
            $operatingPlanFirstTemplate->section_2_15_code_latex,
            $operatingPlanFirstTemplate->section_2_16_code_latex,
            $operatingPlanFirstTemplate->section_2_16_1_code_latex,
            $operatingPlanFirstTemplate->section_2_16_2_code_latex,
            $operatingPlanFirstTemplate->section_3_code_latex,
            $end
        ];

        return implode("\n", $contenido);
    }
}

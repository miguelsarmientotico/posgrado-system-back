<?php

namespace App\Services\OperatingPlanFirstTemplateService;

use App\Http\Data\OperatingPlanFirstTemplateData;
use App\Models\OperatingPlan;
use App\Models\UploadFile;
use App\Schemes\OperatingPlanFirstTemplate;
use App\Services\HtmlToLatexService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GenerateService
{
    public function __construct(
        protected OperatingPlan $operatingPlanRepository,
        protected OperatingPlanFirstTemplate $operatingPlanFirstTemplateRepository,
        protected HtmlToLatexService $htmlToLatexService,
        protected UploadFile $uploadFileRepository,
    )
    {}

    public function generateLatex(OperatingPlanFirstTemplate $operatingPlanFirstTemplate): array
    {
        $template = [];

        try {
            // Carátula
            //$template['caratula_code_latex'] = $this->caratula_code_latex($operatingPlanFirstTemplate);

            $template['section_1_code_latex'] = $this->section_1_code_latex($operatingPlanFirstTemplate);
            $template['section_1_1_code_latex'] = $this->section_1_1_code_latex($operatingPlanFirstTemplate);
            $template['section_1_2_code_latex'] = $this->section_1_2_code_latex($operatingPlanFirstTemplate);
            $template['section_1_3_code_latex'] = $this->section_1_3_code_latex($operatingPlanFirstTemplate);
            $template['section_1_4_code_latex'] = $this->section_1_4_code_latex($operatingPlanFirstTemplate);

            $template['section_2_code_latex'] = $this->section_2_code_latex($operatingPlanFirstTemplate);
            $template['section_2_1_code_latex'] = $this->section_2_1_code_latex($operatingPlanFirstTemplate);
            $template['section_2_2_code_latex'] = $this->section_2_2_code_latex($operatingPlanFirstTemplate);
            $template['section_2_3_code_latex'] = $this->section_2_3_code_latex($operatingPlanFirstTemplate);
            $template['section_2_4_code_latex'] = $this->section_2_4_code_latex($operatingPlanFirstTemplate);
            $template['section_2_5_code_latex'] = $this->section_2_5_code_latex($operatingPlanFirstTemplate);
            $template['section_2_6_code_latex'] = $this->section_2_6_code_latex($operatingPlanFirstTemplate);
            $template['section_2_7_code_latex'] = $this->section_2_7_code_latex($operatingPlanFirstTemplate);
            $template['section_2_8_code_latex'] = $this->section_2_8_code_latex($operatingPlanFirstTemplate);
            $template['section_2_9_code_latex'] = $this->section_2_9_code_latex($operatingPlanFirstTemplate);
            $template['section_2_10_code_latex'] = $this->section_2_10_code_latex($operatingPlanFirstTemplate);
            $template['section_2_11_code_latex'] = $this->section_2_11_code_latex($operatingPlanFirstTemplate);
            $template['section_2_12_code_latex'] = $this->section_2_12_code_latex($operatingPlanFirstTemplate);
            $template['section_2_13_code_latex'] = $this->section_2_13_code_latex($operatingPlanFirstTemplate);
            $template['section_2_14_code_latex'] = $this->section_2_14_code_latex($operatingPlanFirstTemplate);
            $template['section_2_15_code_latex'] = $this->section_2_15_code_latex($operatingPlanFirstTemplate);
            $template['section_2_16_code_latex'] = $this->section_2_16_code_latex($operatingPlanFirstTemplate);
            $template['section_2_16_1_code_latex'] = $this->section_2_16_1_code_latex($operatingPlanFirstTemplate);
            $template['section_2_16_2_code_latex'] = $this->section_2_16_2_code_latex($operatingPlanFirstTemplate);

            // Sección 3
            $template['section_3_code_latex'] = $this->section_3_code_latex($operatingPlanFirstTemplate);

            // Log del resultado
            Log::info('Template generado', ['template' => $template]);

            return $template;

        } catch (\Exception $e) {
            Log::error('Error generating LaTeX template', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw new \Exception("Error generating LaTeX template: " . $e->getMessage());
        }
    }

    public function extractDocumentContent(string $fullText): string
    {
        $startTag = '\\begin{document}';
        $endTag = '\\end{document}';

        // Encuentra las posiciones de inicio y fin
        $startIndex = strpos($fullText, $startTag);
        $endIndex = strpos($fullText, $endTag);

        if ($startIndex === false || $endIndex === false || $startIndex >= $endIndex) {
            // Tags no encontrados o en orden incorrecto
            return 'error';
        }

        // Ajustar el índice de inicio para que esté después del tag
        $startIndex += strlen($startTag);

        // Extraer y devolver el contenido
        $documentContent = substr($fullText, $startIndex, $endIndex - $startIndex);
        return trim($documentContent);
    }

    public function caratula_code_latex($operatingPlanFirstTemplate): string
    {
        // Obtener el plan operativo con programa y unidad
        $operatingPlan = $this->operatingPlanRepository->query()->find($operatingPlanFirstTemplate->operatingPlanId);

        $imagePath = resource_path('images/static/logo.png');

        // Asegurar que la ruta de la imagen use separadores Unix para LaTeX
        $imagePath = str_replace('\\', '/', $imagePath);

        $unitName = strtoupper($operatingPlan->program->unit->name);
        $programName = strtoupper($operatingPlan->program->name);
        $programType = $operatingPlan->program->programType;
        $currentYear = date('Y');

        return <<<LATEX
            \\begin{center}
            \\includegraphics[width=1\\textwidth]{{$imagePath}}\\\\
            \\vspace{1.5cm}
            \\textbf{\\LARGE ESCUELA DE POSGRADO}\\\\
            \\vspace{2cm}
            \\begin{center}
            \\begingroup
            \\setstretch{1.8} % o 1.3 si quieres un poco menos
            \\parbox{0.8\\textwidth}{
            \\centering
            \\textbf{\\LARGE {$unitName}}
            }
            \\endgroup
            \\end{center}
            \\vspace{2cm}
            \\textbf{\\Large PLAN DE FUNCIONAMIENTO DE}\\\\
            \\begin{center}
            \\begingroup
            \\setstretch{1.5} % o 1.3 si quieres un poco menos
            \\parbox{0.8\\textwidth}{
            \\centering
            \\textbf{\\Large {$programName}}
            }
            \\endgroup
            \\end{center}
            \\vspace{0.8cm}
            \\textbf{\\Large MODALIDAD: {$programType}}\\\\
            \\vfill
            \\textbf{\\Large {$currentYear}}
            \\end{center}
            LATEX;
    }

    public function section_1_code_latex($operatingPlanFirstTemplate): string
    {
        $text = $this->htmlToLatexService->convertHtmlToLatex(
            $operatingPlanFirstTemplate->section_1_text
        );

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_1_title);
        $label = Str::lower($title);

        return "\\section{{$title}} \\label{sec:{$label}}\n\\noindent\n{$text}";
    }

    public function section_1_1_code_latex($operatingPlanFirstTemplate): string
    {
        $text = $this->htmlToLatexService->convertHtmlToLatex(
            $operatingPlanFirstTemplate->section_1_1_text
        );

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_1_1_title);
        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n{$text}";
    }

    public function section_1_2_code_latex($operatingPlanFirstTemplate): string
    {
        // Filtrar elementos vacíos en nivel2
        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_1_2_title);

        $text = $this->htmlToLatexService->convertHtmlToLatex(
            $operatingPlanFirstTemplate->section_1_2_text
        );

        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n\\noindent\n{$text}";
    }

    public function section_1_3_code_latex($operatingPlanFirstTemplate): string
    {
        $foda = $operatingPlanFirstTemplate->section_1_3_foda;

        $fodaContent = '';

        // Fortalezas
        if (!empty($foda['fortalezas'])) {
            $fortalezas = implode("\n", array_map(
                fn($item) => '  \\item ' . $this->escapeLatex($item),
                $foda['fortalezas']
            ));

            $fodaContent .= "\\textbf{Fortalezas}  \n";
            $fodaContent .= "\\begin{itemize}[topsep=0pt, partopsep=0pt, itemsep=0pt, parsep=0pt]\n";
            $fodaContent .= $fortalezas . "\n";
            $fodaContent .= "\\end{itemize}\n";
        }

        // Oportunidades
        if (!empty($foda['oportunidades'])) {
            $oportunidades = implode("\n", array_map(
                fn($item) => '  \\item ' . $this->escapeLatex($item),
                $foda['oportunidades']
            ));

            $fodaContent .= "\\vspace{1em}\n";
            $fodaContent .= "\\textbf{Oportunidades}  \n";
            $fodaContent .= "\\begin{itemize}[topsep=0pt, partopsep=0pt, itemsep=0pt, parsep=0pt]\n";
            $fodaContent .= $oportunidades . "\n";
            $fodaContent .= "\\end{itemize}\n";
        }

        // Debilidades
        if (!empty($foda['debilidades'])) {
            $debilidades = implode("\n", array_map(
                fn($item) => '  \\item ' . $this->escapeLatex($item),
                $foda['debilidades']
            ));

            $fodaContent .= "\\vspace{1em}\n";
            $fodaContent .= "\\textbf{Debilidades}  \n";
            $fodaContent .= "\\begin{itemize}[topsep=0pt, partopsep=0pt, itemsep=0pt, parsep=0pt]\n";
            $fodaContent .= $debilidades . "\n";
            $fodaContent .= "\\end{itemize}\n";
        }

        // Amenazas
        if (!empty($foda['amenazas'])) {
            $amenazas = implode("\n", array_map(
                fn($item) => '  \\item ' . $this->escapeLatex($item),
                $foda['amenazas']
            ));

            $fodaContent .= "\\vspace{1em}\n";
            $fodaContent .= "\\textbf{Amenazas}  \n";
            $fodaContent .= "\\begin{itemize}[topsep=0pt, partopsep=0pt, itemsep=0pt, parsep=0pt]\n";
            $fodaContent .= $amenazas . "\n";
            $fodaContent .= "\\end{itemize}\n";
        }

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_1_3_title);
        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n\\noindent\n{$fodaContent}";
    }

    public function section_1_4_code_latex($operatingPlanFirstTemplate): string
    {
        $beneficios = $operatingPlanFirstTemplate->section_1_4_beneficios;

        // Personal
        $personalItems = implode("\n", array_map(
            fn($item) => '\\item ' . $this->escapeLatex($item),
            $beneficios['personal']
        ));

        // Laboral
        $laboralItems = implode("\n", array_map(
            fn($item) => '\\item ' . $this->escapeLatex($item),
            $beneficios['laboral']
        ));

        // Formación Docente
        $formacionDocenteItems = implode("\n", array_map(
            fn($item) => '\\item ' . $this->escapeLatex($item),
            $beneficios['formacion_docente']
        ));

        $beneficiosTable = "\\begin{table}[H]\n";
        $beneficiosTable .= "    \\centering\n";
        $beneficiosTable .= "    \\begin{tabularx}{\\textwidth}{|X|X|X|}\n";
        $beneficiosTable .= "      \\hline\n";
        $beneficiosTable .= "      \\textbf{Personal} & \\textbf{Laboral} & \\textbf{Formación Docente} \\\\\n";
        $beneficiosTable .= "      \\hline\n";
        $beneficiosTable .= "      \\tiny\n";
        $beneficiosTable .= "      \\begin{itemize}[topsep=0pt, partopsep=0pt, itemsep=0pt, parsep=0pt, leftmargin=1em, rightmargin=1em]\n";
        $beneficiosTable .= $personalItems . "\n";
        $beneficiosTable .= "      \\end{itemize} &\n";
        $beneficiosTable .= "      \\tiny\n";
        $beneficiosTable .= "      \\begin{itemize}[topsep=0pt, partopsep=0pt, itemsep=0pt, parsep=0pt, leftmargin=1em, rightmargin=1em]\n";
        $beneficiosTable .= $laboralItems . "\n";
        $beneficiosTable .= "      \\end{itemize} &\n";
        $beneficiosTable .= "      \\tiny\n";
        $beneficiosTable .= "      \\begin{itemize}[topsep=0pt, partopsep=0pt, itemsep=0pt, parsep=0pt, leftmargin=1em, rightmargin=1em]\n";
        $beneficiosTable .= $formacionDocenteItems . "\n";
        $beneficiosTable .= "      \\end{itemize} \\\\\n";
        $beneficiosTable .= "      \\hline\n";
        $beneficiosTable .= "    \\end{tabularx}\n";

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_1_4_title);
        $beneficiosTable .= "    \\caption{{$title}}\n";
        $beneficiosTable .= "\\end{table}\n";

        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n\\noindent\n{$beneficiosTable}";
    }

    public function section_2_code_latex($operatingPlanFirstTemplate): string
    {
        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_title);
        $label = Str::lower($title);

        return "\\section{{$title}} \\label{sec:{$label}}";
    }

    public function section_2_1_code_latex($operatingPlanFirstTemplate): string
    {
        $programa = $operatingPlanFirstTemplate->section_2_1_programa;
        $codigo = $this->escapeLatex($programa['codigo']);
        $nombre = $this->escapeLatex($programa['nombre']);
        $facultad = $this->escapeLatex($programa['facultad']);
        $local = $this->escapeLatex($programa['local']);

        $tabla = "\\begin{longtable}{|p{1.5cm}|p{5cm}|p{5cm}|p{2cm}|}\n";
        $tabla .= "    \\hline\n";
        $tabla .= "    \\textbf{Código} & \\textbf{Nombre del Programa} & \\textbf{Facultad} & \\textbf{Local} \\\\\n";
        $tabla .= "    \\hline\n";
        $tabla .= "    {$codigo} & {$nombre} & {$facultad} & {$local} \\\\\n";
        $tabla .= "    \\hline\n";

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_1_title);
        $tabla .= "    \\caption{{$title}}\\\\\n";
        $tabla .= "\\end{longtable}\n";

        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n\\noindent\n{$tabla}";
    }

    public function section_2_2_code_latex($operatingPlanFirstTemplate): string
    {
        $programa = $operatingPlanFirstTemplate->section_2_1_programa;
        $grado = $operatingPlanFirstTemplate->section_2_2_grado;

        $codigo = $this->escapeLatex($programa['codigo']);
        $denominacionPrograma = $this->escapeLatex($grado['denominacion_programa']);
        $denominacionGrado = $this->escapeLatex($grado['denominacion_grado']);

        $tabla = "\\begin{longtable}{|p{1.5cm}|p{6cm}|p{6cm}|}\n";
        $tabla .= "    \\hline\n";
        $tabla .= "    \\textbf{Codigo} & \\textbf{Nombre del Programa} & \\textbf{Denominacion del Grado} \\\\\n";
        $tabla .= "    \\hline\n";
        $tabla .= "    {$codigo} & {$denominacionPrograma} & {$denominacionGrado} \\\\\n";
        $tabla .= "    \\hline\n";

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_2_title);
        $tabla .= "    \\caption{{$title}}\\\\\n";
        $tabla .= "\\end{longtable}\n";

        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n\\noindent\n{$tabla}";
    }

    public function section_2_3_code_latex($operatingPlanFirstTemplate): string
    {
        $text = $this->htmlToLatexService->convertHtmlToLatex(
            $operatingPlanFirstTemplate->section_2_3_text
        );

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_3_title);
        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n{$text}";
    }

    public function section_2_4_code_latex($operatingPlanFirstTemplate): string
    {
        $text = $this->htmlToLatexService->convertHtmlToLatex(
            $operatingPlanFirstTemplate->section_2_4_text
        );

        // Filtrar items con año no vacío
        $itemsFiltrados = array_filter(
            $operatingPlanFirstTemplate->section_2_4_funcionamiento_list,
            fn($item) => trim($item['anio']) !== ""
        );

        $tabla = "\\begin{longtable}{|c|c|c|c|c|}\n";
        $tabla .= "    \\hline\n";
        $tabla .= "    \\textbf{Anio} & \\textbf{Ingresantes} & \\textbf{Matriculados} & \\textbf{Egresados} & \\textbf{Graduados} \\\\\n";
        $tabla .= "    \\hline\n";

        foreach ($itemsFiltrados as $item) {
            $anio = $this->escapeLatex($item['anio']);
            $ingresantes = $this->escapeLatex($item['ingresantes']);
            $matriculados = $this->escapeLatex($item['matriculados']);
            $egresados = $this->escapeLatex($item['egresados']);
            $graduados = $this->escapeLatex($item['graduados']);

            $tabla .= "    {$anio} & {$ingresantes} & {$matriculados} & {$egresados} & {$graduados} \\\\\n";
            $tabla .= "    \\hline\n";
        }

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_4_title);
        $tabla .= "    \\caption{{$title}}\\\\\n";
        $tabla .= "\\end{longtable}\n";

        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n{$text}\n{$tabla}";
    }

    public function section_2_5_code_latex($operatingPlanFirstTemplate): string
    {
        $text = $this->htmlToLatexService->convertHtmlToLatex(
            $operatingPlanFirstTemplate->section_2_5_text
        );

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_5_title);
        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n{$text}";
    }

    public function section_2_6_code_latex($operatingPlanFirstTemplate): string
    {
        $objetivos = $operatingPlanFirstTemplate->section_2_6_objetivos;

        $objetivosGenerales = implode("\n", array_map(
            fn($item) => '\\item ' . $this->escapeLatex($item),
            $objetivos['objetivos_generales']
        ));

        $objetivosEspecificos = implode("\n", array_map(
            fn($item) => '\\item ' . $this->escapeLatex($item),
            $objetivos['objetivos_especificos']
        ));

        $competencias = "\\vspace{1em}\n";
        $competencias .= "\\noindent\n";
        $competencias .= "\\textbf{Objetivos Generales}\n";
        $competencias .= "\\small\n";
        $competencias .= "\\begin{itemize}[topsep=0pt, partopsep=0pt, itemsep=0pt, parsep=0pt]\n";
        $competencias .= $objetivosGenerales . "\n";
        $competencias .= "\\end{itemize}\n";
        $competencias .= "\\vspace{1em}\n";
        $competencias .= "\\textbf{Objetivos Especificos}\n";
        $competencias .= "\\small\n";
        $competencias .= "\\begin{itemize}[topsep=0pt, partopsep=0pt, itemsep=0pt, parsep=0pt]\n";
        $competencias .= $objetivosEspecificos . "\n";
        $competencias .= "\\end{itemize}\n";

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_6_title);
        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n\\noindent\n{$competencias}";
    }

    public function section_2_7_code_latex($operatingPlanFirstTemplate): string
    {
        // Competencias
        $competenciasList = implode("\n", array_map(
            fn($item) => '\\item \\textbf{' . $this->escapeLatex($item['codigo']) . ':} ' . $this->escapeLatex($item['descripcion']),
            $operatingPlanFirstTemplate->section_2_7_competencias
        ));

        $competencias = "\\textbf{Competencias:}\n";
        $competencias .= "\\begin{itemize}[topsep=0pt, partopsep=0pt, itemsep=0pt, parsep=0pt]\n";
        $competencias .= $competenciasList . "\n";
        $competencias .= "\\end{itemize}\n";

        // Agrupar asignaturas por semestre
        $agrupadas = [];
        foreach ($operatingPlanFirstTemplate->section_2_7_asignaturas_competencias as $asignatura) {
            $semestre = $asignatura['semestre'];
            if (!isset($agrupadas[$semestre])) {
                $agrupadas[$semestre] = [];
            }
            $agrupadas[$semestre][] = $asignatura;
        }

        // Ordenar semestres
        ksort($agrupadas);

        // Mapeo versión 1
        $mapeo_v1 = "\\begin{longtable}{|p{0.9\\textwidth}|}\n";
        $mapeo_v1 .= "\\hline\n";

        foreach ($agrupadas as $semestre => $asignaturasSemestre) {
            $mapeo_v1 .= "\\textbf{SEMESTRE {$semestre}} \\\\\n";
            $mapeo_v1 .= "\\hline\n";

            foreach ($asignaturasSemestre as $asignatura) {
                $nombreAsignatura = $this->escapeLatex($asignatura['nombre']);
                $mapeo_v1 .= "\\hline\n";
                $mapeo_v1 .= "\\textbf{{$nombreAsignatura}} \\\\\n";
                $mapeo_v1 .= "\\hline\n";

                foreach ($asignatura['competencias'] as $competenciaCodigo) {
                    // Buscar la descripción de la competencia
                    $competenciaDesc = '(descripción no encontrada)';
                    foreach ($operatingPlanFirstTemplate->section_2_7_competencias as $comp) {
                        if ($comp['codigo'] === $competenciaCodigo) {
                            $competenciaDesc = $this->escapeLatex($comp['descripcion']);
                            break;
                        }
                    }

                    $mapeo_v1 .= "{$competenciaCodigo}: {$competenciaDesc} \\\\\n";
                }
            }
            $mapeo_v1 .= "\\hline\n";
        }

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_7_title);
        $mapeo_v1 .= "\\caption{{$title}}\n";
        $mapeo_v1 .= "\\end{longtable}\n";

        // Mapeo versión 2 (tabla de competencias)
        $mapeo_v2 = "\\begin{table}[H]\n";
        $mapeo_v2 .= "\\centering\n";

        // Calcular número de columnas
        $numCompetencias = count($operatingPlanFirstTemplate->section_2_7_competencias);
        $columnas = "|X|" . str_repeat('c|', $numCompetencias);

        $mapeo_v2 .= "\\begin{tabularx}{\\textwidth}{{$columnas}}\n";
        $mapeo_v2 .= "  \\hline\n";
        $mapeo_v2 .= "  \\textbf{COMPETENCIAS BÁSICAS}";

        foreach ($operatingPlanFirstTemplate->section_2_7_competencias as $competencia) {
            $mapeo_v2 .= " & \\textbf{" . $this->escapeLatex($competencia['codigo']) . "}";
        }

        $mapeo_v2 .= " \\\\\n";
        $mapeo_v2 .= "  \\hline\n";

        foreach ($agrupadas as $semestre => $asignaturasSemestre) {
            $mapeo_v2 .= "\\textbf{SEMESTRE {$semestre}}";

            // Espacios para las competencias
            for ($i = 0; $i < $numCompetencias; $i++) {
                $mapeo_v2 .= " & ";
            }

            $mapeo_v2 .= " \\\\ \n";

            foreach ($asignaturasSemestre as $asignatura) {
                $nombreAsignatura = $this->escapeLatex($asignatura['nombre']);
                $mapeo_v2 .= "\\hline {$nombreAsignatura}";

                foreach ($operatingPlanFirstTemplate->section_2_7_competencias as $competencia) {
                    $tieneCompetencia = in_array($competencia['codigo'], $asignatura['competencias']);
                    $mapeo_v2 .= " & " . ($tieneCompetencia ? 'X' : ' ');
                }

                $mapeo_v2 .= " \\\\\n";
            }
            $mapeo_v2 .= "\\hline\n";
        }

        $mapeo_v2 .= "\\end{tabularx}\n";
        $mapeo_v2 .= "\\caption{{$title}}\n";
        $mapeo_v2 .= "\\end{table}\n";

        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n\\noindent\n{$competencias}\n{$mapeo_v1}\n{$mapeo_v2}";
    }

    public function section_2_8_code_latex($operatingPlanFirstTemplate): string
    {
        $text = $this->htmlToLatexService->convertHtmlToLatex(
            $operatingPlanFirstTemplate->section_2_8_text
        );

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_8_title);
        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n{$text}";
    }

    public function section_2_9_code_latex($operatingPlanFirstTemplate): string
    {
        $text = $this->htmlToLatexService->convertHtmlToLatex(
            $operatingPlanFirstTemplate->section_2_9_text
        );

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_9_title);
        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n{$text}";
    }

    public function section_2_10_code_latex($operatingPlanFirstTemplate): string
    {
        $text = $this->htmlToLatexService->convertHtmlToLatex(
            $operatingPlanFirstTemplate->section_2_10_text
        );

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_10_title);
        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n{$text}";
    }

    public function section_2_11_code_latex($operatingPlanFirstTemplate): string
    {
        // Agrupar por semestre
        $agrupadas = [];
        foreach ($operatingPlanFirstTemplate->section_2_11_actualizacion as $asignatura) {
            $semestre = $asignatura['semestre_asignatura'];
            if (!isset($agrupadas[$semestre])) {
                $agrupadas[$semestre] = [];
            }
            $agrupadas[$semestre][] = $asignatura;
        }
        // Ordenar semestres
        ksort($agrupadas);

        // Construir tabla
        $asignaturas = "\\small\n";
        $asignaturas .= "\\begin{longtable}{|p{1.5cm}|p{5cm}|p{4cm}|p{2cm}|p{2cm}|}\n";
        $asignaturas .= "  \\hline\n";
        $asignaturas .= "  \\textbf{Codigo} & \\textbf{Asignatura}  & \\textbf{Docente} & \\textbf{F. Inicio} & \\textbf{F. Fin} \\\\\n";

        foreach ($agrupadas as $semestre => $asignaturasSemestre) {
            $asignaturas .= "\\hline & Semestre {$semestre}  &  &  & \\\\ \n";

            foreach ($asignaturasSemestre as $asignatura) {
                $codigo = $this->escapeLatex($asignatura['codigo_asignatura']);
                $nombre = $this->escapeLatex($asignatura['nombre_asignatura']);
                $docente = $this->escapeLatex($asignatura['nombre_docente']);
                $fechaInicio = $this->formatDate($asignatura['fecha_inicio']);
                $fechaFin = $this->formatDate($asignatura['fecha_fin']);

                $asignaturas .= "\\hline {$codigo} & {\\tiny {$nombre}}  & {\\tiny {$docente}} & {$fechaInicio} & {$fechaFin} \\\\ \n";
            }

            $asignaturas .= "\\hline \n";
        }

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_11_title);
        $asignaturas .= "\\caption{{$title}}\\\\\n";
        $asignaturas .= "\\end{longtable}";

        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n\\noindent\n{$asignaturas}";
    }

    public function section_2_12_code_latex($operatingPlanFirstTemplate): string
    {
        // Tabla de denominación
        $denominacion = $operatingPlanFirstTemplate->section_2_12_denominacion;
        $nombrePrograma = $this->escapeLatex($denominacion['nombre_programa']);
        $denominacionGrado = $this->escapeLatex($denominacion['denominacion_grado']);

        $programa = "\\begin{longtable}{|p{8cm}|p{8cm}|}\n";
        $programa .= "    \\hline\n";
        $programa .= "    \\textbf{Nombre del Programa} & \\textbf{Denominacion del Grado} \\\\\n";
        $programa .= "    \\hline\n";
        $programa .= "    {$nombrePrograma} & {$denominacionGrado} \\\\\n";
        $programa .= "    \\hline\n";
        $programa .= "\\end{longtable}\n";

        // Tabla de plan de estudios con totales
        $creditosTotales = 0;
        $horasTotales = 0;
        $horasPresenciales = 0;
        $horasVirtuales = 0;

        $planEstudios = "\\begin{longtable}{|p{1.2cm}|p{2.5cm}|p{1.5cm}|p{3cm}|p{1.5cm}|p{1cm}|p{1cm}|p{1cm}|}\n";
        $planEstudios .= "    \\hline\n";
        $planEstudios .= "    \\textbf{Codigo} & \\textbf{Curso} & \\textbf{Tipo de Curso} & \\textbf{Pre requisito} & \\textbf{Creditos} & \\textbf{Hrs. Total} & \\textbf{Hrs. Presencial} & \\textbf{Hrs. Virtuales} \\\\\n";

        foreach ($operatingPlanFirstTemplate->section_2_12_plan_estudios as $item) {
            $codigo = $this->escapeLatex($item['codigo']);
            $asignaturaNombre = $this->escapeLatex($item['asignatura_nombre']);
            $asignaturaTipo = $this->escapeLatex($item['asignatura_tipo']);
            $prerequisitos = $this->escapeLatex(implode(', ', $item['prerequisitos']));
            $creditos = $item['creditos'];
            $totalHrs = $item['total_hrs'];
            $presencialHrs = $item['presencial_hrs'];
            $virtualHrs = $item['virtual_hrs'];

            $planEstudios .= "    \\hline \\tiny {$codigo} & \\tiny {$asignaturaNombre} & \\tiny {$asignaturaTipo} & \\tiny {$prerequisitos} & \\tiny {$creditos} & \\tiny {$totalHrs} & \\tiny {$presencialHrs} & \\tiny {$virtualHrs} \\\\\n";

            // Acumular totales
            $creditosTotales += $creditos;
            $horasTotales += $totalHrs;
            $horasPresenciales += $presencialHrs;
            $horasVirtuales += $virtualHrs;
        }

        $planEstudios .= "    \\hline\n";
        $planEstudios .= "    \\multicolumn{4}{|p{8.2cm}|}{\\tiny TOTAL} & \\tiny {$creditosTotales} & \\tiny {$horasTotales} & \\tiny {$horasPresenciales} & \\tiny {$horasVirtuales} \\\\\n";
        $planEstudios .= "    \\hline\n";

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_12_title);
        $planEstudios .= "    \\caption{{$title}}\\\\\n";
        $planEstudios .= "\\end{longtable}\n";

        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label} subsection}\n\\noindent\n{$programa}\n{$planEstudios}";
    }

    public function section_2_13_code_latex($operatingPlanFirstTemplate): string
    {
        $estrategias = "\\begin{table}[h!]\n";
        $estrategias .= "\\centering\n";
        $estrategias .= "\\begin{tabular}{|p{4cm}|p{12cm}|}\n";
        $estrategias .= "\\hline\n";
        $estrategias .= "\\small\n";
        $estrategias .= "\\textbf{Estrategias de ENSEÑANZA - APRENDIZAJE según nivel de participación} & \n";
        $estrategias .= "\\textbf{Técnicas/Actividades} \\\\\n";
        $estrategias .= "\\hline\n";

        foreach ($operatingPlanFirstTemplate->section_2_13_estrategias as $item) {
            $estrategia = $this->escapeLatex($item['estrategia']);
            $instrumentos = implode('', array_map(
                fn($element) => "- " . $this->escapeLatex($element) . " \\\\",
                $item['instrumentos']
            ));

            $estrategias .= "\\textbf{{$estrategia}} & \\begin{tabular}[c]{@{}p{11.5cm}@{}} {$instrumentos} \\end{tabular} \\\\ \\hline\n";
        }

        $estrategias .= "\\hline\n";
        $estrategias .= "\\end{tabular}\n";

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_13_title);
        $estrategias .= "\\caption{{$title}}\n";
        $estrategias .= "\\end{table}\n";

        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n\\noindent\n{$estrategias}";
    }

    protected function formatDate($dateString, $format = 'd/m/Y'): string
    {
        try {
            $date = new \DateTime($dateString);
            return $date->format($format);
        } catch (\Exception $e) {
            return $dateString; // Devolver original si hay error
        }
    }

    public function section_2_14_code_latex($operatingPlanFirstTemplate): string
    {
        $text = $this->htmlToLatexService->convertHtmlToLatex(
            $operatingPlanFirstTemplate->section_2_14_text
        );

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_14_title);
        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n{$text}";
    }

    public function section_2_15_code_latex($operatingPlanFirstTemplate): string
    {
        $text = $this->htmlToLatexService->convertHtmlToLatex(
            $operatingPlanFirstTemplate->section_2_15_text
        );

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_15_title);
        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n{$text}";
    }

    public function section_2_16_code_latex($operatingPlanFirstTemplate): string
    {
        $text = $this->htmlToLatexService->convertHtmlToLatex(
            $operatingPlanFirstTemplate->section_2_16_text
        );

        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_16_title);
        $label = Str::lower($title);

        return "\\subsection{{$title}} \\label{sec:{$label}}\n{$text}";
    }

    public function section_2_16_1_code_latex($operatingPlanFirstTemplate): string
    {
        $uploadFile = $this->uploadFileRepository->query()->where('code', $operatingPlanFirstTemplate->section_2_16_1_path)->first();
        $imagePath = Storage::path($uploadFile->path);
        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_16_1_title);
        $label = Str::lower($title);
        $tempDir = storage_path('app/temp/latex');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        $imageName = basename($imagePath);
        $tempImagePath = $tempDir . '/' . $imageName;
        copy($imagePath, $tempImagePath);
        $diagram = <<<LATEX
\\begin{figura}[H]
    \\centering
    \\includegraphics[width=1\\textwidth]{{$tempImagePath}}\\\\
    \\caption{{$title}}
\\end{figura}
LATEX;

        return "\\subsubsection{{$title}} \\label{sec:{$label}}\n{$diagram}";
    }

    public function section_2_16_2_code_latex($operatingPlanFirstTemplate): string
    {
        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_2_16_2_title);
        $label = Str::lower($title);

        $sumillas = "\\begin{longtable}{|p{0.9\\textwidth}|}\n";

        foreach ($operatingPlanFirstTemplate->section_2_16_2_sumillas as $sumilla) {
            $asignatura = $this->escapeLatex($sumilla['asignatura']);
            $sumillaText = $this->escapeLatex($sumilla['sumilla']);

            $sumillas .= "\\hline \n";
            $sumillas .= "\\textbf{{$asignatura}} \\\\\n";
            $sumillas .= "\\hline \n";
            $sumillas .= "{$sumillaText} \\\\\n";
        }

        $sumillas .= "\\hline\n";
        $sumillas .= "\\caption{{$title}} \n";
        $sumillas .= "\\end{longtable}\n";

        return "\\subsubsection{{$title}} \\label{sec:{$label}}\n\\noindent\n{$sumillas}";
    }

    public function section_3_code_latex($operatingPlanFirstTemplate): string
    {
        $title = $this->escapeLatex($operatingPlanFirstTemplate->section_3_title);
        $label = Str::lower($title);

        // Líneas de investigación
        $lineaInvestigaciones = "\\textbf{Lineas de Investigacion:}\n";
        $lineaInvestigaciones .= "\\begin{itemize}[topsep=0pt, partopsep=0pt, itemsep=0pt, parsep=0pt]\n";

        foreach ($operatingPlanFirstTemplate->section_3_linea_investigaciones as $item) {
            $escapedItem = $this->escapeLatex($item);
            $lineaInvestigaciones .= "\\item {$escapedItem} \n";
        }

        $lineaInvestigaciones .= "\\end{itemize}\n";

        // Tabla de docentes
        $docentes = "\\begin{longtable}{|p{4cm}|p{4cm}|p{4cm}|}\n";
        $docentes .= "          \\hline\n";
        $docentes .= "          \\textbf{Nombre del docente} & \\textbf{Perfil del Docente} & \\textbf{Linea de Investigacion} \\\\\n";

        foreach ($operatingPlanFirstTemplate->section_3_linea_investigacion_with_docente as $item) {
            $nombre = $this->escapeLatex($item['docente_nombre']);
            $perfil = $this->escapeLatex($item['perfil_docente']);
            $linea = $this->escapeLatex($item['linea_investigacion']);

            $docentes .= "          \\hline \\tiny {$nombre} & \\tiny {$perfil} & \\tiny {$linea} \\\\ \n";
        }

        $docentes .= "          \\hline\n";
        $docentes .= "          \\caption{Docentes y lineas de investigacion}\\\\\n";
        $docentes .= "      \\end{longtable}\n";

        return "\\section{{$title}} \\label{sec:{$label}}\n\\noindent\n{$lineaInvestigaciones}\n{$docentes}";
    }

    protected function escapeLatex(string $text): string
    {
        $replacements = [
            '\\' => '\\textbackslash ',
            '{' => '\\{',
            '}' => '\\}',
            '&' => '\\&',
            '%' => '\\%',
            '$' => '\\$',
            '#' => '\\#',
            '_' => '\\_',
            '^' => '\\^{}',
            '~' => '\\~{}',
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $text);
    }
}

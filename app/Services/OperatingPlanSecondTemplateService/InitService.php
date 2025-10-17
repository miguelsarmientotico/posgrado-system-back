<?php

namespace App\Services\OperatingPlanSecondTemplateService;

use App\Http\Data\OperatingPlanSecondTemplateData;
use App\Schemes\OperatingPlanSecondTemplate;
use Illuminate\Database\Eloquent\Collection;

class InitService
{
    public function __construct(
        protected OperatingPlanSecondTemplate $operatingPlanSecondTemplateRepository
    )
    {}

    public function generateInitialScheme(OperatingPlanSecondTemplate $operatingPlanSecondTemplate): OperatingPlanSecondTemplate
    {
        $operatingPlanSecondTemplate->section_1_guide = <<<'HTML'
        <p><span style="font-weight: 400;">Se debe precisar que caracter&iacute;sticas, criterios o competencias deben tener el postulante para evitar una mala elecci&oacute;n del programa, es decir se debe informar que especialidades pueden participar, as&iacute; mismo deben considerar la modalidad a postular en caso de Semipresencial y A distancia deben considerar dentro del perfil Competencias para utilizar las tecnolog&iacute;as de la informaci&oacute;n y la comunicaci&oacute;n (TIC) para el aprendizaje, la comunicaci&oacute;n y la colaboraci&oacute;n.</span></p>
        <p><span style="font-weight: 400;">En lo posible tener conocimientos en el &aacute;rea relacionada al programa de Posgrado.</span></p>
        <p><span style="font-weight: 400;">Adem&aacute;s de ello tambi&eacute;n se debe especificar que por reglamento de la Escuela el alumno ya debe de contar con el grado acad&eacute;mico de Bachiller para Postular a una Maestr&iacute;a y con grado acad&eacute;mico de Maestro(a) para Postular a un Doctorado.&nbsp;</span></p>
        HTML;
        $operatingPlanSecondTemplate->section_2_guide = <<<'HTML'
        <p><span style="font-weight: 400;">Escuela de Posgrado de la Universidad Nacional de San Agust&iacute;n de Arequipa</span></p>
        <p><span style="font-weight: 400;">Calle San Agust&iacute;n 108 &ndash; Cercado Arequipa</span></p>
        <p><span style="font-weight: 400;">Tel&eacute;fono 054 229864</span></p>
        <p><span style="font-weight: 400;">Email: posgrado_mesadepartes@unsa.edu.pe</span></p>
        <p><span style="font-weight: 400;">Website: http://posgrado.unsa.edu.pe</span></p>
        <p><span style="font-weight: 400;">Facebook: </span><a href="http://facebook.com/unsa.posgrado/"><span style="font-weight: 400;">http://facebook.com/unsa.posgrado/</span></a></p>
        <p><span style="font-weight: 400;">Unidad de Posgrado de la Facultad de XXX o Coordinaci&oacute;n Acad&eacute;mica del Programa XXXXX</span></p>
        <p><span style="font-weight: 400;">Direcci&oacute;n:&nbsp;</span></p>
        <p><span style="font-weight: 400;">Tel&eacute;fono:&nbsp;</span></p>
        <p><span style="font-weight: 400;">Email:&nbsp;</span></p>
        <p><span style="font-weight: 400;">Website:&nbsp;</span></p>
        <p><span style="font-weight: 400;">Facebook:&nbsp;</span></p>
        <p><span style="font-weight: 400;">Horario de atenci&oacute;n al p&uacute;blico: </span></p>
        HTML;
        $operatingPlanSecondTemplate->section_3_guide = <<<'HTML'
        <p><span style="font-weight: 400;">El proceso de admisi&oacute;n para cada programa de posgrado se inicia en la p&aacute;gina web de la Escuela de Posgrado.</span></p>
        <p><span style="font-weight: 400;">Las vacantes ofrecidas por cada programa de posgrado son bajo las siguientes modalidades:</span></p>
        <p><span style="font-weight: 400;">Los postulantes al Doctorado deber&aacute;n incluir en el expediente, su producci&oacute;n intelectual, cuyo formato y condiciones ser&aacute; proporcionado por la Escuela de Posgrado en la cual se precisa el &aacute;mbito acad&eacute;mico de afinidad con el programa elegido. <br /></span></p>
        <p><span style="font-weight: 400;">La selecci&oacute;n de los postulantes al doctorado, se eval&uacute;an:</span></p>
        <ol>
            <li><span style="font-weight: 400;">a) La prueba escrita 70%</span></li>
            <li><span style="font-weight: 400;">b) Producci&oacute;n intelectual (Anexo 01) 20%</span></li>
            <li><span style="font-weight: 400;">c) Curriculum (Anexo 02) 10%</span></li>
        </ol>
        <p><span style="font-weight: 400;">La selecci&oacute;n de los postulantes a maestr&iacute;a, se eval&uacute;an:</span></p>
        <ol>
            <li><span style="font-weight: 400;">a) La prueba escrita 100%</span></li>
        </ol>
        <p><span style="font-weight: 400;">&Uacute;nicamente se incluir&aacute; en el proceso de admisi&oacute;n aquellas maestr&iacute;a y doctorados que habiendo sido convocadas superen su punto de equilibro, a fin de evitar su ejecuci&oacute;n por falta de financiamiento.</span></p>
        HTML;
        $operatingPlanSecondTemplate->section_4_1_guide = <<<'HTML'
        <p><span style="font-weight: 400;">Estudio de mercado</span></p>
        <p><span style="font-weight: 400;">Deben tomar en cuenta la opini&oacute;n de los actores involucrados en el ejercicio de la profesi&oacute;n y en la formaci&oacute;n de los futuros profesionales. teniendo en cuenta, entre otros actores, los siguientes:</span></p>
        <p><span style="font-weight: 400;">- Colegios profesionales o cap&iacute;tulos del colegio profesional</span></p>
        <p><span style="font-weight: 400;">- L&iacute;deres de instituciones p&uacute;blicas y privadas de los diferentes sectores productivos.</span></p>
        <p><span style="font-weight: 400;">- Decanos de facultades</span></p>
        <p><span style="font-weight: 400;">- Docentes, egresados</span></p>
        HTML;
        $operatingPlanSecondTemplate->section_4_2_guide = <<<'HTML'
        <p><span style="font-weight: 400;">Flujo de Caja ingresos y Egresos Tablas: 01, 02, 03, 04 y 05</span></p>
        <p><span style="font-weight: 400;">Tener en cuenta:</span></p>
        <ul>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Base de c&aacute;lculo m&iacute;nima para el funcionamiento del programa&nbsp;</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Presencial: disponibilidad de infraestructura</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Semipresencial o A Distancia: Tecnolog&iacute;a y plataforma a utilizar.&nbsp;</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Cantidad M&iacute;nima de vacantes: (N&uacute;mero m&iacute;nimo de funcionamiento) 30 vacantes.</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">N&uacute;mero de Vacantes a Ofertar para la convocatoria 2025:&nbsp;</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">&Iacute;ndice de deserci&oacute;n de 10.10% anual: 03 alumnos desarrollado en base a las vacantes a ofertar <br /></span></li>
        </ul>
        <ol>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Total, para el c&aacute;lculo semestre A: 30 alumnos&nbsp;</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Total, para el c&aacute;lculo semestre B: 27 alumnos&nbsp;</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Total, para el c&aacute;lculo semestre C: 24 alumnos&nbsp;</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Total, para el c&aacute;lculo semestre D: 22 alumnos&nbsp;</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Total, para el c&aacute;lculo semestre E: 20 alumnos&nbsp;</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Total, para el c&aacute;lculo semestre F: 18 alumnos</span></li>
        </ol>
        <p><strong>Nota: 4 Semestres Maestr&iacute;a y 6 semestres Doctorado</strong><span style="font-weight: 400;">.</span></p>
        HTML;
        $operatingPlanSecondTemplate->section_5_guide = <<<'HTML'
        <p><span style="font-weight: 400;">Infraestructura Y Equipamiento Adecuado Al Cumplimiento De Sus Funciones (Aulas, Biblioteca, Laboratorios, Entre Otros)<br /></span></p>
        <p><span style="font-weight: 400;">Tener en cuenta lo siguiente seg&uacute;n modalidad a ofertar:</span></p>
        <ul>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Modalidad Presencial: La utilizaci&oacute;n y distribuci&oacute;n de los grupos debe ser seg&uacute;n los aforos de las aulas a utilizar y seg&uacute;n la cantidad de vacantes a ofertar.</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Para el caso Virtual tener en cuenta que las aulas virtuales no deben exceder de 50 alumnos.</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">D&iacute;as y Horario de dictado de clases&nbsp;</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">En caso de la modalidad presencial puede utilizar y programar el desarrollo de los programas de lunes a viernes, programando horas sincr&oacute;nicas o asincr&oacute;nicas, teniendo en cuenta las suspensiones de clases los fines de semana por motivos de examen de admisi&oacute;n.&nbsp; </span></li>
        </ul>
        <div><strong>Nota: </strong><span style="font-weight: 400;">El uso de Auditorios solo se puede ser de apoyo a una catedra con conferencias mas no para el dictado completo de la asignatura, se debe de respetar los aforos para no generar cierres del programa por no cumplir con las CBC.</span></div>
        HTML;
        $operatingPlanSecondTemplate->section_6_guide = <<<'HTML'
        <p><span style="font-weight: 400;">Verificaci&oacute;n De La Disponibilidad De Personal Docente Calificado Con Especialidad Para Dictar En El Programa Tabla 16,&nbsp; <br /></span></p>
        <p><span style="font-weight: 400;">El perfil docente debe ser definido, revisado y actualizado peri&oacute;dicamente por las universidades; adem&aacute;s de tener en cuenta la naturaleza y las particularidades de sus programas de estudio, debe considerar, entre otros, las siguientes capacidades:</span></p>
        <ul>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Capacidad de integrar las tecnolog&iacute;as de la informaci&oacute;n y la comunicaci&oacute;n en los procesos de ense&ntilde;anza-aprendizaje. Incluyen la capacidad de dise&ntilde;ar experiencias de aprendizaje efectivas, la capacidad de evaluar el aprendizaje de los estudiantes en entornos virtuales y la capacidad de adaptar la ense&ntilde;anza a las necesidades de los estudiantes.</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Capacidad de utilizar las tecnolog&iacute;as de la informaci&oacute;n y la comunicaci&oacute;n para comunicarse y colaborar eficazmente con los estudiantes, los compa&ntilde;eros de trabajo y otros profesionales.</span></li>
            <li style="font-weight: 400;"><span style="font-weight: 400;">Capacidad de adaptaci&oacute;n a los cambios tecnol&oacute;gicos.</span></li>
        </ul>
        <p><span style="font-weight: 400;">Adem&aacute;s de garantizar el cumplimiento del perfil docente, la universidad debe desarrollarlo y fortalecerlo, a trav&eacute;s de un adecuado seguimiento y acompa&ntilde;amiento.</span></p>
        HTML;
        $operatingPlanSecondTemplate->section_1_title = 'Perfil Postulante';
        $operatingPlanSecondTemplate->section_2_title = 'Informes e Inscripciones';
        $operatingPlanSecondTemplate->section_3_title = 'Evaluacion en el Proceso de Seleccion';
        $operatingPlanSecondTemplate->section_4_title = 'Oferta Educativa pr$opuestos en los Instrumentos de Planeamiento';
        $operatingPlanSecondTemplate->section_4_1_title = 'Justificación y necesidad del Programa y modalidad';
        $operatingPlanSecondTemplate->section_4_2_title = 'Plan de Financiamiento Económico';
        $operatingPlanSecondTemplate->section_5_title = 'Infrastructura y Equipamiento';
        $operatingPlanSecondTemplate->section_6_title = 'Verificación De Personal Docente';

        $operatingPlanSecondTemplate->caratula_code_latex = '';
        $operatingPlanSecondTemplate->section_1_code_latex = '';
        $operatingPlanSecondTemplate->section_1_text = '';
        $operatingPlanSecondTemplate->section_2_code_latex = '';
        $operatingPlanSecondTemplate->section_2_text = '';
        $operatingPlanSecondTemplate->section_3_code_latex = '';
        $operatingPlanSecondTemplate->section_3_text = '';
        $operatingPlanSecondTemplate->section_4_code_latex = '';
        $operatingPlanSecondTemplate->section_4_1_code_latex = '';
        $operatingPlanSecondTemplate->section_4_1_text = '';
        $operatingPlanSecondTemplate->section_4_2_code_latex = '';
        $operatingPlanSecondTemplate->section_4_2_text = '';
        $operatingPlanSecondTemplate->section_4_2_estudiantes_semestre = array();
        $operatingPlanSecondTemplate->section_4_2_flujo_ingresos = array();
        $operatingPlanSecondTemplate->section_4_2_flujo_egresos = array();
        $operatingPlanSecondTemplate->section_4_2_flujo_caja = array();
        $operatingPlanSecondTemplate->section_4_2_distribucion_ingresos = array();
        $operatingPlanSecondTemplate->section_5_code_latex = '';
        $operatingPlanSecondTemplate->section_5_necesidades_aula = array();
        $operatingPlanSecondTemplate->section_5_ratio_estudiantes = array();
        $operatingPlanSecondTemplate->section_5_ambientes = array();
        $operatingPlanSecondTemplate->section_5_ambientes_destinados = array();
        $operatingPlanSecondTemplate->section_6_code_latex = '';
        $operatingPlanSecondTemplate->section_6_listado_docentes = array();
        $operatingPlanSecondTemplate->section_6_requerimientos = array();

        return $operatingPlanSecondTemplate;
    }
}

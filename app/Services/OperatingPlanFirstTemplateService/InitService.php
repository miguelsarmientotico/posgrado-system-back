<?php

namespace App\Services\OperatingPlanFirstTemplateService;

use App\Http\Data\OperatingPlanFirstTemplateData;
use App\Schemes\OperatingPlanFirstTemplate;
use Illuminate\Database\Eloquent\Collection;

class InitService
{
    public function __construct(
        protected OperatingPlanFirstTemplate $operatingPlanFirstTemplateRepository
    )
    {}

    public function generateInitialScheme(OperatingPlanFirstTemplate $operatingPlanFirstTemplate): OperatingPlanFirstTemplate
    {
        $operatingPlanFirstTemplate->section_1_guide = <<<'HTML'
        <p style="text-align: justify;"><span style="font-size:10pt;font-family:'Century Gothic',sans-serif;">Informaci&oacute;n del programa, su finalidad, relaci&oacute;n de programa con los objetivos estrat&eacute;gicos de la universidad.</span></p>
        HTML;
        $operatingPlanFirstTemplate->section_1_1_guide = <<<'HTML'
        <p style="text-align: justify;"><span style="font-size:10pt;font-family:'Century Gothic',sans-serif;">Normas legales, ley universitaria, estatuto, reglamento de la Escuela de Posgrado, reglamento de Obtenci&oacute;n de Grado.</span></p>
        HTML;
        $operatingPlanFirstTemplate->section_1_2_guide = <<<'HTML'
        <p style="text-align: justify;">Organizaci&oacute;n acad&eacute;mica y administrativa de la unidad de posgrado y/o programa.<br>1.- Director(a)<br>2.- Coordinador<br>3.- Personal Administrativo</p>
        HTML;
        $operatingPlanFirstTemplate->section_1_3_guide = <<<'HTML'
        <p style="text-align: justify;">Deber&aacute; precisar con total transparencia que aspectos positivos y negativos tuvo el desarrollo del programa, realizando un cuadro de an&aacute;lisis FODA a&ntilde;o por a&ntilde;o,</p>
        HTML;
        $operatingPlanFirstTemplate->section_1_4_guide = <<<'HTML'
        <p style="text-align: justify;"><span style="font-size:10pt;font-family:'Century Gothic',sans-serif;">Se deben describir los beneficios que van a obtener los estudiantes al egresar del posgrado en los diferentes campos personal, laboral y formaci&oacute;n docente.&nbsp;</span></p>
        HTML;
        $operatingPlanFirstTemplate->section_2_1_guide = <<<'HTML'
        <p style="text-align: justify;">Debe de colocar el nombre de la denominaci&oacute;n del programa seg&uacute;n resoluci&oacute;n de licenciamiento</p>
        HTML;
        $operatingPlanFirstTemplate->section_2_2_guide = <<<'HTML'
        <p>De acuerdo al T&iacute;tulo II (de los grados acad&eacute;micos de maestro y doctor) del Reglamento General de Obtenci&oacute;n de Grados Acad&eacute;micos, T&iacute;tulo Profesional y segunda Especialidad de la Universidad Nacional de San Agust&iacute;n de Arequipa aprobado mediante la Resoluci&oacute;n de Consejo Universitario N&ordm; 0038-2024 con fecha 02 de febrero del 2024, para obtener el grado acad&eacute;mico de Maestro/Doctor.</p>
        <p>Debe de colocar el nombre de grado que se otorga seg&uacute;n resoluci&oacute;n de licenciamiento </p>
        HTML;
        $operatingPlanFirstTemplate->section_2_3_guide = <<<'HTML'
        <p>Resoluci&oacute;n de Consejo Universitario N&deg; xxxxxx fue emitida el dd/mm/aaaa, para la Creaci&oacute;n del Programa de &ldquo;XXXXXXXXXXX&rdquo;, que empez&oacute; a funcionar desde la fecha de inicio del programa, cuantos procesos de admisi&oacute;n tuvo, cantidad total de ingresantes y cantidad de graduandos.</p>
        HTML;
        $operatingPlanFirstTemplate->section_2_4_guide = <<<'HTML'
        <p>&nbsp;</p>
        <ul>
        <li><strong><span style="font-weight: 400;">Se debe indicar la fecha de creaci&oacute;n, Resoluci&oacute;n de creaci&oacute;n, r&eacute;gimen de estudios del programa</span>.</strong></li>
        <li><span style="font-weight: 400;">El r&eacute;gimen de estudios es Semestral para el programa xxxxxxxx, debiendo cumplir </span><strong>4 semestres en maestr&iacute;a y 6 semestres en doctorado </strong><span style="font-weight: 400;">alcanzando xx cr&eacute;ditos del plan de estudios.</span></li>
        <li><span style="font-weight: 400;">Cuadro comparativo con la cantidad de ingresantes, matriculados, egresados y graduados de los &uacute;ltimos 5 a&ntilde;os.</span></li>
        </ul>
        HTML;
        $operatingPlanFirstTemplate->section_2_5_guide = <<<'HTML'
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <p><span style="font-weight: 400;">Seg&uacute;n la modalidad de estudios a ofertar, debe desarrollar su plan de estudios asegurando las condiciones b&aacute;sicas de calidad (CBC), la sumilla del curso con contenidos &ldquo;internacionales&rdquo;.</span></p>
        <p><span style="font-weight: 400;">&iquest;Porque es viable la modalidad?</span></p>
        <p><span style="font-weight: 400;">&iquest;beneficios de la modalidad?</span></p>
        <p><span style="font-weight: 400;">Tener en cuenta para la modalidad a solicitar lo siguiente: <br /></span></p>
        <ol>
        <li><strong>PRESENCIAL: </strong><span style="font-weight: 400;">Donde las clases se desarrollan 80% presencial y 20% de cr&eacute;ditos virtuales m&aacute;ximo&nbsp;</span></li>
        <li><strong>SEMIPRESENCIAL</strong><span style="font-weight: 400;">: Donde las clases se desarrollan hasta un m&aacute;ximo de 60% de cr&eacute;ditos virtuales y 40% de cr&eacute;ditos presencial&nbsp;</span></li>
        <li><strong>A</strong> <strong>DISTANCIA</strong><span style="font-weight: 400;">: Donde las clases se desarrollan 100% virtual.</span></li>
        </ol>
        HTML;
        $operatingPlanFirstTemplate->section_2_6_guide = <<<'HTML'
        <p>&nbsp;</p>
        <p>Se&ntilde;alar 1 o m&aacute;s objetivos generales y objetivos espec&iacute;ficos m&iacute;nimo 5, alineados con las competencias, l&iacute;neas de investigaci&oacute;n y la modalidad.</p>
        HTML;
        $operatingPlanFirstTemplate->section_2_7_guide = <<<'HTML'
        <p>&nbsp;</p>
        <p><span style="font-weight: 400;">Considerar las siguientes competencias: (tomar como referencia las competencias mencionadas) deben colocar el enfoque al programa de cada competencia:</span></p>
        <ol>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Pensamiento anal&iacute;tico e innovaci&oacute;n</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Aprendizaje activo y estrategias de aprendizaje</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Resoluci&oacute;n de problemas complejos</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">An&aacute;lisis y pensamiento critico</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Creatividad, originalidad e iniciativa</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Liderazgo e influencia social</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Uso, monitoreo y control de tecnolog&iacute;a</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Dise&ntilde;o y programaci&oacute;n de tecnolog&iacute;a</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Resiliencia, tolerancia al estr&eacute;s y flexibilidad</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Razonamiento, resoluci&oacute;n de problemas e ideaci&oacute;n</span></li>
        </ol>
        HTML;
        $operatingPlanFirstTemplate->section_2_8_guide = <<<'HTML'
        <p><span style="font-weight: 400;">Describir las capacidades que tendr&aacute; el egresado al finalizar sus estudios, alineados a las l&iacute;neas de investigaci&oacute;n, objetivos y competencias del programa. <br /></span></p>
        HTML;
        $operatingPlanFirstTemplate->section_2_9_guide = <<<'HTML'
        El currículo se debe actualizar cada tres (3) años o cuando sea conveniente, según los avances científicos y tecnológicos, según Artículo 40 de la Ley Universitaria 30220, tomar en cuenta lo siguiente:

        Las Maestrías mínimo 48 créditos y Doctorados 64 créditos.
        Las asignaturas y plan curricular deben mantener la esencia del programa.
        Las asignaturas de Metodología deben ser Pre requisito para las asignaturas de Tesis.jkjk
        En planes de estudios donde se desarrolle más de una asignatura de tesis debe ser pre requisito Asignatura de tesis I para Asignatura de tesis II.
        En caso de las Modalidades a Distancia o Semipresencial deben indicar la cantidad de horas a utilizarse en presencial y/o Virtual.
        En caso de los programas que tienen la malla curricular similar deben tener como mínimo el 30% de creditaje relacionad a la especialidad en mención.
        Los programas con plan de estudios 2016 deben actualizar sus planes de estudios con carácter obligatorio.
        Nota:
        Las maestrías de investigación no deben exceder de 72 créditos.
        Los programas de Doctorados deben de ser netamente de investigación
        HTML;
        $operatingPlanFirstTemplate->section_2_10_guide = <<<'HTML'
        <p><span style="font-weight: 400;">El Programa de xxxxxxxx tiene una duraci&oacute;n de xx semestres acad&eacute;micos, con un total de xx cr&eacute;ditos. Cada asignatura tiene una cantidad de cr&eacute;ditos de x o x cr&eacute;ditos, con un total de XXXXX horas. (1 credito = 16 horas Acad&eacute;micas), (cada asignatura de especialidad es considera como 1 seminario y cada asignatura de tesis o investigaci&oacute;n es considera como seminario de tesis), se debe especificar cuantas horas y cr&eacute;ditos por semestre son presenciales y cuantas virtuales:</span></p>
        <p><strong>Primer Semestre</strong></p>
        <p><span style="font-weight: 400;">- 03 seminarios de 192 horas con un total de 12 cr&eacute;ditos</span></p>
        <p><strong>Segundo Semestre</strong></p>
        <p><span style="font-weight: 400;">- 03 seminarios de 192 horas con un total de 12 cr&eacute;ditos</span></p>
        <p><strong>Tercer Semestre</strong></p>
        <p><span style="font-weight: 400;">- 02 seminarios de 128 horas con un total de 08 cr&eacute;ditos</span></p>
        <p><span style="font-weight: 400;">- 01 seminario de tesis de 112 horas con un total de 07 cr&eacute;ditos</span></p>
        <p><strong>Cuarto Semestre</strong></p>
        <p><span style="font-weight: 400;">- 01 seminarios de 64 horas con un total de 04 cr&eacute;ditos</span></p>
        <p><span style="font-weight: 400;">- 01 seminario de tesis de 112 horas con un total de 07 cr&eacute;ditos</span></p>
        <p><strong>Quinto Semestre</strong></p>
        <p><span style="font-weight: 400;">- 01 seminario de tesis de 112 horas con un total de 07 cr&eacute;ditos</span></p>
        <p><strong>Sexto Semestre</strong></p>
        <p><span style="font-weight: 400;">- 01 seminario de tesis de 112 horas con un total de 07 cr&eacute;ditos</span></p>
        HTML;
        $operatingPlanFirstTemplate->section_2_11_guide = <<<'HTML'
        <p><span style="font-weight: 400;">Documento de la &uacute;ltima actualizaci&oacute;n del plan curricular.</span></p>
        HTML;
        $operatingPlanFirstTemplate->section_2_12_guide = <<<'HTML'
        <p><strong>NOTA:</strong><span style="font-weight: 400;"> Para el dictado 1 cr&eacute;dito equivale a 16 horas acad&eacute;micas, cada hora acad&eacute;mica es de 50 minutos</span><strong>, </strong><span style="font-weight: 400;">para todas las modalidades. </span></p>
        HTML;
        $operatingPlanFirstTemplate->section_2_13_guide = <<<'HTML'
        <p><span style="font-weight: 400;">Que hacen uso de materiales, recursos y metodolog&iacute;as especialmente dise&ntilde;ados para alcanzar objetivos de aprendizaje: <br /></span></p>
        <ul>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Desarrollo de nuevas herramientas y recursos educativos que sean m&aacute;s eficaces y atractivos para los estudiantes.</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Evaluaci&oacute;n de la efectividad de las estrategias y metodolog&iacute;as de ense&ntilde;anza.</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Desarrollo de programas de formaci&oacute;n y capacitaci&oacute;n para docentes que les permita adquirir competencias tecnol&oacute;gicas para la ense&ntilde;anza en entornos virtuales.</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Que materiales utilizan para el desarrollo y aprendizaje.</span></li>
        </ul>
        HTML;
        $operatingPlanFirstTemplate->section_2_14_guide = <<<'HTML'
        <p><span style="font-weight: 400;">Algunos de los m&eacute;todos que contribuyen a los prop&oacute;sitos antes indicados y que pueden ser utilizados en la ense&ntilde;anza aprendizaje de los Estudios son:</span></p>
        <ul>
        <li style="font-weight: 400;"><strong>El estudio de casos:</strong><span style="font-weight: 400;"> Analiza y discute situaciones documentadas de la vida real y fen&oacute;menos contextuales.</span></li>
        <li style="font-weight: 400;"><strong>El aprendizaje orientado a proyectos:</strong><span style="font-weight: 400;"> Planifican, implementan y eval&uacute;an proyectos donde resuelven problemas o proponen mejoras.</span></li>
        <li style="font-weight: 400;"><strong>El aprendizaje basado en investigaci&oacute;n:</strong><span style="font-weight: 400;"> Indagan a profundidad en sus disciplinas, basados en el m&eacute;todo cient&iacute;fico, bajo la supervisi&oacute;n de un docente. Conectan la investigaci&oacute;n con el aprendizaje de determinadas &aacute;reas de la carrera.</span></li>
        <li style="font-weight: 400;"><strong>El aprendizaje servicio:</strong><span style="font-weight: 400;"> Enlazan los conocimientos que adquieren en el aula con las necesidades para emprender esfuerzos que impacten positivamente en la sociedad. <br /></span></li>
        </ul>
        <p><strong>NOTA: </strong><span style="font-weight: 400;">Cu&aacute;l ser&aacute; la forma de evaluaci&oacute;n del aprendizaje impartido por los docentes.</span></p>
        HTML;
        $operatingPlanFirstTemplate->section_2_15_guide = <<<'HTML'
        <p><span style="font-weight: 400;">En caso se realicen evaluaciones a trav&eacute;s de entornos virtuales, se debe tener en cuenta, entre otros, lo siguiente: <br /></span></p>
        <ul>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Flexibles: pueden realizarse en diferentes momentos y lugares.</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Equitativa: permite evaluar a los estudiantes independientemente de su ubicaci&oacute;n o acceso a la tecnolog&iacute;a.</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Eficaz: permite evaluar con efectividad el aprendizaje y el desarrollo de competencias de los estudiantes.</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Alineada con los objetivos del programa de estudio: permite evaluar las competencias y conocimientos adquiridos por los estudiantes.</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Variada: permite usar una variedad de estrategias.</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Retro alimentadora: permite que los estudiantes obtengan retroalimentaci&oacute;n de su desempe&ntilde;o.</span></li>
        </ul>
        <p><span style="font-weight: 400;">Dentro de las formas de evaluaci&oacute;n se deben de considerar las rubricas y % de cada evaluaci&oacute;n, considerando:</span></p>
        <ul>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Evaluaci&oacute;n individual</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Evaluaci&oacute;n grupal&nbsp;</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Evaluaci&oacute;n Participativa <br /></span></li>
        </ul>
        <p><span style="font-weight: 400;">Evaluaci&oacute;n: conformada por foros, tareas, exposici&oacute;n individual o grupal, trabajo de investigaci&oacute;n, caso estudios o pr&aacute;cticas, ex&aacute;menes.</span></p>
        <ul>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Los foros y debates</span> <span style="font-weight: 400;">m&iacute;nimo 20%</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Examen </span> <span style="font-weight: 400;">%</span></li>
        <li><span style="font-weight: 400;">Las tareas, trabajos, otros:</span> <span style="font-weight: 400;">%</span></li>
        <li><span style="font-weight: 400;">Seminarios</span> <span style="font-weight: 400;">%</span></li>
        <li><span style="font-weight: 400;">Debates</span> <span style="font-weight: 400;">%</span></li>
        <li><span style="font-weight: 400;">Trabajo de investigaci&oacute;n</span> <span style="font-weight: 400;"> %</span></li>
        <li><span style="font-weight: 400;">Participaci&oacute;n oral</span> <span style="font-weight: 400;">%</span></li>
        <li><span style="font-weight: 400;">Otros</span> <span style="font-weight: 400;">%</span></li>
        <li style="font-weight: 400;"><span style="font-weight: 400;">Total: </span> <span style="font-weight: 400;">100%</span></li>
        </ul>
        <p><span style="font-weight: 400;">El docente tiene toda la facultad para ponderar los porcentajes de trabajos o tareas, as&iacute; como de los ex&aacute;menes, pero el peso de los foros siempre ser&aacute; de 20%.</span></p>
        <p><span style="font-weight: 400;">En los cursos de seminarios de tesis la nota promocional debe ser evaluada por la entrega del producto que conlleve a la tesis y seg&uacute;n las metas a alcanzar en la sumilla.&nbsp;</span></p>
        HTML;
        $operatingPlanFirstTemplate->section_2_16_guide = <<<'HTML'
        La malla curricular será evaluada por un grupo de interés para conocer la realidad y pertinencia del programa y que permita el acceso al campo laboral.
        <p><span style="font-weight: 400;">Malla curricular: debe ser revisada o actualizada cada tres a&ntilde;o, considerando que solo se puede modificar hasta el 30% de los cursos, si sobrepasa el porcentaje SUNEDU lo considera como programa nuevo; el curso que por su naturaleza sea ofertado en m&aacute;s de un ciclo o semestre debe considerarse el prerrequisito, (ej. Seminario de tesis I es prerrequisito dej Seminario II); para el curso de metodolog&iacute;a de la investigaci&oacute;n debe considerarse que el docente asignado al curso tenga como m&iacute;nimo una publicaci&oacute;n de un art&iacute;culo en una revista indexada.</span></p>
        <p><span style="font-weight: 400;">La malla curricular ser&aacute; evaluada por un grupo de inter&eacute;s para conocer la realidad y pertinencia del programa y que permita el acceso al campo laboral.</span></p>
        HTML;
        $operatingPlanFirstTemplate->section_3_guide = <<<'HTML'
        <p><span style="font-weight: 400;">Las l&iacute;neas de investigaci&oacute;n deben contener el concepto de cada l&iacute;nea, a su vez deben de estar en relaci&oacute;n a los objetivos, competencias y perfil del egresado del programa y deben alinearse a las L&iacute;neas de investigaci&oacute;n aprobadas por la Universidad con Resoluci&oacute;n de Consejo Universitario N&deg; 0246-2022 de fecha 30 de mayo del 2022. (Se adjunta documento)</span></p>
        <ol>
        <li><span style="font-weight: 400;">L&iacute;nea de Investigaci&oacute;n 1</span></li>
        <li><span style="font-weight: 400;">L&iacute;nea de Investigaci&oacute;n 2</span></li>
        <li><span style="font-weight: 400;">L&iacute;nea de Investigaci&oacute;n 3</span></li>
        <li><span style="font-weight: 400;">L&iacute;nea de Investigaci&oacute;n <strong>4</strong></span></li>
        <li><strong><span style="font-weight: 400;">L&iacute;nea de Investigaci&oacute;n 5</span></strong></li>
        </ol>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        HTML;
        //Titulos
        $operatingPlanFirstTemplate->section_1_title = 'Presentacion';
        $operatingPlanFirstTemplate->section_1_1_title = 'Base Legal';
        $operatingPlanFirstTemplate->section_1_2_title = 'Organigrama';
        $operatingPlanFirstTemplate->section_1_3_title = 'Analisis Situacional del Programa';
        $operatingPlanFirstTemplate->section_1_4_title = 'Beneficios de optar por la Maestria';
        $operatingPlanFirstTemplate->section_2_title = 'Plan de Estudios';
        $operatingPlanFirstTemplate->section_2_1_title = 'Denominacion del Programa de Maestria';
        $operatingPlanFirstTemplate->section_2_2_title = 'Denominacion del Grado que se otorga';
        $operatingPlanFirstTemplate->section_2_3_title = 'Resolucion de Creacion y fecha de creacion del programa';
        $operatingPlanFirstTemplate->section_2_4_title = 'Funcionamiento';
        $operatingPlanFirstTemplate->section_2_5_title = 'Modalidad de Estudios';
        $operatingPlanFirstTemplate->section_2_6_title = 'Objetivos Academicos';
        $operatingPlanFirstTemplate->section_2_7_title = 'Competencias';
        $operatingPlanFirstTemplate->section_2_8_title = 'Perfil del Egresado/Graduado';
        $operatingPlanFirstTemplate->section_2_9_title = 'Estructura Curricular';
        $operatingPlanFirstTemplate->section_2_10_title = 'Duracion del Programa en Anios';
        $operatingPlanFirstTemplate->section_2_11_title = 'Documento de Actualizacion del Plan Curricular';
        $operatingPlanFirstTemplate->section_2_12_title = 'Plan de Estudios';
        $operatingPlanFirstTemplate->section_2_13_title = 'Estrategias de ensenanza y aprendizaje';
        $operatingPlanFirstTemplate->section_2_14_title = 'Metodos de Ensenanza';
        $operatingPlanFirstTemplate->section_2_15_title = 'Metodologia de Evaluacion';
        $operatingPlanFirstTemplate->section_2_16_title = 'Malla Curricular Tabla y Sumillas';
        $operatingPlanFirstTemplate->section_2_16_1_title = 'Malla Curricular';
        $operatingPlanFirstTemplate->section_2_16_2_title = 'Sumillas';
        $operatingPlanFirstTemplate->section_3_title = 'Linea de Investigacion del Programa';

        //Objetos
        $operatingPlanFirstTemplate->section_1_3_foda = [
            'fortalezas' => [],
            'oportunidades' => [],
            'debilidades' => [],
            'amenazas' => []
        ];
        $operatingPlanFirstTemplate->section_1_4_beneficios = [
            'personal' => [],
            'laboral' => [],
            'formacion_docente' => [],
        ];
        $operatingPlanFirstTemplate->section_2_1_programa = [
            'codigo' => '',
            'nombre' => '',
            'facultad' => '',
            'local' => '',
        ];
        $operatingPlanFirstTemplate->section_2_2_grado = [
            'denominacion_programa' => '',
            'denominacion_grado' => '',
        ];
        $operatingPlanFirstTemplate->section_2_4_funcionamiento_list = array();
        $operatingPlanFirstTemplate->section_2_6_objetivos = [
            'objetivos_generales' => [],
            'objetivos_especificos' => [],
        ];
        $operatingPlanFirstTemplate->section_2_7_competencias = array();
        $operatingPlanFirstTemplate->section_2_7_asignaturas_competencias = array();
        $operatingPlanFirstTemplate->section_2_11_actualizacion = array();
        $operatingPlanFirstTemplate->section_2_12_denominacion = [
            'nombre_programa' => '',
            'denominacion_grado' => '',
        ];
        $operatingPlanFirstTemplate->section_2_12_plan_estudios = array();
        $operatingPlanFirstTemplate->section_2_13_estrategias = array();
        $operatingPlanFirstTemplate->section_2_16_2_sumillas = array();
        $operatingPlanFirstTemplate->section_3_linea_investigaciones = array();
        $operatingPlanFirstTemplate->section_3_linea_investigacion_with_docente = array();

        $operatingPlanFirstTemplate->caratula_code_latex = '';
        $operatingPlanFirstTemplate->section_1_code_latex = '';
        $operatingPlanFirstTemplate->section_1_text = '';
        $operatingPlanFirstTemplate->section_1_1_code_latex = '';
        $operatingPlanFirstTemplate->section_1_1_text = '';
        $operatingPlanFirstTemplate->section_1_2_code_latex = '';
        $operatingPlanFirstTemplate->section_1_2_text = '';
        $operatingPlanFirstTemplate->section_1_2_path = '';
        $operatingPlanFirstTemplate->section_1_3_code_latex = '';
        $operatingPlanFirstTemplate->section_1_4_code_latex = '';
        $operatingPlanFirstTemplate->section_2_code_latex = '';
        $operatingPlanFirstTemplate->section_2_1_code_latex = '';
        $operatingPlanFirstTemplate->section_2_2_code_latex = '';
        $operatingPlanFirstTemplate->section_2_3_code_latex = '';
        $operatingPlanFirstTemplate->section_2_3_text = '';
        $operatingPlanFirstTemplate->section_2_4_code_latex = '';
        $operatingPlanFirstTemplate->section_2_4_text = '';
        $operatingPlanFirstTemplate->section_2_5_code_latex = '';
        $operatingPlanFirstTemplate->section_2_5_text = '';
        $operatingPlanFirstTemplate->section_2_6_code_latex = '';
        $operatingPlanFirstTemplate->section_2_7_code_latex = '';
        $operatingPlanFirstTemplate->section_2_8_code_latex = '';
        $operatingPlanFirstTemplate->section_2_8_text = '';
        $operatingPlanFirstTemplate->section_2_9_code_latex = '';
        $operatingPlanFirstTemplate->section_2_9_text = '';
        $operatingPlanFirstTemplate->section_2_10_code_latex = '';
        $operatingPlanFirstTemplate->section_2_10_text = '';
        $operatingPlanFirstTemplate->section_2_11_code_latex = '';
        $operatingPlanFirstTemplate->section_2_11_path = '';
        $operatingPlanFirstTemplate->section_2_12_code_latex = '';
        $operatingPlanFirstTemplate->section_2_13_code_latex = '';
        $operatingPlanFirstTemplate->section_2_13_text = '';
        $operatingPlanFirstTemplate->section_2_14_code_latex = '';
        $operatingPlanFirstTemplate->section_2_14_text = '';
        $operatingPlanFirstTemplate->section_2_15_code_latex = '';
        $operatingPlanFirstTemplate->section_2_15_text = '';
        $operatingPlanFirstTemplate->section_2_16_code_latex = '';
        $operatingPlanFirstTemplate->section_2_16_text = '';
        $operatingPlanFirstTemplate->section_2_16_1_code_latex = '';
        $operatingPlanFirstTemplate->section_2_16_1_path = '';
        $operatingPlanFirstTemplate->section_2_16_2_code_latex = '';
        $operatingPlanFirstTemplate->section_3_code_latex = '';

        return $operatingPlanFirstTemplate;
    }
}

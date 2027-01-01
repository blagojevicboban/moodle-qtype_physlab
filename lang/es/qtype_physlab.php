<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for component 'qtype_physlab', language 'es'.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Pistas de Lab Tutor';
$string['aihints_desc'] = 'Permitir que los estudiantes pidan pistas progresivas a Lab Tutor en esta pregunta';
$string['aihints_help'] = 'Cuando está activado y la extensión opcional Lab Tutor (local_labtutor) está activa en el sitio, los estudiantes pueden pedir pistas progresivas sin ver la solución.';
$string['answer'] = 'Respuesta correcta';
$string['answer_help'] = 'El número esperado en la unidad indicada abajo, por ejemplo 20 o 1.6e-19, o una fórmula de los parámetros, por ejemplo m*g*sin(alpha*pi()/180). Las fórmulas usan punto decimal y las funciones sin, cos, tan (en radianes), sqrt, ln, log, exp, abs y pi().';
$string['answerwithunit'] = 'Respuesta (número y unidad):';
$string['correctansweris'] = 'La respuesta correcta es: {$a}';
$string['draw_aria'] = 'Área de dibujo';
$string['draw_clear'] = 'Limpiar';
$string['draw_correctis'] = 'La gráfica esperada:';
$string['draw_feedback'] = 'Su gráfica coincide con la esperada en {$a->hit} de {$a->total} puntos.';
$string['draw_hint'] = 'Haga clic en el gráfico para añadir un punto, arrástrelo para moverlo, haga doble clic para eliminarlo. Los puntos se unen con segmentos rectos.';
$string['draw_summary'] = 'Una gráfica de {$a} puntos';
$string['draw_text'] = 'El dibujo como texto';
$string['draw_undo'] = 'Deshacer';
$string['error_answer'] = 'Escriba la respuesta solo como número (9.81 o 1.6e-19) o como fórmula de los parámetros que dé un número para todos sus valores; la unidad va en su propio campo.';
$string['error_draw_broken'] = 'No se puede calcular la gráfica esperada de esta pregunta.';
$string['error_draw_empty'] = 'Dibuje la gráfica: haga clic en el plano para colocar al menos dos puntos.';
$string['error_fbd_broken'] = 'No se pueden calcular las fuerzas esperadas de esta pregunta.';
$string['error_fbd_empty'] = 'Dibuje al menos una fuerza.';
$string['error_forces'] = 'Escriba una fuerza por línea como "tipo; ángulo" o "tipo; ángulo; magnitud" con un tipo conocido y fórmulas válidas para todos los valores de los parámetros; el ángulo del plano inclinado debe estar entre 0 y 85.';
$string['error_graphpoints'] = 'Escriba un punto por línea como "x; y" (números o fórmulas de los parámetros), al menos 2 y como máximo {$a} puntos, sin que x retroceda.';
$string['error_placeholder'] = 'Estos marcadores no corresponden a ningún parámetro: {$a}.';
$string['error_poechoices'] = 'Escriba al menos dos explicaciones, una por línea, y marque las correctas con *.';
$string['error_preset_lab'] = 'Elija uno de los ejercicios de laboratorio.';
$string['error_preset_poe'] = 'Elija un ejercicio con predicción.';
$string['error_tolerance'] = 'Escriba la tolerancia como número (en la unidad de la pregunta) o como porcentaje, por ejemplo 0.1 o 2%.';
$string['error_tolerance_offset'] = 'Para una temperatura en °C use una tolerancia absoluta, por ejemplo 0.3.';
$string['error_unit'] = 'Esta unidad no se reconoce. Use símbolos del SI como m/s, m/s^2, kJ/(kg*K), °C o kWh.';
$string['fbd_body'] = 'cuerpo';
$string['fbd_correctis'] = 'Las fuerzas esperadas: {$a}';
$string['fbd_feedback'] = 'Fuerzas correctas: {$a->right} de {$a->total}; fuerzas que no deberían estar: {$a->extra}.';
$string['fbd_hint'] = 'Elija el tipo de fuerza y arrastre desde el centro del cuerpo en la dirección de la fuerza. Una flecha más larga representa una fuerza mayor.';
$string['fbd_kind'] = 'Tipo de fuerza';
$string['fbd_remove'] = 'Eliminar';
$string['fbd_summary'] = 'Fuerzas: {$a}';
$string['feedback_number'] = 'El número es correcto, pero la unidad falta o es incorrecta.';
$string['feedback_unit'] = 'Revise la unidad: su respuesta mide otra magnitud o falta la unidad.';
$string['feedback_unparsed'] = 'No se pudo leer la respuesta. Escriba un número y una unidad, por ejemplo 20 m/s o 1,6·10^-19 C.';
$string['force_applied'] = 'fuerza aplicada';
$string['force_buoyancy'] = 'empuje';
$string['force_drag'] = 'arrastre';
$string['force_electric'] = 'fuerza eléctrica';
$string['force_friction'] = 'rozamiento';
$string['force_magnetic'] = 'fuerza magnética';
$string['force_normal'] = 'fuerza normal';
$string['force_spring'] = 'fuerza elástica';
$string['force_tension'] = 'tensión';
$string['force_weight'] = 'peso';
$string['forces'] = 'Fuerzas esperadas';
$string['forces_help'] = 'Una fuerza por línea como "tipo; ángulo; tamaño". El tipo es weight, normal, friction, applied, tension, buoyancy, drag, spring, electric o magnetic. El ángulo está en grados desde el eje x en sentido antihorario (0 derecha, 90 arriba, 270 abajo), como número o fórmula. El tamaño es opcional (número o fórmula); si se indica, se comparan las longitudes de las flechas (la mayor es 1). Una línea "scene; flat" dibuja el suelo bajo el cuerpo, "scene; incline; alpha" un plano inclinado de ángulo alpha en grados (0 a 85). Ejemplo de un bloque en plano inclinado:

    scene; incline; alpha
    weight; 270; 1
    normal; 90 + alpha; cos(alpha*pi()/180)
    friction; alpha; sin(alpha*pi()/180)

Las direcciones se comprueban con margen de 15 grados. Una fuerza sobrante descuenta medio punto de una fuerza.';
$string['graphheader'] = 'Gráfica para leer';
$string['graphpoints'] = 'Puntos de la gráfica';
$string['graphpoints_help'] = 'Déjelo vacío si no hay gráfica. De lo contrario, un punto por línea como "x; y"; los puntos se unen con segmentos rectos, por ejemplo una gráfica v-t:

    0; 0
    2; v
    6; v
    8; 0

x e y pueden ser fórmulas de los parámetros. La gráfica se dibuja en el servidor con los valores del intento debajo del texto de la pregunta.';
$string['graphxlabel'] = 'Etiqueta del eje x';
$string['graphxlabel_help'] = 'Nombre y unidad de cada eje, por ejemplo "t (s)" y "v (m/s)". Se pueden usar marcadores como {m}.';
$string['graphylabel'] = 'Etiqueta del eje y';
$string['lab_measurefirst'] = 'Mida primero: la tabla de medidas está vacía.';
$string['lab_result'] = 'El resultado de sus medidas válidas: {$a}.';
$string['lab_summary'] = '{$a->rows} medidas; resultado: {$a->answer}';
$string['lab_table'] = 'El ejercicio rellena la tabla al medir; también puede pegar una tabla copiada de él.';
$string['lab_tablesummary'] = 'Tabla de medidas ({$a} filas)';
$string['lab_valid'] = 'Medidas válidas: {$a->valid} de {$a->total} (el ejercicio necesita al menos {$a->min}).';
$string['labresult_lab-energy-pendulum'] = 'Su resultado: media de Ek / Ep =';
$string['labresult_lab-g-pendulum'] = 'Su resultado: g =';
$string['labresult_lab-laser-divergence'] = 'Su resultado: divergencia θ =';
$string['labresult_lab-mixing-water'] = 'Su resultado: media de Tmix − Tcalc =';
$string['labresult_lab-ohm'] = 'Su resultado: R =';
$string['labresult_lab-reaction-time'] = 'Su resultado: tiempo de reacción medio =';
$string['labresult_lab-salt-freezing'] = 'Su resultado: pendiente de T frente a la sal, en °C·kg/g =';
$string['labresult_lab-tangent-galvanometer'] = 'Su resultado: campo horizontal terrestre Bh =';
$string['labresult_measure-ruler'] = 'Su resultado: longitud media =';
$string['labresult_measure-stopwatch'] = 'Su resultado: tiempo medio de caída =';
$string['mode'] = 'Tipo';
$string['mode_draw'] = 'Dibujar una gráfica';
$string['mode_fbd'] = 'Dibujar las fuerzas sobre un cuerpo';
$string['mode_help'] = 'Número con unidad: la respuesta es un número con unidad comprobado en el servidor.

Ejercicio de laboratorio: el estudiante realiza uno de los ejercicios de laboratorio de PhysLab en la pregunta. Cada fila de la tabla de medidas se comprueba con los valores ocultos del intento (por ejemplo la resistencia desconocida) y la precisión de los instrumentos; el resultado debe coincidir con las filas válidas.

Predecir, observar, explicar: el estudiante fija una predicción en el ejercicio, lo ejecuta y luego elige la explicación. Solo se califica la explicación; la predicción se guarda con la respuesta.';
$string['mode_lab'] = 'Ejercicio de laboratorio';
$string['mode_numeric'] = 'Número con unidad';
$string['mode_poe'] = 'Predecir, observar, explicar';
$string['modeheader'] = 'Tipo de pregunta';
$string['params'] = 'Parámetros';
$string['params_formula'] = 'Línea {$a}: no se puede leer la fórmula.';
$string['params_help'] = 'Cada intento recibe sus propios valores. Una definición por línea:

* m = 2 .. 10 step 0.5: un valor de 2 a 10 en pasos de 0.5 (paso 1 si se omite);
* mu = {0.1, 0.2, 0.25}: uno de los valores listados;
* a = 9.81*sin(alpha*pi()/180): una fórmula de los parámetros anteriores.

Los nombres van en minúsculas (una letra, seguida de letras, dígitos o _). En el texto de la pregunta, {m} muestra el valor y {a:2} lo muestra con 2 decimales. La respuesta correcta puede ser una fórmula de los parámetros.';
$string['params_list'] = 'Línea {$a}: una lista son números entre llaves, por ejemplo {0.1, 0.2}.';
$string['params_range'] = 'Línea {$a}: un rango crece (de min a max) con paso positivo y como máximo 100000 valores.';
$string['params_syntax'] = 'Línea {$a}: escriba nombre = valor, por ejemplo m = 2 .. 10 step 0.5.';
$string['params_toomany'] = 'Como máximo 30 parámetros.';
$string['params_twice'] = 'Línea {$a}: este nombre ya está definido.';
$string['params_value'] = 'Una fórmula no da un número para algunos valores (división por cero, raíz cuadrada de número negativo o nombre no definido arriba).';
$string['paramsheader'] = 'Valores por estudiante';
$string['physlabheader'] = 'Respuesta';
$string['pleaseenteranswer'] = 'Por favor, introduzca una respuesta.';
$string['pluginname'] = 'PhysLab';
$string['pluginname_help'] = 'Una pregunta de física comprobada en el servidor. Número con unidad: se acepta y convierte cualquier unidad del mismo tipo (72 km/h equivale a 20 m/s); cada intento puede tener sus propios valores y una gráfica para leer. Ejercicio de laboratorio: el estudiante mide en un ejercicio PhysLab; se comprueban las medidas y el resultado. Predecir, observar, explicar: el estudiante predice, observa y elige la explicación.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'Añadir una pregunta PhysLab';
$string['pluginnameediting'] = 'Editar una pregunta PhysLab';
$string['pluginnamesummary'] = 'Una pregunta de física comprobada en el servidor: número con unidad (con valores propios por estudiante y gráfica para leer), ejercicio de laboratorio con medidas, o predecir, observar, explicar.';
$string['poe_choose'] = 'Elija una explicación.';
$string['poe_correctis'] = 'La explicación correcta: {$a}';
$string['poe_explain'] = 'Explique lo que observó: ¿qué explicación es correcta?';
$string['poe_runfirst'] = 'Primero fije su predicción en el ejercicio y ejecute el experimento.';
$string['poe_summary'] = 'Predicción {$a->prediction}; explicación: {$a->choice}';
$string['poechoices'] = 'Explicaciones';
$string['poechoices_help'] = 'Una explicación por línea; las correctas empiezan con *, por ejemplo:

    *En lo alto solo el peso mantiene el carro en el círculo, así que v² = g R allí.
    El carro solo necesita llegar a la parte superior del rizo, así que 2 R basta.

El ejercicio no muestra su propia explicación en la pregunta.';
$string['preset'] = 'Ejercicio';
$string['preset_help'] = 'El ejercicio PhysLab mostrado debajo del texto de la pregunta, con la semilla del intento: cada estudiante recibe sus propios valores ocultos y ruido de medición.';
$string['preset_none'] = 'Ninguno';
$string['preview_answer'] = 'Respuesta esperada';
$string['preview_btn'] = 'Probar ejemplo';
$string['preview_error'] = 'No se pudo evaluar el ejemplo.';
$string['preview_forces'] = 'Fuerzas esperadas';
$string['preview_params'] = 'Valores de ejemplo';
$string['privacy:metadata'] = 'El tipo de pregunta PhysLab no almacena ningún dato personal más allá del motor de preguntas.';
$string['tableweight'] = 'Nota para la tabla de medidas';
$string['tableweight_help'] = 'Parte de la nota correspondiente a las medidas: la proporción de filas válidas, reducida si hay menos filas de las necesarias (por ejemplo 6 en la ley de Ohm). El resto de la nota es para el resultado. La tolerancia del resultado está en Respuesta.';
$string['tolerance'] = 'Tolerancia';
$string['tolerance_help'] = 'Cuánto puede alejarse la respuesta de la correcta: un número en la unidad de la pregunta (0.1) o un porcentaje de la respuesta correcta (2%). Vacío significa exacto salvo redondeo.';
$string['unit'] = 'Unidad';
$string['unit_help'] = 'La unidad de la respuesta correcta, con símbolos y prefijos del SI: m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Déjelo vacío para un número puro.';
$string['unitfraction'] = 'Número correcto, unidad ausente o errónea';
$string['unitfraction_help'] = 'Parte de la nota para una respuesta cuyo número es correcto en la unidad de la pregunta pero cuya unidad falta o mide otra cosa.';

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
 * Language strings for qtype_physlab, language 'en'.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['aihints'] = 'Lab Tutor hints';
$string['aihints_desc'] = 'Allow students to ask Lab Tutor for progressive hints on this question';
$string['aihints_help'] = 'When enabled and the optional Lab Tutor plugin (local_labtutor) is active on the site, students may ask for progressive hints without seeing the solution.';
$string['answer'] = 'Correct answer';
$string['answer_help'] = 'The expected number in the unit below, for example 20 or 1.6e-19, or a formula of the parameters, for example m*g*sin(alpha*pi()/180). Formulas use a decimal point and the functions sin, cos, tan (in radians), sqrt, ln, log, exp, abs and pi().';
$string['answerwithunit'] = 'Answer (number and unit):';
$string['correctansweris'] = 'The correct answer is: {$a}';
$string['draw_aria'] = 'Drawing area';
$string['draw_clear'] = 'Clear';
$string['draw_correctis'] = 'The expected graph:';
$string['draw_feedback'] = 'Your graph agrees with the expected one at {$a->hit} of {$a->total} places.';
$string['draw_hint'] = 'Click in the plot to put a point, drag a point to move it, double-click a point to remove it. The points are joined by straight lines.';
$string['draw_summary'] = 'A graph of {$a} points';
$string['draw_text'] = 'The drawing as text';
$string['draw_undo'] = 'Undo';
$string['error_answer'] = 'Write the answer as a number only (9.81 or 1.6e-19) or as a formula of the parameters that gives a number for all their values; the unit goes in its own field.';
$string['error_draw_broken'] = 'The expected graph of this question cannot be computed.';
$string['error_draw_empty'] = 'Draw the graph: click in the plot to put at least two points.';
$string['error_fbd_broken'] = 'The expected forces of this question cannot be computed.';
$string['error_fbd_empty'] = 'Draw at least one force.';
$string['error_forces'] = 'Write the forces one per line as "kind; angle" or "kind; angle; size" with a known kind and formulas that work for every value of the parameters; the incline angle must be 0 to 85.';
$string['error_graphpoints'] = 'Write one point per line as "x; y" (numbers or formulas of the parameters), at least 2 and at most {$a} points, with x never going backwards.';
$string['error_placeholder'] = 'These placeholders name no parameter: {$a}.';
$string['error_poechoices'] = 'Write at least two explanations, one per line, and mark the correct ones with *.';
$string['error_preset_lab'] = 'Choose one of the laboratory exercises.';
$string['error_preset_poe'] = 'Choose an exercise with a prediction.';
$string['error_tolerance'] = 'Write the tolerance as a number (in the unit of the question) or as a percentage, for example 0.1 or 2%.';
$string['error_tolerance_offset'] = 'For a temperature in °C use an absolute tolerance, for example 0.3.';
$string['error_unit'] = 'This unit is not known. Use SI symbols such as m/s, m/s^2, kJ/(kg*K), °C or kWh.';
$string['fbd_body'] = 'body';
$string['fbd_correctis'] = 'The expected forces: {$a}';
$string['fbd_feedback'] = 'Forces right: {$a->right} of {$a->total}; forces that should not be there: {$a->extra}.';
$string['fbd_hint'] = 'Choose the kind of force, then drag from the middle of the body in the direction of the force. A longer arrow is a larger force.';
$string['fbd_kind'] = 'Kind of force';
$string['fbd_remove'] = 'Remove';
$string['fbd_summary'] = 'Forces: {$a}';
$string['feedback_number'] = 'The number is right, but the unit is missing or wrong.';
$string['feedback_unit'] = 'Check the unit: your answer measures something else, or the unit is missing.';
$string['feedback_unparsed'] = 'The answer could not be read. Write a number and a unit, for example 20 m/s or 1,6·10^-19 C.';
$string['force_applied'] = 'applied force';
$string['force_buoyancy'] = 'buoyancy';
$string['force_drag'] = 'drag';
$string['force_electric'] = 'electric force';
$string['force_friction'] = 'friction';
$string['force_magnetic'] = 'magnetic force';
$string['force_normal'] = 'normal force';
$string['force_spring'] = 'spring force';
$string['force_tension'] = 'tension';
$string['force_weight'] = 'weight';
$string['forces'] = 'Expected forces';
$string['forces_help'] = 'One force per line as "kind; angle; size". The kind is one of weight, normal, friction, applied, tension, buoyancy, drag, spring, electric or magnetic. The angle is in degrees from the x axis, counterclockwise (0 to the right, 90 up, 270 down), a number or a formula of the parameters. The size is optional: a number or formula, and if it is given the lengths of the arrows are compared with it (the longest force is 1). A line "scene; flat" draws the ground under the body, "scene; incline; alpha" an incline of the angle alpha in degrees (0 to 85). For example a block on an incline:

    scene; incline; alpha
    weight; 270; 1
    normal; 90 + alpha; cos(alpha*pi()/180)
    friction; alpha; sin(alpha*pi()/180)

The directions are checked within 15 degrees. A force that should not be there costs half a mark of one force.';
$string['graphheader'] = 'Graph to read from';
$string['graphpoints'] = 'Points of the graph';
$string['graphpoints_help'] = 'Leave empty for no graph. Otherwise one point per line as "x; y"; the points are joined by straight lines, for example a v-t graph:

    0; 0
    2; v
    6; v
    8; 0

x and y may be formulas of the parameters. The graph is drawn on the server with the values of the attempt, under the question text.';
$string['graphxlabel'] = 'Label of the x axis';
$string['graphxlabel_help'] = 'The name and unit of each axis, for example "t (s)" and "v (m/s)". Placeholders such as {m} may be used.';
$string['graphylabel'] = 'Label of the y axis';
$string['lab_measurefirst'] = 'Measure first: the table of measurements is empty.';
$string['lab_result'] = 'The result of your valid measurements: {$a}.';
$string['lab_summary'] = '{$a->rows} measurements; result: {$a->answer}';
$string['lab_table'] = 'The exercise fills in the table as you measure; you may also paste a table copied from it.';
$string['lab_tablesummary'] = 'Table of measurements ({$a} rows)';
$string['lab_valid'] = 'Valid measurements: {$a->valid} of {$a->total} (the exercise needs at least {$a->min}).';
$string['labresult_lab-energy-pendulum'] = 'Your result: mean of Ek / Ep =';
$string['labresult_lab-g-pendulum'] = 'Your result: g =';
$string['labresult_lab-laser-divergence'] = 'Your result: the divergence θ =';
$string['labresult_lab-mixing-water'] = 'Your result: mean of Tmix − Tcalc =';
$string['labresult_lab-ohm'] = 'Your result: R =';
$string['labresult_lab-reaction-time'] = 'Your result: mean reaction time =';
$string['labresult_lab-salt-freezing'] = 'Your result: slope of T against the salt, in °C·kg/g =';
$string['labresult_lab-tangent-galvanometer'] = 'Your result: the horizontal field of the Earth Bh =';
$string['labresult_measure-ruler'] = 'Your result: mean length =';
$string['labresult_measure-stopwatch'] = 'Your result: mean time of the fall =';
$string['mode'] = 'Kind';
$string['mode_draw'] = 'Draw a graph';
$string['mode_fbd'] = 'Draw the forces on a body';
$string['mode_help'] = 'Number with a unit: the answer is a number with a unit, checked on the server.

Laboratory exercise: the student does one of the laboratory exercises of PhysLab in the question. Each row of the table of measurements is checked against the hidden values of the attempt (for example the unknown resistor) and the accuracy of the instruments; the result must agree with the valid rows.

Predict, observe, explain: the student locks a prediction in the exercise, runs it, and then chooses the explanation. Only the explanation is graded; the prediction is kept with the response.';
$string['mode_lab'] = 'Laboratory exercise';
$string['mode_numeric'] = 'Number with a unit';
$string['mode_poe'] = 'Predict, observe, explain';
$string['modeheader'] = 'Kind of question';
$string['params'] = 'Parameters';
$string['params_formula'] = 'Line {$a}: the formula cannot be read.';
$string['params_help'] = 'Each attempt gets its own values. One definition per line:

* m = 2 .. 10 step 0.5: a value from 2 to 10 in steps of 0.5 (step 1 if not given);
* mu = {0.1, 0.2, 0.25}: one of the listed values;
* a = 9.81*sin(alpha*pi()/180): a formula of the parameters above.

Names are lowercase (a letter, then letters, digits or _). In the question text, {m} shows the value and {a:2} shows it with 2 decimals. The correct answer may be a formula of the parameters.';
$string['params_list'] = 'Line {$a}: a list is numbers in braces, for example {0.1, 0.2}.';
$string['params_range'] = 'Line {$a}: a range goes up (from min to max) with a positive step and at most 100000 values.';
$string['params_syntax'] = 'Line {$a}: write name = value, for example m = 2 .. 10 step 0.5.';
$string['params_toomany'] = 'At most 30 parameters.';
$string['params_twice'] = 'Line {$a}: this name is already defined.';
$string['params_value'] = 'A formula gives no number for some values (division by zero, a square root of a negative number, or a name not defined above).';
$string['paramsheader'] = 'Per-student values';
$string['physlabheader'] = 'Answer';
$string['pleaseenteranswer'] = 'Please enter an answer.';
$string['pluginname'] = 'PhysLab';
$string['pluginname_help'] = 'A physics question checked on the server. Number with a unit: any unit of the same kind is accepted and converted, 72 km/h is the same as 20 m/s; each attempt may get its own values and a graph to read from. Laboratory exercise: the student measures in a PhysLab exercise; the measurements and the result are checked. Predict, observe, explain: the student predicts and observes in an exercise and chooses the explanation.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'Adding a PhysLab question';
$string['pluginnameediting'] = 'Editing a PhysLab question';
$string['pluginnamesummary'] = 'A physics question checked on the server: a number with a unit (with its own values for each student and a graph to read from), a laboratory exercise with its measurements, or predict, observe, explain.';
$string['poe_choose'] = 'Choose an explanation.';
$string['poe_correctis'] = 'The correct explanation: {$a}';
$string['poe_explain'] = 'Explain what you observed: which explanation is right?';
$string['poe_runfirst'] = 'First lock your prediction in the exercise and run the experiment.';
$string['poe_summary'] = 'Prediction {$a->prediction}; explanation: {$a->choice}';
$string['poechoices'] = 'Explanations';
$string['poechoices_help'] = 'One explanation per line; the correct ones start with *, for example:

    *At the top the weight alone keeps the cart on the circle, so v² = g R there.
    The cart needs to reach the top of the loop, so 2 R is enough.

The exercise does not show its own explanation in the question.';
$string['preset'] = 'Exercise';
$string['preset_help'] = 'The PhysLab exercise shown under the question text, with the seed of the attempt: every student gets their own hidden values and measurement noise.';
$string['preset_none'] = 'None';
$string['preview_answer'] = 'Expected answer';
$string['preview_btn'] = 'Test sample';
$string['preview_error'] = 'Could not evaluate sample.';
$string['preview_forces'] = 'Expected forces';
$string['preview_params'] = 'Sample values';
$string['privacy:metadata'] = 'The PhysLab question type does not store any personal data beyond the question engine.';
$string['tableweight'] = 'Mark for the table of measurements';
$string['tableweight_help'] = 'The part of the mark for the measurements: the share of valid rows, less when there are fewer rows than the exercise needs (for example 6 for Ohm\'s law). The rest of the mark is for the result. The tolerance of the result is under Answer.';
$string['tolerance'] = 'Tolerance';
$string['tolerance_help'] = 'How far the answer may be from the correct one: a number in the unit of the question (0.1) or a percentage of the correct answer (2%). Empty means exact, up to rounding.';
$string['unit'] = 'Unit';
$string['unit_help'] = 'The unit of the correct answer, with SI symbols and prefixes: m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Leave empty for a pure number.';
$string['unitfraction'] = 'Right number, unit missing or wrong';
$string['unitfraction_help'] = 'Part of the mark for an answer whose number is right in the unit of the question but whose unit is missing or measures something else.';

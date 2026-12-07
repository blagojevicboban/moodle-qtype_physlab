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

$string['answer'] = 'Correct answer';
$string['answer_help'] = 'The expected number, in the unit below, for example 20 or 1.6e-19. A decimal comma is accepted.';
$string['answerwithunit'] = 'Answer (number and unit):';
$string['correctansweris'] = 'The correct answer is: {$a}';
$string['error_answer'] = 'Write the answer as a number only, for example 9.81 or 1.6e-19; the unit goes in its own field.';
$string['error_tolerance'] = 'Write the tolerance as a number (in the unit of the question) or as a percentage, for example 0.1 or 2%.';
$string['error_unit'] = 'This unit is not known. Use SI symbols such as m/s, m/s^2, kJ/(kg*K), °C or kWh.';
$string['feedback_unit'] = 'Check the unit: your answer measures something else, or the unit is missing.';
$string['feedback_unparsed'] = 'The answer could not be read. Write a number and a unit, for example 20 m/s or 1,6·10^-19 C.';
$string['physlabheader'] = 'Answer';
$string['pleaseenteranswer'] = 'Please enter an answer.';
$string['pluginname'] = 'PhysLab';
$string['pluginname_help'] = 'The student answers with a number and a unit. Any unit of the same kind is accepted and converted on the server: 72 km/h is the same as 20 m/s. A PhysLab exercise can be put into the question text with the PhysLab button of the editor.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'Adding a PhysLab question';
$string['pluginnameediting'] = 'Editing a PhysLab question';
$string['pluginnamesummary'] = 'A physics question answered with a number and a unit, converted and checked on the server.';
$string['privacy:metadata'] = 'The PhysLab question type does not store any personal data beyond the question engine.';
$string['tolerance'] = 'Tolerance';
$string['tolerance_help'] = 'How far the answer may be from the correct one: a number in the unit of the question (0.1) or a percentage of the correct answer (2%). Empty means exact, up to rounding.';
$string['unit'] = 'Unit';
$string['unit_help'] = 'The unit of the correct answer, with SI symbols and prefixes: m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Leave empty for a pure number.';

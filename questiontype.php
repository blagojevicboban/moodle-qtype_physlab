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
 * PhysLab question type class.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/engine/lib.php');

/**
 * The PhysLab question type: physics questions checked on the server: a number with a unit, with per-student
 * values and an optional graph to read from; a laboratory exercise with its table of measurements; or predict,
 * observe and explain.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_physlab extends question_type {
    /**
     * Extra database fields stored in qtype_physlab_options.
     *
     * @return array
     */
    public function extra_question_fields(): array {
        return ['qtype_physlab_options', 'answer', 'unit', 'tolerance', 'unitfraction', 'params',
            'graphpoints', 'graphxlabel', 'graphylabel', 'mode', 'preset', 'tableweight', 'poechoices', 'forces', 'aihints'];
    }

    /**
     * Writes the fields of a question to Moodle XML.
     *
     * The method of the base class reads them back wrongly, see import_from_xml().
     *
     * @param object $question question data
     * @param qformat_xml $format XML format
     * @param mixed $extra unused
     * @return string
     */
    public function export_to_xml($question, qformat_xml $format, $extra = null) {
        $output = '';
        foreach (array_slice($this->extra_question_fields(), 1) as $field) {
            // In a <text> element, as the parser of Moodle drops a space between two escaped characters.
            $output .= "    <{$field}>" . trim($format->writetext((string) $question->options->$field)) . "</{$field}>\n";
        }
        return $output;
    }

    /**
     * Reads a PhysLab question from Moodle XML.
     *
     * The base class takes every <answer> element for an answer of a list, and here it is the field with the expected
     * number, so its import fails.
     *
     * @param array $data parsed XML of one question
     * @param object|null $question unused
     * @param qformat_xml $format XML format
     * @param mixed $extra unused
     * @return object|false question form data, or false when the XML is of another type
     */
    public function import_from_xml($data, $question, qformat_xml $format, $extra = null) {
        if (($data['@']['type'] ?? '') !== $this->name()) {
            return false;
        }
        $question = $format->import_headers($data);
        $question->qtype = $this->name();
        foreach (array_slice($this->extra_question_fields(), 1) as $field) {
            // A field that the file does not have keeps the default of the database.
            $value = $format->getpath($data, ['#', $field, 0, '#'], null);
            if (is_array($value)) {
                // Earlier versions wrote the value without the <text> element.
                $value = $format->getpath($value, ['text', 0, '#'], '');
            }
            if ($value !== null) {
                $question->$field = $value;
            }
        }
        return $question;
    }

    /**
     * The expected answer is the only right response; in poe mode each explanation is a response; in lab mode the
     * result depends on the measurements, so responses are not classified.
     *
     * @param stdClass $questiondata
     * @return array
     */
    public function get_possible_responses($questiondata) {
        $mode = $questiondata->options->mode ?? 'numeric';
        if ($mode === 'lab' || $mode === 'draw' || $mode === 'fbd') {
            return [];
        }
        if ($mode === 'poe') {
            $question = $this->make_question($questiondata);
            $responses = [];
            foreach ($question->poe_choices() as $i => $choice) {
                $responses[$i + 1] = new question_possible_response(
                    html_to_text($choice['text'], 0, false),
                    $choice['correct'] ? 1 : 0
                );
            }
            $responses[null] = question_possible_response::no_response();
            return [$questiondata->id => $responses];
        }
        $answer = trim($questiondata->options->answer . ' ' . $questiondata->options->unit);
        return [$questiondata->id => [
            0 => new question_possible_response($answer, 1),
            null => question_possible_response::no_response(),
        ]];
    }
}

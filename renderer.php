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
 * PhysLab question renderer class.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Renders a PhysLab question: the question text (with an embedded exercise, if any) and the answer field.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_physlab_renderer extends qtype_renderer {
    /**
     * The question text and the answer field.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    public function formulation_and_controls(question_attempt $qa, question_display_options $options): string {
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        $inputname = $qa->get_qt_field_name('answer');
        $attrs = [
            'type' => 'text',
            'name' => $inputname,
            'id' => $inputname,
            'value' => $response['answer'] ?? '',
            'class' => 'form-control d-inline-block w-auto',
            'size' => 24,
            'autocomplete' => 'off',
            'spellcheck' => 'false',
        ];
        if ($options->readonly) {
            $attrs['readonly'] = 'readonly';
        }
        $output = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);
        $field = html_writer::tag('label', get_string('answerwithunit', 'qtype_physlab'), ['for' => $inputname, 'class' => 'me-2']);
        $field .= html_writer::empty_tag('input', $attrs);
        if ($options->correctness && isset($response['answer'])) {
            $fraction = $question->grade_response($response)[0];
            $field .= ' ' . $this->feedback_image($fraction);
        }
        $output .= html_writer::div($field, 'ablock physlab-answer');
        if ($qa->get_state() == question_state::$invalid) {
            $output .= html_writer::div($question->get_validation_error($response), 'validationerror');
        }
        return $output;
    }

    /**
     * Why the answer is wrong, when it is not just a wrong number: a missing or wrong unit (with or without the right
     * number), or text that is not a number.
     *
     * @param question_attempt $qa
     * @return string
     */
    public function specific_feedback(question_attempt $qa): string {
        $response = $qa->get_last_qt_data();
        if (!isset($response['answer'])) {
            return '';
        }
        $result = $qa->get_question()->check($response);
        if (!in_array($result, ['number', 'unit', 'unparsed'], true)) {
            return '';
        }
        return get_string('feedback_' . $result, 'qtype_physlab');
    }

    /**
     * The expected answer.
     *
     * @param question_attempt $qa
     * @return string
     */
    public function correct_response(question_attempt $qa): string {
        $question = $qa->get_question();
        $value = $question->expected_value();
        if ($value === null) {
            return '';
        }
        $answer = trim(\qtype_physlab\local\params::format($value) . ' ' . self::pretty_unit($question->unit));
        return get_string('correctansweris', 'qtype_physlab', s($answer));
    }

    /**
     * A unit as it is printed: m/s^2 as m/s², kg*m as kg·m.
     *
     * @param string $unit
     * @return string
     */
    public static function pretty_unit(string $unit): string {
        $digits = ['-' => '⁻', '0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶',
            '7' => '⁷', '8' => '⁸', '9' => '⁹'];
        $unit = preg_replace_callback('/\^\(?(-?\d+)\)?/', fn($m) => strtr($m[1], $digits), $unit);
        return str_replace('*', '·', $unit);
    }
}

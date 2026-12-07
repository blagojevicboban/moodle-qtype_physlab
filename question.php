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
 * PhysLab question definition class.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/question/type/questionbase.php');

use qtype_physlab\local\checker;

/**
 * A PhysLab question: the student answers with a number and a unit, the server converts and compares.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_physlab_question extends question_graded_automatically {
    /** @var string The expected number, in the unit of the question. */
    public $answer = '';

    /** @var string The unit of the question, empty for a pure number. */
    public $unit = '';

    /** @var string Tolerance: absolute in the unit of the question, or relative with %. */
    public $tolerance = '';

    /** @var int Largest response in bytes. */
    public const MAX_BYTES = 200;

    /**
     * Expected response variables.
     *
     * @return array
     */
    public function get_expected_data(): array {
        return ['answer' => PARAM_RAW_TRIMMED];
    }

    /**
     * The response text.
     *
     * @param array $response
     * @return string
     */
    private function response_text(array $response): string {
        $value = $response['answer'] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    /**
     * Complete when something not too long is typed.
     *
     * @param array $response
     * @return bool
     */
    public function is_complete_response(array $response): bool {
        $text = $this->response_text($response);
        return $text !== '' && strlen($text) <= self::MAX_BYTES;
    }

    /**
     * Validation message for an empty response.
     *
     * @param array $response
     * @return string
     */
    public function get_validation_error(array $response): string {
        return $this->is_complete_response($response) ? '' : get_string('pleaseenteranswer', 'qtype_physlab');
    }

    /**
     * Are two responses the same?
     *
     * @param array $prevresponse
     * @param array $newresponse
     * @return bool
     */
    public function is_same_response(array $prevresponse, array $newresponse): bool {
        return question_utils::arrays_same_at_key_missing_is_blank($prevresponse, $newresponse, 'answer');
    }

    /**
     * Plain-text summary of the response.
     *
     * @param array $response
     * @return string|null
     */
    public function summarise_response(array $response) {
        $text = $this->response_text($response);
        return $text === '' ? null : $text;
    }

    /**
     * The expected answer with its unit.
     *
     * @return array
     */
    public function get_correct_response(): array {
        return ['answer' => trim($this->answer . ' ' . $this->unit)];
    }

    /**
     * The result of the check: correct, wrong, unit or unparsed.
     *
     * @param array $response
     * @return string
     */
    public function check(array $response): string {
        return checker::check($this->response_text($response), $this->answer, $this->unit, $this->tolerance);
    }

    /**
     * Grade the response on the server.
     *
     * @param array $response
     * @return array [fraction, question_state]
     */
    public function grade_response(array $response): array {
        $fraction = $this->check($response) === checker::CORRECT ? 1.0 : 0.0;
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }
}

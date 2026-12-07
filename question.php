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
use qtype_physlab\local\graph;
use qtype_physlab\local\params;

/**
 * A PhysLab question: the student answers with a number and a unit, the server converts and compares. Each attempt
 * may get its own values ({m} in the text, a formula as the answer) and a graph to read from.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_physlab_question extends question_graded_automatically {
    /** @var string The expected number, or a formula of the parameters, in the unit of the question. */
    public $answer = '';

    /** @var string The unit of the question, empty for a pure number. */
    public $unit = '';

    /** @var string Tolerance: absolute in the unit of the question, or relative with %. */
    public $tolerance = '';

    /** @var string Definitions of the per-student parameters (see \qtype_physlab\local\params). */
    public $params = '';

    /** @var float Fraction for the right number with a missing or wrong unit. */
    public $unitfraction = 0.0;

    /** @var string Points of the graph to read from, one "x; y" per line; empty for no graph. */
    public $graphpoints = '';

    /** @var string Label of the x axis of the graph, for example "t (s)". */
    public $graphxlabel = '';

    /** @var string Label of the y axis of the graph, for example "v (m/s)". */
    public $graphylabel = '';

    /** @var int|null Seed of the attempt. */
    protected $seed = null;

    /** @var array|null Values of the parameters in this attempt, null when they cannot be computed. */
    protected $values = [];

    /** @var int Largest response in bytes. */
    public const MAX_BYTES = 200;

    /**
     * Draw the seed of a new attempt.
     *
     * @param question_attempt_step $step
     * @param int $variant
     */
    public function start_attempt(question_attempt_step $step, $variant) {
        $seed = random_int(1, 2147483647);
        $step->set_qt_var('_seed', $seed);
        $this->personalise($seed);
    }

    /**
     * Restore the values of an attempt from its seed.
     *
     * @param question_attempt_step $step
     */
    public function apply_attempt_state(question_attempt_step $step) {
        $seed = $step->get_qt_var('_seed');
        $this->personalise($seed === null ? 1 : (int)$seed);
    }

    /**
     * Compute the values of the parameters for a seed.
     *
     * @param int $seed
     */
    public function personalise(int $seed): void {
        $this->seed = $seed;
        $this->values = params::values(params::parse($this->params)['defs'], $seed);
    }

    /**
     * The values of the parameters in this attempt.
     *
     * @return array name => value (empty when the definitions fail)
     */
    public function get_values(): array {
        return $this->values ?? [];
    }

    /**
     * The expected value in the unit of the question, or null when the formula fails.
     *
     * @return float|null
     */
    public function expected_value(): ?float {
        return params::evaluate($this->answer, $this->get_values());
    }

    /**
     * The expected value as a number that units::parse_number reads back exactly enough.
     *
     * @return string
     */
    private function expected_text(): string {
        $value = $this->expected_value();
        return $value === null ? '' : sprintf('%.10G', $value);
    }

    /**
     * The question text with the values of the attempt and the graph.
     *
     * @param question_attempt $qa
     * @return string
     */
    public function format_questiontext($qa) {
        $text = $this->format_text(
            params::substitute($this->questiontext, $this->get_values()),
            $this->questiontextformat,
            $qa,
            'question',
            'questiontext',
            $this->id
        );
        return html_writer::nonempty_tag('div', $text, ['class' => 'clearfix']) . $this->graph_html();
    }

    /**
     * The graph to read from, drawn with the values of the attempt; empty when there is none.
     *
     * @return string
     */
    public function graph_html(): string {
        $formulas = trim($this->graphpoints) === '' ? null : graph::parse($this->graphpoints);
        $points = $formulas === null ? null : graph::points($formulas, $this->get_values());
        if ($points === null) {
            return '';
        }
        $svg = graph::svg(
            $points,
            params::substitute($this->graphxlabel, $this->get_values()),
            params::substitute($this->graphylabel, $this->get_values())
        );
        return html_writer::div($svg, 'qtype-physlab-graphbox my-2');
    }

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
        return ['answer' => trim($this->expected_text() . ' ' . $this->unit)];
    }

    /**
     * The result of the check: correct, number (right number, unit missing or wrong), wrong, unit or unparsed.
     *
     * @param array $response
     * @return string
     */
    public function check(array $response): string {
        $expected = $this->expected_text();
        if ($expected === '') {
            return checker::UNPARSED;
        }
        return checker::check($this->response_text($response), $expected, $this->unit, $this->tolerance);
    }

    /**
     * Grade the response on the server.
     *
     * @param array $response
     * @return array [fraction, question_state]
     */
    public function grade_response(array $response): array {
        $result = $this->check($response);
        $fraction = $result === checker::CORRECT ? 1.0 : ($result === checker::NUMBER ? (float)$this->unitfraction : 0.0);
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }
}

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
use qtype_physlab\local\draw;
use qtype_physlab\local\fbd;
use qtype_physlab\local\graph;
use qtype_physlab\local\labs;
use qtype_physlab\local\params;
use qtype_physlab\local\poe;

/**
 * A PhysLab question in one of three modes. Numeric: the student answers with a number and a unit, the server converts
 * and compares; each attempt may get its own values ({m} in the text, a formula as the answer) and a graph to read
 * from. Lab: the student does a laboratory exercise of filter_physlab; the server checks each row of the table against
 * the hidden values of the attempt and the result against the valid rows. Poe: the student predicts and observes in an
 * exercise and then chooses the explanation, which is graded.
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

    /** @var string numeric, lab or poe. */
    public $mode = self::NUMERIC;

    /** @var string The exercise of filter_physlab in lab and poe mode. */
    public $preset = '';

    /** @var int Percentage of the mark for the table of measurements in lab mode; the rest is for the result. */
    public $tableweight = 30;

    /** @var string Explanations to choose from in poe mode, one per line; the correct ones start with *. */
    public $poechoices = '';

    /** @var string The expected forces of a free-body diagram, one kind; angle; size per line. */
    public $forces = '';

    /** @var int|bool May students ask the Lab Tutor for hints on this question. */
    public $aihints = 0;

    /** @var int|null Seed of the attempt. */
    protected $seed = null;

    /** @var array|null Values of the parameters in this attempt, null when they cannot be computed. */
    protected $values = [];

    /** @var int Largest response in bytes. */
    public const MAX_BYTES = 200;

    /** @var int Largest table of measurements in bytes. */
    public const MAX_TABLE_BYTES = 20000;

    /** @var string Mode: a number with a unit. */
    public const NUMERIC = 'numeric';

    /** @var string Mode: the student draws a graph. */
    public const DRAW = 'draw';

    /** @var string Mode: the student draws the forces on a body. */
    public const FBD = 'fbd';

    /** @var string Mode: a laboratory exercise with its table and result. */
    public const LAB = 'lab';

    /** @var string Mode: predict, observe, explain. */
    public const POE = 'poe';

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
     * The seed of the attempt, also the seed of the embedded exercise.
     *
     * @return int
     */
    public function get_seed(): int {
        return $this->seed ?? 1;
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
     * The unit of the answer: in lab mode that of the result of the exercise.
     *
     * @return string
     */
    public function answer_unit(): string {
        return $this->mode === self::LAB ? (labs::LABS[$this->preset]['unit'] ?? '') : (string)$this->unit;
    }

    /**
     * The rows of the table of measurements in a response (lab mode).
     *
     * @param array $response
     * @return array[]
     */
    public function table_rows(array $response): array {
        $text = $response['table'] ?? '';
        return is_string($text) && strlen($text) <= self::MAX_TABLE_BYTES ? labs::parse_table($text, $this->preset) : [];
    }

    /**
     * The table of measurements of a response checked: all rows, the valid ones, and the result of the valid ones.
     *
     * @param array $response
     * @return array{rows: array[], valid: array[], result: float|null}
     */
    public function lab_check(array $response): array {
        $rows = $this->table_rows($response);
        $valid = labs::valid_rows($this->preset, $rows, $this->get_seed());
        return ['rows' => $rows, 'valid' => $valid, 'result' => labs::result($this->preset, $valid)];
    }

    /**
     * The expected curve of a drawn graph for the values of the attempt.
     *
     * @return array[]|null points, null when the formulas fail
     */
    public function expected_curve(): ?array {
        $formulas = graph::parse((string)$this->graphpoints);
        return $formulas === null ? null : graph::points($formulas, $this->get_values());
    }

    /**
     * The expected forces and scene of a free-body diagram for the values of the attempt.
     *
     * @return array|null forces and scene, null when the formulas fail
     */
    public function expected_forces(): ?array {
        $spec = fbd::parse_spec((string)$this->forces);
        return $spec === null ? null : fbd::evaluate($spec, $this->get_values());
    }

    /**
     * The points of the drawing in a response (draw mode).
     *
     * @param array $response
     * @return array[]
     */
    public function drawn_points(array $response): array {
        $text = $response['drawing'] ?? '';
        return is_string($text) && strlen($text) <= self::MAX_TABLE_BYTES ? draw::parse($text) : [];
    }

    /**
     * The forces of the drawing in a response (fbd mode).
     *
     * @param array $response
     * @return array[]
     */
    public function drawn_forces(array $response): array {
        $text = $response['drawing'] ?? '';
        return is_string($text) && strlen($text) <= self::MAX_TABLE_BYTES ? fbd::parse_drawing($text) : [];
    }

    /**
     * How well the drawing of a response agrees with the expected one.
     *
     * @param array $response
     * @return array fraction (0 to 1) and the counts of the comparison (hit, total or right, total, extra)
     */
    public function drawing_check(array $response): array {
        if ($this->mode === self::DRAW) {
            $curve = $this->expected_curve();
            if ($curve === null) {
                return ['fraction' => 0.0, 'hit' => 0, 'total' => draw::SAMPLES];
            }
            $tolerance = draw::tolerance((string)$this->tolerance, $curve);
            return draw::compare($curve, $this->drawn_points($response), $tolerance);
        }
        $expected = $this->expected_forces();
        if ($expected === null) {
            return ['fraction' => 0.0, 'right' => 0, 'total' => 0, 'extra' => 0];
        }
        return fbd::compare($expected['forces'], $this->drawn_forces($response));
    }

    /**
     * The explanations of poe mode.
     *
     * @return array[] text, correct
     */
    public function poe_choices(): array {
        return poe::parse_choices((string)$this->poechoices);
    }

    /**
     * The chosen explanation (1 .. number of choices), or 0.
     *
     * @param array $response
     * @return int
     */
    private function chosen(array $response): int {
        $choice = (int)($response['choice'] ?? 0);
        return $choice >= 1 && $choice <= count($this->poe_choices()) ? $choice : 0;
    }

    /**
     * Has the student locked a prediction and run the experiment (poe mode)?
     *
     * @param array $response
     * @return bool
     */
    private function observed(array $response): bool {
        return (int)($response['prediction'] ?? 0) >= 1 && (int)($response['observed'] ?? 0) === 1;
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
        // In draw mode the graph is the answer: it must not be shown.
        $graph = $this->mode === self::NUMERIC ? $this->graph_html() : '';
        return html_writer::nonempty_tag('div', $text, ['class' => 'clearfix']) . $graph;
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
        if ($this->mode === self::DRAW || $this->mode === self::FBD) {
            return ['drawing' => PARAM_RAW];
        }
        if ($this->mode === self::POE) {
            return ['prediction' => PARAM_INT, 'observed' => PARAM_INT, 'choice' => PARAM_INT];
        }
        if ($this->mode === self::LAB) {
            return ['answer' => PARAM_RAW_TRIMMED, 'table' => PARAM_RAW];
        }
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
        if ($this->mode === self::DRAW) {
            return count($this->drawn_points($response)) >= 2;
        }
        if ($this->mode === self::FBD) {
            return count($this->drawn_forces($response)) >= 1;
        }
        if ($this->mode === self::POE) {
            return $this->observed($response) && $this->chosen($response) > 0;
        }
        if ($this->mode === self::LAB && !$this->table_rows($response)) {
            return false;
        }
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
        if ($this->is_complete_response($response)) {
            return '';
        }
        if ($this->mode === self::DRAW || $this->mode === self::FBD) {
            return get_string('error_' . $this->mode . '_empty', 'qtype_physlab');
        }
        if ($this->mode === self::POE) {
            return get_string($this->observed($response) ? 'poe_choose' : 'poe_runfirst', 'qtype_physlab');
        }
        if ($this->mode === self::LAB && !$this->table_rows($response)) {
            return get_string('lab_measurefirst', 'qtype_physlab');
        }
        return get_string('pleaseenteranswer', 'qtype_physlab');
    }

    /**
     * Are two responses the same?
     *
     * @param array $prevresponse
     * @param array $newresponse
     * @return bool
     */
    public function is_same_response(array $prevresponse, array $newresponse): bool {
        foreach (array_keys($this->get_expected_data()) as $key) {
            if (!question_utils::arrays_same_at_key_missing_is_blank($prevresponse, $newresponse, $key)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Plain-text summary of the response.
     *
     * @param array $response
     * @return string|null
     */
    public function summarise_response(array $response) {
        if ($this->mode === self::DRAW) {
            $count = count($this->drawn_points($response));
            return $count ? get_string('draw_summary', 'qtype_physlab', $count) : null;
        }
        if ($this->mode === self::FBD) {
            $forces = $this->drawn_forces($response);
            return $forces ? get_string('fbd_summary', 'qtype_physlab', implode(', ', array_map(
                fn($force) => get_string('force_' . $force[0], 'qtype_physlab') . ' ' . round($force[1]) . '°',
                $forces
            ))) : null;
        }
        if ($this->mode === self::POE) {
            $choice = $this->chosen($response);
            if (!$this->observed($response) && !$choice) {
                return null;
            }
            $text = $choice ? $this->poe_choices()[$choice - 1]['text'] : '-';
            return get_string('poe_summary', 'qtype_physlab', ['prediction' => (int)($response['prediction'] ?? 0),
                'choice' => shorten_text(html_to_text($text, 0, false), 100)]);
        }
        $text = $this->response_text($response);
        if ($this->mode === self::LAB) {
            $rows = count($this->table_rows($response));
            return $text === '' && !$rows ? null : get_string('lab_summary', 'qtype_physlab', ['rows' => $rows,
                'answer' => $text]);
        }
        return $text === '' ? null : $text;
    }

    /**
     * The expected answer with its unit.
     *
     * @return array
     */
    public function get_correct_response(): ?array {
        if ($this->mode === self::DRAW || $this->mode === self::FBD) {
            // Many drawings are right.
            return null;
        }
        if ($this->mode === self::POE) {
            foreach ($this->poe_choices() as $i => $choice) {
                if ($choice['correct']) {
                    // The prediction is not graded: any locked one will do.
                    return ['prediction' => 1, 'observed' => 1, 'choice' => $i + 1];
                }
            }
            return null;
        }
        if ($this->mode === self::LAB) {
            // The right result depends on the measurements of the student.
            return null;
        }
        return ['answer' => trim($this->expected_text() . ' ' . $this->unit)];
    }

    /**
     * The result of the check: correct, number (right number, unit missing or wrong), wrong, unit or unparsed.
     *
     * @param array $response
     * @return string
     */
    public function check(array $response): string {
        if ($this->mode === self::LAB) {
            $result = $this->lab_check($response)['result'];
            $expected = $result === null ? '' : sprintf('%.10G', $result);
        } else {
            $expected = $this->expected_text();
        }
        if ($expected === '') {
            return checker::UNPARSED;
        }
        return checker::check($this->response_text($response), $expected, $this->answer_unit(), $this->tolerance);
    }

    /**
     * The mark for the table of measurements in lab mode, 0 to 1: the share of valid rows, and fewer than the
     * exercise needs count for less.
     *
     * @param array $response
     * @return float
     */
    public function table_fraction(array $response): float {
        $lab = $this->lab_check($response);
        $total = count($lab['rows']);
        if (!$total) {
            return 0.0;
        }
        $valid = count($lab['valid']);
        return min(1, $valid / labs::LABS[$this->preset]['minrows']) * $valid / $total;
    }

    /**
     * Grade the response on the server.
     *
     * @param array $response
     * @return array [fraction, question_state]
     */
    public function grade_response(array $response): array {
        if ($this->mode === self::DRAW || $this->mode === self::FBD) {
            $fraction = $this->drawing_check($response)['fraction'];
            return [$fraction, question_state::graded_state_for_fraction($fraction)];
        }
        if ($this->mode === self::POE) {
            $choice = $this->chosen($response);
            $fraction = $choice && $this->poe_choices()[$choice - 1]['correct'] ? 1.0 : 0.0;
            return [$fraction, question_state::graded_state_for_fraction($fraction)];
        }
        $result = $this->check($response);
        $fraction = $result === checker::CORRECT ? 1.0 : ($result === checker::NUMBER ? (float)$this->unitfraction : 0.0);
        if ($this->mode === self::LAB) {
            $weight = min(100, max(0, (int)$this->tableweight)) / 100;
            $fraction = round($weight * $this->table_fraction($response) + (1 - $weight) * $fraction, 7);
        }
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }
}

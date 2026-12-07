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

namespace qtype_physlab;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');
require_once($CFG->dirroot . '/question/type/physlab/question.php');
require_once($CFG->dirroot . '/question/type/physlab/renderer.php');

/**
 * Tests of the PhysLab question: responses, grading and the correct answer.
 *
 * @package    qtype_physlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_physlab_question
 */
final class question_test extends \advanced_testcase {
    /**
     * A question: a car at 20 m/s, 2% tolerance.
     *
     * @return \qtype_physlab_question
     */
    private function make_question(): \qtype_physlab_question {
        $question = new \qtype_physlab_question();
        \test_question_maker::initialise_a_question($question);
        $question->name = 'Speed';
        $question->questiontext = 'How fast is the car?';
        $question->qtype = \question_bank::get_qtype('physlab');
        $question->answer = '20';
        $question->unit = 'm/s';
        $question->tolerance = '2%';
        return $question;
    }

    /**
     * Grading with any unit of speed.
     */
    public function test_grade_response(): void {
        $question = $this->make_question();
        $this->assertSame(1.0, $question->grade_response(['answer' => '72 km/h'])[0]);
        $this->assertSame(1.0, $question->grade_response(['answer' => '20,2 m/s'])[0]);
        $this->assertSame(0.0, $question->grade_response(['answer' => '25 m/s'])[0]);
        $this->assertSame(0.0, $question->grade_response(['answer' => '20'])[0]);
        $this->assertSame('number', $question->check(['answer' => '20']));
        $this->assertSame('unit', $question->check(['answer' => '25']));
        $question->unitfraction = 0.5;
        $this->assertSame(0.5, $question->grade_response(['answer' => '20'])[0]);
        $this->assertSame(0.0, $question->grade_response(['answer' => '25'])[0]);
    }

    /**
     * Per-student values: in the text, in the answer formula and in the graph, the same for the same seed.
     */
    public function test_parameters(): void {
        $question = $this->make_question();
        $question->params = "v = 4 .. 20 step 2\nt = {2, 3, 4}";
        $question->questiontext = 'A car speeds up to {v} m/s in {t} s. How far does it go?';
        $question->answer = 'v*t/2';
        $question->unit = 'm';
        $question->tolerance = '';
        $question->graphpoints = "0; 0\nt; v";
        $question->graphxlabel = 't (s)';
        $question->graphylabel = 'v (m/s)';
        $question->personalise(12345);
        $values = $question->get_values();
        $this->assertSame(['v', 't'], array_keys($values));
        $distance = $values['v'] * $values['t'] / 2;
        $this->assertEqualsWithDelta($distance, $question->expected_value(), 1e-9);
        $this->assertSame(1.0, $question->grade_response(['answer' => $distance . ' m'])[0]);
        $this->assertSame(1.0, $question->grade_response(['answer' => ($distance / 1000) . ' km'])[0]);
        $this->assertSame(0.0, $question->grade_response(['answer' => ($distance + 1) . ' m'])[0]);
        $this->assertSame(1.0, $question->grade_response($question->get_correct_response())[0]);
        $this->assertStringContainsString('<svg', $question->graph_html());

        $this->resetAfterTest();
        $qa = new \question_attempt($question, 0);
        $text = $question->format_questiontext($qa);
        $this->assertStringContainsString("up to {$values['v']} m/s in {$values['t']} s", $text);
        $this->assertStringContainsString('<svg', $text);

        $other = $this->make_question();
        $other->params = $question->params;
        $other->personalise(12345);
        $this->assertSame($values, $other->get_values());
    }

    /**
     * A new attempt stores its seed; the values come back from it.
     */
    public function test_attempt_seed(): void {
        $question = $this->make_question();
        $question->params = 'x = 1 .. 1000';
        $step = new \question_attempt_step();
        $question->start_attempt($step, 1);
        $seed = $step->get_qt_var('_seed');
        $this->assertNotNull($seed);
        $values = $question->get_values();
        $again = $this->make_question();
        $again->params = $question->params;
        $again->apply_attempt_state($step);
        $this->assertSame($values, $again->get_values());
    }

    /**
     * Complete, same and summarised responses, and the correct answer.
     */
    public function test_responses(): void {
        $question = $this->make_question();
        $this->assertTrue($question->is_complete_response(['answer' => '72 km/h']));
        $this->assertFalse($question->is_complete_response(['answer' => '  ']));
        $this->assertFalse($question->is_complete_response(['answer' => str_repeat('1', 300)]));
        $this->assertNotSame('', $question->get_validation_error([]));
        $this->assertTrue($question->is_same_response(['answer' => '5 m'], ['answer' => '5 m']));
        $this->assertFalse($question->is_same_response(['answer' => '5 m'], ['answer' => '6 m']));
        $this->assertSame('72 km/h', $question->summarise_response(['answer' => '72 km/h']));
        $this->assertSame(['answer' => '20 m/s'], $question->get_correct_response());
    }

    /**
     * A lab question: exercise I-5 (Ohm's law) with seed 7, which hides a resistor of 47 Ω.
     *
     * @return array [question, table text of the measured rows, their result in Ω]
     */
    private function make_lab_question(): array {
        $question = $this->make_question();
        $question->mode = 'lab';
        $question->preset = 'lab-ohm';
        $question->answer = '';
        $question->unit = '';
        $question->tableweight = 30;
        $question->personalise(7);
        $case = json_decode(file_get_contents(__DIR__ . '/fixtures/lab-vectors.json'), true)[1];
        $this->assertSame([7, 47], [$case['seed'], $case['truth']['R']]);
        $lines = ["U\tI"];
        foreach ($case['rows'] as $row) {
            $lines[] = $row['U'] . "\t" . $row['I'];
        }
        return [$question, implode("\n", $lines), $case['summary']['Rfit']];
    }

    /**
     * Lab mode: the table counts for 30 %, the result (in any unit of resistance) for the rest.
     */
    public function test_lab_grading(): void {
        [$question, $table, $result] = $this->make_lab_question();
        $answer = sprintf('%.4F', $result) . ' Ω';
        $this->assertSame('Ω', $question->answer_unit());
        $this->assertSame(1.0, $question->grade_response(['answer' => $answer, 'table' => $table])[0]);
        $kilo = sprintf('%.6F', $result / 1000) . ' kΩ';
        $this->assertSame(1.0, $question->grade_response(['answer' => $kilo, 'table' => $table])[0]);
        $this->assertSame(0.3, $question->grade_response(['answer' => '100 Ω', 'table' => $table])[0]);
        // A made-up row: 8 of 9 rows are valid.
        $made = $table . "\n5\t50";
        $fraction = $question->grade_response(['answer' => $answer, 'table' => $made])[0];
        $this->assertEqualsWithDelta(0.3 * 8 / 9 + 0.7, $fraction, 1e-6);
        // Fewer rows than the exercise needs (6): the table counts for less.
        $three = implode("\n", array_slice(explode("\n", $table), 0, 4));
        $check = $question->lab_check(['table' => $three]);
        $this->assertCount(3, $check['valid']);
        $answer3 = sprintf('%.4F', $check['result']) . ' Ω';
        $this->assertEqualsWithDelta(
            0.3 * 0.5 + 0.7,
            $question->grade_response(['answer' => $answer3, 'table' => $three])[0],
            1e-6
        );
        // Another attempt hides another resistor: the same rows are not valid there.
        $question->personalise(1);
        $this->assertSame(0.0, $question->grade_response(['answer' => $answer, 'table' => $table])[0]);
    }

    /**
     * Lab mode responses: the table must not be empty.
     */
    public function test_lab_responses(): void {
        [$question, $table] = $this->make_lab_question();
        $this->assertSame(['answer' => PARAM_RAW_TRIMMED, 'table' => PARAM_RAW], $question->get_expected_data());
        $this->assertFalse($question->is_complete_response(['answer' => '47 Ω', 'table' => '']));
        $this->assertSame(
            get_string('lab_measurefirst', 'qtype_physlab'),
            $question->get_validation_error(['answer' => '47 Ω'])
        );
        $this->assertTrue($question->is_complete_response(['answer' => '47 Ω', 'table' => $table]));
        $this->assertFalse($question->is_same_response(['answer' => '47 Ω', 'table' => $table], ['answer' => '47 Ω']));
        $this->assertNull($question->get_correct_response());
        $this->assertStringContainsString('47 Ω', $question->summarise_response(['answer' => '47 Ω', 'table' => $table]));
    }

    /**
     * Poe mode: only the explanation is graded; a prediction and an observation are needed first.
     */
    public function test_poe(): void {
        $question = $this->make_question();
        $question->mode = 'poe';
        $question->preset = 'loop-the-loop';
        $question->poechoices = "*At the top v² = g R.\n\nThe top of the loop is 2 R high.\n*Energy: h = 2.5 R.";
        $this->assertCount(3, $question->poe_choices());
        $this->assertSame(
            ['prediction' => PARAM_INT, 'observed' => PARAM_INT, 'choice' => PARAM_INT],
            $question->get_expected_data()
        );
        $this->assertFalse($question->is_complete_response(['choice' => 1]));
        $this->assertSame(get_string('poe_runfirst', 'qtype_physlab'), $question->get_validation_error(['choice' => 1]));
        $this->assertFalse($question->is_complete_response(['prediction' => 2, 'observed' => 1]));
        $this->assertSame(
            get_string('poe_choose', 'qtype_physlab'),
            $question->get_validation_error(['prediction' => 2, 'observed' => 1])
        );
        $this->assertFalse($question->is_complete_response(['prediction' => 2, 'observed' => 1, 'choice' => 4]));
        $this->assertTrue($question->is_complete_response(['prediction' => 2, 'observed' => 1, 'choice' => 2]));
        $this->assertSame(1.0, $question->grade_response(['prediction' => 1, 'observed' => 1, 'choice' => 1])[0]);
        $this->assertSame(0.0, $question->grade_response(['prediction' => 2, 'observed' => 1, 'choice' => 2])[0]);
        $this->assertSame(1.0, $question->grade_response(['prediction' => 2, 'observed' => 1, 'choice' => 3])[0]);
        $this->assertSame(['prediction' => 1, 'observed' => 1, 'choice' => 1], $question->get_correct_response());
        $this->assertFalse($question->is_same_response(
            ['prediction' => 1, 'observed' => 1, 'choice' => 1],
            ['prediction' => 2, 'observed' => 1, 'choice' => 1]
        ));
        $this->assertStringContainsString(
            '2.5 R',
            $question->summarise_response(['prediction' => 2, 'observed' => 1, 'choice' => 3])
        );
    }

    /**
     * Units are printed with superscripts and a middle dot.
     */
    public function test_pretty_unit(): void {
        $this->assertSame('m/s²', \qtype_physlab_renderer::pretty_unit('m/s^2'));
        $this->assertSame('kg·m²·s⁻³', \qtype_physlab_renderer::pretty_unit('kg*m^2*s^(-3)'));
        $this->assertSame('°C', \qtype_physlab_renderer::pretty_unit('°C'));
    }

    /**
     * Draw mode: braking from the starting speed of the attempt; the expected graph is not shown in the question.
     */
    public function test_draw_mode(): void {
        $question = $this->make_question();
        $question->mode = 'draw';
        $question->params = 'v = 10 .. 30 step 5';
        $question->graphpoints = "0; v\n4; 0";
        $question->tolerance = '';
        $question->personalise(7);
        $v = $question->get_values()['v'];
        $this->assertSame(['drawing' => PARAM_RAW], $question->get_expected_data());
        $this->assertStringNotContainsString('svg', $question->format_questiontext(new \question_attempt($question, 1)));
        $this->assertFalse($question->is_complete_response(['drawing' => '0; 1']));
        $this->assertFalse($question->is_complete_response([]));
        $right = ['drawing' => "0; $v\n4; 0"];
        $this->assertTrue($question->is_complete_response($right));
        $this->assertSame(1.0, $question->grade_response($right)[0]);
        $this->assertLessThan(0.3, $question->grade_response(['drawing' => "0; 0\n4; $v"])[0]);
        $this->assertNull($question->get_correct_response());
    }

    /**
     * Forces mode: weight and normal force on the ground.
     */
    public function test_fbd_mode(): void {
        $question = $this->make_question();
        $question->mode = 'fbd';
        $question->forces = "scene; flat\nweight; 270; 1\nnormal; 90; 1";
        $question->personalise(3);
        $this->assertFalse($question->is_complete_response(['drawing' => 'weight; 270']));
        $both = ['drawing' => "weight; 272; 1\nnormal; 88; 1.05"];
        $this->assertTrue($question->is_complete_response($both));
        $this->assertSame(1.0, $question->grade_response($both)[0]);
        $this->assertEqualsWithDelta(0.5, $question->grade_response(['drawing' => 'weight; 270; 1'])[0], 1e-9);
        $this->assertSame(0.0, $question->grade_response(['drawing' => 'applied; 0; 1'])[0]);
        $this->assertSame(['right' => 2, 'total' => 2, 'extra' => 0, 'fraction' => 1.0], $question->drawing_check($both));
    }
}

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
        $this->assertSame('unit', $question->check(['answer' => '20']));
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
}

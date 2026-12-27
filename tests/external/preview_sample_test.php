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
 * Tests for qtype_physlab\external\preview_sample.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_physlab\external;

use context_course;

/**
 * PHPUnit tests for the live sample preview external service.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_physlab\external\preview_sample
 */
final class preview_sample_test extends \advanced_testcase {
    /**
     * Numeric formula with parameters and SVG graph evaluates cleanly.
     */
    public function test_numeric_and_graph_preview(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $this->setUser($teacher);
        $context = context_course::instance($course->id);

        $res = preview_sample::execute(
            $context->id,
            'numeric',
            'v = 10 .. 20 step 2',
            'v * 2',
            'm',
            "0; 0\n2; v * 2",
            't (s)',
            'x (m)',
            '',
            42
        );
        $this->assertTrue($res['ok']);
        $this->assertSame(42, $res['seed']);
        $this->assertStringContainsString('v =', $res['params']);
        $this->assertStringEndsWith('m', $res['answer']);
        $this->assertStringContainsString('<svg', $res['svg']);
    }

    /**
     * The forces of a free-body diagram are named, with their angles.
     */
    public function test_forces_preview(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $this->setUser($this->getDataGenerator()->create_and_enrol($course, 'editingteacher'));

        $contextid = context_course::instance($course->id)->id;
        $res = preview_sample::execute($contextid, 'fbd', '', '', '', '', '', '', "weight; 270\nnormal; 90");
        $this->assertTrue($res['ok']);
        $this->assertSame('weight (270°), normal force (90°)', $res['forces']);
    }

    /**
     * A definition with an error gives its message, not an exception.
     */
    public function test_error_is_reported(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $this->setUser($this->getDataGenerator()->create_and_enrol($course, 'editingteacher'));

        $res = preview_sample::execute(context_course::instance($course->id)->id, 'numeric', 'v: 10..20', 'v * 2', 'm');
        $this->assertFalse($res['ok']);
        $this->assertNotSame('', $res['error']);
    }

    /**
     * A student, who cannot edit questions, cannot use the preview.
     */
    public function test_student_is_refused(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $this->setUser($this->getDataGenerator()->create_and_enrol($course, 'student'));

        $this->expectException(\required_capability_exception::class);
        preview_sample::execute(context_course::instance($course->id)->id, 'numeric', '', '5', 'm');
    }
}

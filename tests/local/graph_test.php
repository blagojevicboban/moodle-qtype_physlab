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

namespace qtype_physlab\local;

/**
 * Tests of the graph to read from.
 *
 * @package    qtype_physlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_physlab\local\graph
 */
final class graph_test extends \basic_testcase {
    /**
     * Points as formulas of the parameters.
     */
    public function test_points(): void {
        $formulas = graph::parse("0; 0\n2; v\n\n6; v\n8; 0\n");
        $this->assertSame([['0', '0'], ['2', 'v'], ['6', 'v'], ['8', '0']], $formulas);
        $this->assertSame([[0.0, 0.0], [2.0, 12.0], [6.0, 12.0], [8.0, 0.0]], graph::points($formulas, ['v' => 12]));
        $this->assertNull(graph::points($formulas, []));
        $this->assertNull(graph::points(graph::parse("0; 0\n2; 1\n1; 2"), []));
        $this->assertNull(graph::points(graph::parse('0; 0'), []));
        $this->assertNull(graph::parse('0, 0'));
        $this->assertNull(graph::parse(str_repeat("1; 1\n", graph::MAX_POINTS + 1)));
    }

    /**
     * Round steps and axes that hold every point and 0.
     */
    public function test_axis(): void {
        $this->assertSame(2.0, graph::nice_step(12));
        $this->assertEqualsWithDelta(0.05, graph::nice_step(0.3), 1e-12);
        $this->assertSame(1.0, graph::nice_step(0));
        $this->assertSame([0.0, 12.0, 2.0], graph::axis([0, 2, 11.5]));
        $this->assertSame([-10.0, 20.0, 5.0], graph::axis([-7, 18]));
        $this->assertSame([0.0, 1.0, 0.2], graph::axis([0, 0]));
    }

    /**
     * The drawing: one dot per point, escaped labels.
     */
    public function test_svg(): void {
        $svg = graph::svg([[0.0, 0.0], [2.0, 12.0], [6.0, 12.0], [8.0, 0.0]], 't (s)', 'v <m/s>');
        $this->assertStringStartsWith('<svg', $svg);
        $this->assertSame(4, substr_count($svg, '<circle'));
        $this->assertStringContainsString('v &lt;m/s&gt;', $svg);
        $this->assertStringNotContainsString('<m/s>', $svg);
    }
}

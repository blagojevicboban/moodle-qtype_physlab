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
 * The comparison of a drawn graph with the expected one.
 *
 * @package    qtype_physlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_physlab\local\draw
 */
final class draw_test extends \basic_testcase {
    /** @var array[] Braking evenly from 20 m/s to rest in 4 s. */
    private const EXPECTED = [[0, 20], [4, 0]];

    /**
     * Points are read in order of x; lines that are not points are skipped.
     */
    public function test_parse(): void {
        $points = draw::parse("4; 0\n0; 20\nx; 1\n2,0; 10,5\n");
        $this->assertSame([[0.0, 20.0], [2.0, 10.5], [4.0, 0.0]], $points);
        $this->assertSame([], draw::parse(''));
    }

    /**
     * A polyline has values inside its range only.
     */
    public function test_value_at(): void {
        $this->assertEqualsWithDelta(10, draw::value_at(self::EXPECTED, 2), 1e-9);
        $this->assertNull(draw::value_at(self::EXPECTED, 5));
        $this->assertEqualsWithDelta(0, draw::value_at([[0, 0], [1, 5], [1, 7], [2, 7]], 0), 1e-9);
        $this->assertEqualsWithDelta(7, draw::value_at([[0, 0], [1, 5], [1, 7], [2, 7]], 1.5), 1e-9);
    }

    /**
     * The tolerance is a number, a percentage of the height of the graph, or the default.
     */
    public function test_tolerance(): void {
        $this->assertEqualsWithDelta(1.6, draw::tolerance('', self::EXPECTED), 1e-9);
        $this->assertEqualsWithDelta(2.0, draw::tolerance('10%', self::EXPECTED), 1e-9);
        $this->assertEqualsWithDelta(0.5, draw::tolerance('0,5', self::EXPECTED), 1e-9);
    }

    /**
     * An exact drawing, a near one, a wrong one and a partial one.
     */
    public function test_compare(): void {
        $tolerance = 1.6;
        $exact = draw::compare(self::EXPECTED, [[0, 20], [4, 0]], $tolerance);
        $this->assertSame(1.0, $exact['fraction']);
        $this->assertSame(20, $exact['hit']);
        $near = draw::compare(self::EXPECTED, [[0, 19], [1, 15.5], [4, 0.5]], $tolerance);
        $this->assertSame(1.0, $near['fraction']);
        $constant = draw::compare(self::EXPECTED, [[0, 20], [4, 20]], $tolerance);
        $this->assertLessThan(0.3, $constant['fraction']);
        $half = draw::compare(self::EXPECTED, [[0, 20], [2, 10]], $tolerance);
        $this->assertEqualsWithDelta(0.5, $half['fraction'], 1e-9);
        $this->assertSame(0.0, draw::compare(self::EXPECTED, [[1, 1]], $tolerance)['fraction']);
        $this->assertSame(0.0, draw::compare(self::EXPECTED, [], $tolerance)['fraction']);
    }

    /**
     * The axes start at zero and reach the largest value.
     */
    public function test_axes(): void {
        $axes = draw::axes(self::EXPECTED);
        $this->assertSame([0.0, 4.0], [$axes[0], $axes[1]]);
        $this->assertSame([0.0, 20.0], [$axes[3], $axes[4]]);
    }
}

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
 * The comparison of drawn forces with the expected ones.
 *
 * @package    qtype_physlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_physlab\local\fbd
 */
final class fbd_test extends \basic_testcase {
    /**
     * The spec of the teacher: forces, formulas and the scene; mistakes give null.
     */
    public function test_parse_spec(): void {
        $spec = fbd::parse_spec("scene; incline; alpha\nweight; 270; 1\nnormal; 90 + alpha\n");
        $this->assertSame(['incline', 'alpha'], $spec['scene']);
        $this->assertCount(2, $spec['forces']);
        $this->assertNull($spec['forces'][1][2]);
        $this->assertNull(fbd::parse_spec("gravity; 270"));
        $this->assertNull(fbd::parse_spec("weight"));
        $this->assertNull(fbd::parse_spec("scene; incline"));
        $this->assertNull(fbd::parse_spec(''));
        $this->assertSame(['none', null], fbd::parse_spec("weight; 270")['scene']);
    }

    /**
     * The formulas are evaluated with the values of the attempt and the angles wrap to 0 to 360.
     */
    public function test_evaluate(): void {
        $text = "scene; incline; alpha\nweight; 270\nnormal; 90 + alpha; cos(alpha*pi()/180)";
        $spec = fbd::parse_spec($text . "\nfriction; 180 + alpha - 360");
        $result = fbd::evaluate($spec, ['alpha' => 30.0]);
        $this->assertEqualsWithDelta(120.0, $result['forces'][1][1], 1e-9);
        $this->assertEqualsWithDelta(cos(deg2rad(30)), $result['forces'][1][2], 1e-9);
        $this->assertEqualsWithDelta(210.0, $result['forces'][2][1], 1e-9);
        $this->assertEqualsWithDelta(30.0, $result['scene'][1], 1e-9);
        $this->assertNull(fbd::evaluate($spec, ['alpha' => 90.0]));
        $this->assertNull(fbd::evaluate($spec, []));
    }

    /**
     * Drawn forces: unknown kinds, missing numbers and zero lengths are skipped.
     */
    public function test_parse_drawing(): void {
        $forces = fbd::parse_drawing("weight; 270; 1\nbogus; 10; 1\nnormal; -270; 1,2\ndrag; 5; 0\nweight; 10");
        $this->assertSame([['weight', 270.0, 1.0], ['normal', 90.0, 1.2]], $forces);
    }

    /**
     * Directions around zero are close to each other.
     */
    public function test_angle_distance(): void {
        $this->assertEqualsWithDelta(20.0, fbd::angle_distance(350, 10), 1e-9);
        $this->assertEqualsWithDelta(180.0, fbd::angle_distance(0, 180), 1e-9);
    }

    /**
     * A block on the ground: weight and normal force of the same size.
     */
    public function test_compare(): void {
        $expected = [['weight', 270.0, 1.0], ['normal', 90.0, 1.0]];
        $this->assertSame(1.0, fbd::compare($expected, [['weight', 275, 1.0], ['normal', 85, 1.1]])['fraction']);
        // Right directions, a normal force twice too long: half a mark for it.
        $this->assertEqualsWithDelta(0.75, fbd::compare($expected, [['weight', 270, 0.5], ['normal', 90, 1.0]])['fraction'], 1e-9);
        // The kinds swapped.
        $this->assertSame(0.0, fbd::compare($expected, [['weight', 90, 1], ['normal', 270, 1]])['fraction']);
        // An extra force costs half a force; the result stays between 0 and 1.
        $extra = fbd::compare($expected, [['weight', 270, 1], ['normal', 90, 1], ['friction', 0, 0.3]]);
        $this->assertEqualsWithDelta(0.75, $extra['fraction'], 1e-9);
        $this->assertSame(1, $extra['extra']);
        $this->assertSame(0.0, fbd::compare($expected, [])['fraction']);
        // Without sizes only the directions count.
        $this->assertSame(1.0, fbd::compare([['weight', 270.0, null]], [['weight', 270, 3]])['fraction']);
        // Two forces of one kind take one drawn force each.
        $two = [['applied', 0.0, null], ['applied', 180.0, null]];
        $this->assertSame(0.5, fbd::compare($two, [['applied', 0, 1]])['fraction']);
    }
}

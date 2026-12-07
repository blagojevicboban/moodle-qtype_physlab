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
 * Tests of the per-student parameters.
 *
 * @package    qtype_physlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_physlab\local\params
 */
final class params_test extends \basic_testcase {
    /** @var string Definitions used by several tests. */
    private const DEFS = "# An incline.\nm = 2 .. 10 step 0.5\nalpha = 15 .. 40 step 5\nmu = {0.1, 0.2, 0.25}\n"
        . "a = 9.81*(sin(alpha*pi()/180) - mu*cos(alpha*pi()/180))";

    /**
     * Ranges, lists and formulas, in order.
     */
    public function test_parse(): void {
        $parsed = params::parse(self::DEFS);
        $this->assertSame([], $parsed['errors']);
        $this->assertSame(['m', 'alpha', 'mu', 'a'], array_column($parsed['defs'], 'name'));
        $this->assertSame(['range', 'range', 'list', 'formula'], array_column($parsed['defs'], 'kind'));
        $this->assertSame(1, $parsed['defs'][0]['decimals']);
    }

    /**
     * Errors by line.
     */
    public function test_parse_errors(): void {
        $this->assertSame([[1, 'params_syntax']], params::parse('M = 1 .. 2')['errors']);
        $this->assertSame([[2, 'params_twice']], params::parse("m = 1 .. 2\nm = 3")['errors']);
        $this->assertSame([[1, 'params_range']], params::parse('m = 5 .. 2')['errors']);
        $this->assertSame([[1, 'params_range']], params::parse('m = 1 .. 2 step 0')['errors']);
        $this->assertSame([[1, 'params_list']], params::parse('m = {1, two}')['errors']);
        $this->assertSame([[1, 'params_formula']], params::parse('m = 2 *')['errors']);
        $this->assertSame([], params::parse("\n# nothing\n")['errors']);
    }

    /**
     * Values come from the seed: the same seed gives the same values, all inside their ranges.
     */
    public function test_values(): void {
        $defs = params::parse(self::DEFS)['defs'];
        $seen = [];
        foreach (range(1, 200) as $seed) {
            $values = params::values($defs, $seed);
            $this->assertSame($values, params::values($defs, $seed));
            $this->assertGreaterThanOrEqual(2, $values['m']);
            $this->assertLessThanOrEqual(10, $values['m']);
            $this->assertEqualsWithDelta(0, fmod($values['m'] * 2, 1), 1e-9);
            $this->assertContains($values['mu'], [0.1, 0.2, 0.25]);
            $expected = 9.81 * (sin(deg2rad($values['alpha'])) - $values['mu'] * cos(deg2rad($values['alpha'])));
            $this->assertEqualsWithDelta($expected, $values['a'], 1e-9);
            $seen[(string)$values['m']] = true;
        }
        $this->assertCount(17, $seen);
        $this->assertSame(2.0, params::values($defs, 7, 'min')['m']);
        $this->assertSame(10.0, params::values($defs, 7, 'max')['m']);
        $this->assertSame(0.25, params::values($defs, 7, 'max')['mu']);
    }

    /**
     * A formula with a value that is not defined, or that gives no number, makes the values fail.
     */
    public function test_values_fail(): void {
        $this->assertNull(params::values(params::parse('a = b + 1')['defs'], 1));
        $this->assertNull(params::values(params::parse("x = 0 .. 0\ny = 1/x")['defs'], 1));
        $this->assertSame([], params::values([], 1));
    }

    /**
     * Formulas.
     */
    public function test_evaluate(): void {
        $this->assertEqualsWithDelta(19.62, params::evaluate('m*9.81', ['m' => 2]), 1e-12);
        $this->assertEqualsWithDelta(1.0, params::evaluate('sin(pi()/2)', []), 1e-12);
        $this->assertEqualsWithDelta(8.0, params::evaluate('2^3', []), 1e-12);
        $this->assertNull(params::evaluate('m*9.81', []));
        $this->assertNull(params::evaluate('', []));
        $this->assertNull(params::evaluate('sqrt(-1)', []));
        $this->assertTrue(params::is_number('9.81'));
        $this->assertTrue(params::is_number('1,6e-19'));
        $this->assertFalse(params::is_number('m*9.81'));
    }

    /**
     * Values in the text, with the decimal separator of the language.
     */
    public function test_substitute(): void {
        $values = ['m' => 2.5, 'a' => 3.14159265, 'q' => 1.6e-19, 'n' => 12.0];
        $this->assertSame(
            'm = 2.5 kg, a = 3.14 m/s², q = 1.6·10^-19 C, n = 12, {x}',
            params::substitute('m = {m} kg, a = {a:2} m/s², q = {q} C, n = {n}, {x}', $values)
        );
        $this->assertSame('3.14159', params::format(3.14159265));
        $this->assertSame('0.00', params::format(-0.0001, 2));
        $this->assertSame(['x', 'y'], params::unknown_placeholders('{m} {x} {y:2} {x} {M}', ['m']));
    }
}

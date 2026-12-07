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
 * Tests of the check of a numeric answer with a unit.
 *
 * @package    qtype_physlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_physlab\local\checker
 */
final class checker_test extends \basic_testcase {
    /**
     * Cases: response, answer, unit, tolerance, expected result.
     *
     * @return array
     */
    public static function cases_provider(): array {
        return [
            'same unit' => ['20 m/s', '20', 'm/s', '', checker::CORRECT],
            'other unit of speed' => ['72 km/h', '20', 'm/s', '', checker::CORRECT],
            'decimal comma' => ['9,81 m/s²', '9.81', 'm/s^2', '1%', checker::CORRECT],
            'within percent' => ['9.7 m/s^2', '9.81', 'm/s^2', '2%', checker::CORRECT],
            'outside percent' => ['9.5 m/s^2', '9.81', 'm/s^2', '2%', checker::WRONG],
            'absolute tolerance in the unit of the question' => ['1.05 kJ', '1', 'kJ', '0.1', checker::CORRECT],
            'absolute tolerance exceeded' => ['1.2 kJ', '1', 'kJ', '0.1', checker::WRONG],
            'kelvin for celsius' => ['298.15 K', '25', '°C', '', checker::CORRECT],
            'scientific notation' => ['1,6·10^-19 C', '1.6e-19', 'C', '1%', checker::CORRECT],
            'electronvolts for joules' => ['1 eV', '1.602176634e-19', 'J', '', checker::CORRECT],
            'missing unit, right number' => ['20', '20', 'm/s', '', checker::NUMBER],
            'wrong kind of unit, right number' => ['20 m', '20', 'm/s', '', checker::NUMBER],
            'missing unit, wrong number' => ['25', '20', 'm/s', '', checker::UNIT],
            'wrong kind of unit, wrong number' => ['25 m', '20', 'm/s', '', checker::UNIT],
            'right number in celsius without the unit' => ['25', '25', '°C', '', checker::NUMBER],
            'pure number' => ['0.25', '0.25', '', '', checker::CORRECT],
            'not a number' => ['twenty', '20', 'm/s', '', checker::UNPARSED],
            'unknown unit, right number' => ['20 parsecs/fortnight', '20', 'm/s', '', checker::NUMBER],
            'unknown unit' => ['25 parsecs/fortnight', '20', 'm/s', '', checker::UNPARSED],
        ];
    }

    /**
     * Check one case.
     *
     * @dataProvider cases_provider
     * @param string $response
     * @param string $answer
     * @param string $unit
     * @param string $tolerance
     * @param string $expected
     */
    public function test_check(string $response, string $answer, string $unit, string $tolerance, string $expected): void {
        $this->assertSame($expected, checker::check($response, $answer, $unit, $tolerance));
    }

    /**
     * The form checks the answer, the unit and the tolerance.
     */
    public function test_valid_fields(): void {
        $this->assertTrue(checker::valid_answer('9.81', 'm/s^2'));
        $this->assertTrue(checker::valid_answer('1,6e-19', 'C'));
        $this->assertFalse(checker::valid_answer('9.81 m/s^2', 'm/s^2'));
        $this->assertFalse(checker::valid_answer('9.81', 'furlong'));
        $this->assertTrue(checker::valid_tolerance('2%'));
        $this->assertTrue(checker::valid_tolerance('0,05'));
        $this->assertTrue(checker::valid_tolerance(''));
        $this->assertFalse(checker::valid_tolerance('-1'));
        $this->assertFalse(checker::valid_tolerance('2 m'));
    }
}

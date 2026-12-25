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
 * The checks of the laboratory exercises: rows measured in filter_physlab (tests/fixtures/lab-vectors.json, written by
 * filter_physlab/tests/fixtures/make-vectors.mjs) are all valid and give the same result; made-up rows are not.
 *
 * @package    qtype_physlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_physlab\local\labs
 */
final class labs_test extends \basic_testcase {
    /**
     * The measured cases.
     *
     * @return array
     */
    private function cases(): array {
        return json_decode(file_get_contents(__DIR__ . '/../fixtures/lab-vectors.json'), true);
    }

    /**
     * The unit of the result of every exercise can be read, or no answer to it would ever be right.
     */
    public function test_units_can_be_read(): void {
        foreach (labs::LABS as $lab => $definition) {
            $this->assertNotNull(units::parse_unit($definition['unit']), $lab);
        }
        $this->assertSame(checker::CORRECT, checker::check('1.1 mrad', '1.1', 'mrad', '5%'));
    }

    /**
     * Every measured row is valid, the result is that of the filter, and the hidden resistor is the same.
     */
    public function test_measured_rows(): void {
        $cases = $this->cases();
        $this->assertCount(22, $cases);
        foreach ($cases as $case) {
            $lab = $case['preset'];
            $name = $lab . ' ' . $case['seed'];
            $this->assertTrue(labs::is_lab($lab), $name);
            $valid = labs::valid_rows($lab, $case['rows'], $case['seed']);
            $this->assertCount(count($case['rows']), $valid, $name);
            $expected = $case['summary'][labs::LABS[$lab]['result']];
            $this->assertEqualsWithDelta($expected, labs::result($lab, $valid), 1e-9 * abs($expected), $name);
            foreach ($case['truth'] as $key => $value) {
                $this->assertEqualsWithDelta($value, labs::hidden($lab, $case['seed'])[$key], 1e-12, $name);
            }
        }
    }

    /**
     * The measured rows written as the question stores them (a header, tabs) are read back the same.
     */
    public function test_table_text(): void {
        foreach ($this->cases() as $case) {
            $columns = labs::columns($case['preset']);
            $lines = [implode("\t", $columns)];
            foreach ($case['rows'] as $row) {
                $lines[] = implode("\t", array_map(fn($c) => sprintf('%.17G', $row[$c]), $columns));
            }
            $rows = labs::parse_table(implode("\n", $lines), $case['preset']);
            $this->assertEqualsWithDelta($case['rows'], $rows, 1e-12, $case['preset']);
        }
    }

    /**
     * Pasted tables: decimal commas, semicolons, the minus sign, headers and short lines.
     */
    public function test_parse_table(): void {
        $text = "U (V)\tI (mA)\n1,5\t31,9\n3; 63.8\nx 1\n4\n2 −0.5 9\n";
        $this->assertSame(
            [['U' => 1.5, 'I' => 31.9], ['U' => 3.0, 'I' => 63.8], ['U' => 2.0, 'I' => -0.5]],
            labs::parse_table($text, 'lab-ohm')
        );
        $this->assertSame([], labs::parse_table($text, 'no-such-lab'));
        $this->assertCount(labs::MAX_ROWS, labs::parse_table(str_repeat("1\t2\n", 300), 'lab-ohm'));
    }

    /**
     * Made-up rows are not valid: another resistor, a wrong sum, a temperature off the plateau, numbers that do not
     * follow from each other.
     */
    public function test_invalid_rows(): void {
        $cases = $this->cases();
        $ohm = $cases[1];
        $this->assertSame(47, $ohm['truth']['R']);
        // Seed 1 hides 220 Ω, so the rows measured with seed 7 are not valid.
        $this->assertSame([], labs::valid_rows('lab-ohm', $ohm['rows'], 1));
        $this->assertFalse(labs::valid_row('lab-ohm', ['U' => 6, 'I' => 6000 / 47 * 1.1], 7));
        $this->assertTrue(labs::valid_row('lab-ohm', ['U' => 6, 'I' => round(6000 / 47, 2)], 7));
        $this->assertFalse(labs::valid_row('lab-ohm', ['U' => 20, 'I' => 20000 / 47], 7));

        $this->assertTrue(labs::valid_row('lab-reaction-time', ['d' => 0.2, 't' => sqrt(0.4 / 9.81)], 1));
        $this->assertFalse(labs::valid_row('lab-reaction-time', ['d' => 0.2, 't' => 0.15], 1));
        $this->assertFalse(labs::valid_row('lab-reaction-time', ['d' => 0.6, 't' => sqrt(1.2 / 9.81)], 1));

        $this->assertTrue(labs::valid_row('lab-salt-freezing', ['salt' => 40, 't' => 6, 'T' => -2.6], 1));
        $this->assertFalse(labs::valid_row('lab-salt-freezing', ['salt' => 40, 't' => 6, 'T' => 5], 1));
        $this->assertFalse(labs::valid_row('lab-salt-freezing', ['salt' => 0, 't' => 6, 'T' => -3], 1));

        $mixing = $cases[6]['rows'][0];
        $this->assertTrue(labs::valid_row('lab-mixing-water', $mixing, 1));
        $this->assertFalse(labs::valid_row('lab-mixing-water', ['Tcalc' => $mixing['Tcalc'] + 1] + $mixing, 1));
        $this->assertFalse(labs::valid_row('lab-mixing-water', ['Tmix' => 95, 'diff' => 95 - $mixing['Tcalc']] + $mixing, 1));

        $pendulum = $cases[4]['rows'][1];
        $this->assertTrue(labs::valid_row('lab-energy-pendulum', $pendulum, 1));
        $this->assertFalse(labs::valid_row('lab-energy-pendulum', ['ratio' => 0.5] + $pendulum, 1));
        $toofast = ['Ek' => $pendulum['Ek'] * 1.5, 'ratio' => $pendulum['ratio'] * 1.5] + $pendulum;
        $this->assertFalse(labs::valid_row('lab-energy-pendulum', $toofast, 1));
    }

    /**
     * The exercises of the second grade reject rows that no instrument could give.
     */
    public function test_second_grade_rows(): void {
        $tangent = ['turns' => 5, 'I' => 0.3, 'alpha' => 20.0, 'tan' => tan(deg2rad(20)), 'Bc' => 9.42477796];
        $this->assertTrue(labs::valid_row('lab-tangent-galvanometer', $tangent, 4));
        $this->assertFalse(labs::valid_row('lab-tangent-galvanometer', ['alpha' => 60.0, 'tan' => tan(deg2rad(60))] + $tangent, 4));
        $this->assertFalse(labs::valid_row('lab-tangent-galvanometer', ['turns' => 5.5] + $tangent, 4));
        $this->assertFalse(labs::valid_row('lab-tangent-galvanometer', ['tan' => 0.5] + $tangent, 4));

        $t10 = 20 * M_PI * sqrt(1 / 9.81);
        $swing = ['L' => 1.0, 't10' => round($t10, 2), 'Tp' => round($t10, 2) / 10, 'Tsq' => (round($t10, 2) / 10) ** 2];
        $this->assertTrue(labs::valid_row('lab-g-pendulum', $swing, 1));
        $this->assertFalse(labs::valid_row('lab-g-pendulum', ['L' => 1.5] + $swing, 1));
        $this->assertFalse(labs::valid_row('lab-g-pendulum', ['Tsq' => 1.0] + $swing, 1));

        $truth = labs::hidden('measure-ruler', 5)['truth'];
        $this->assertTrue(labs::valid_row('measure-ruler', ['value' => $truth + 0.001], 5));
        $this->assertFalse(labs::valid_row('measure-ruler', ['value' => $truth + 0.01], 5));
        $this->assertTrue(labs::valid_row('measure-stopwatch', ['value' => 0.45], 5));
        $this->assertFalse(labs::valid_row('measure-stopwatch', ['value' => 0.9], 5));

        $theta = labs::hidden('lab-laser-divergence', 9)['theta'];
        $this->assertTrue(labs::valid_row('lab-laser-divergence', ['Lwall' => 5.0, 'D' => 1 + 5 * $theta], 9));
        $this->assertFalse(labs::valid_row('lab-laser-divergence', ['Lwall' => 5.0, 'D' => 12.0], 9));
        $this->assertFalse(labs::valid_row('lab-laser-divergence', ['Lwall' => 15.0, 'D' => 1 + 15 * $theta], 9));
        $this->assertNull(labs::result('lab-laser-divergence', [['Lwall' => 2.0, 'D' => 3.0], ['Lwall' => 5.0, 'D' => 2.0]]));
    }

    /**
     * Too few rows give no result.
     */
    public function test_result(): void {
        $this->assertNull(labs::result('lab-ohm', []));
        $this->assertNull(labs::result('lab-salt-freezing', [['salt' => 20, 't' => 5, 'T' => -1.3]]));
        $this->assertEqualsWithDelta(47.0, labs::result('lab-ohm', [['U' => 4.7, 'I' => 100]]), 1e-9);
    }
}

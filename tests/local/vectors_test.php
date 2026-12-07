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
 * The PHP copies of noise, units and fit give the same numbers as the JavaScript engine of filter_physlab: both are
 * tested against the vectors in tests/fixtures, written by filter_physlab/tests/fixtures/make-vectors.mjs.
 *
 * @package    qtype_physlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_physlab\local\noise
 * @covers     \qtype_physlab\local\units
 * @covers     \qtype_physlab\local\fit
 */
final class vectors_test extends \basic_testcase {
    /**
     * A file of vectors.
     *
     * @param string $name
     * @return array
     */
    private function load(string $name): array {
        return json_decode(file_get_contents(__DIR__ . '/../fixtures/' . $name), true);
    }

    /**
     * Assert two numbers are equal up to rounding (JavaScript and PHP may differ in the last bit of log, cos and pow).
     *
     * @param float|null $expected
     * @param float|null $actual
     * @param string $message
     */
    private function assert_close(?float $expected, ?float $actual, string $message = ''): void {
        if ($expected === null || $actual === null) {
            $this->assertSame($expected, $actual, $message);
            return;
        }
        $this->assertEqualsWithDelta($expected, $actual, 1e-12 * max(1, abs($expected)), $message);
    }

    /**
     * Hashes and the uniform sequences are bit for bit the same.
     */
    public function test_noise_sequences(): void {
        $vectors = $this->load('noise-vectors.json');
        foreach ($vectors['hashes'] as $case) {
            $this->assertSame($case['hash'], noise::hash_seed($case['text']), $case['text']);
        }
        foreach ($vectors['sequences'] as $case) {
            $rng = new noise($case['seed']);
            foreach ($case['next'] as $value) {
                $this->assertSame((float)$value, $rng->next(), (string)$case['seed']);
            }
        }
    }

    /**
     * Normal numbers and instrument readings.
     */
    public function test_noise_gauss_and_readings(): void {
        $vectors = $this->load('noise-vectors.json');
        foreach ($vectors['gauss'] as $case) {
            $rng = new noise($case['seed']);
            foreach ($case['values'] as $value) {
                $this->assert_close($value, $rng->gauss(9.81, 0.05), (string)$case['seed']);
            }
        }
        foreach ($vectors['readings'] as $case) {
            $rng = new noise($case['seed']);
            foreach ($case['readings'] as $value) {
                $this->assert_close($value, $rng->reading($case['value'], $case['instrument']), $case['seed']);
            }
        }
    }

    /**
     * Quantities as students type them, and conversions.
     */
    public function test_units(): void {
        $vectors = $this->load('units-vectors.json');
        foreach ($vectors['quantities'] as $case) {
            $parsed = units::parse_quantity($case['text']);
            if ($case['result'] === null) {
                $this->assertNull($parsed, $case['text']);
                continue;
            }
            $this->assertNotNull($parsed, $case['text']);
            $this->assert_close($case['result']['value'], $parsed['value'], $case['text']);
            $this->assertSame($case['result']['dims'], $parsed['dims'], $case['text']);
            $this->assertSame($case['result']['digits'], $parsed['digits'], $case['text']);
        }
        foreach ($vectors['conversions'] as $case) {
            $converted = units::convert($case['value'], $case['from'], $case['to']);
            $this->assert_close($case['result'], $converted, $case['from'] . ' ' . $case['to']);
        }
    }

    /**
     * Straight-line fits and statistics.
     */
    public function test_fit(): void {
        $vectors = $this->load('fit-vectors.json');
        $linear = fit::linear($vectors['linear']['xs'], $vectors['linear']['ys']);
        foreach ($vectors['linear']['result'] as $key => $value) {
            $this->assert_close($value, $linear[$key], $key);
        }
        $origin = fit::origin($vectors['origin']['xs'], $vectors['origin']['ys']);
        foreach ($vectors['origin']['result'] as $key => $value) {
            $this->assert_close($value, $origin[$key], $key);
        }
        $this->assert_close($vectors['stats']['mean'], fit::mean($vectors['stats']['xs']));
        $this->assert_close($vectors['stats']['stdev'], fit::stdev($vectors['stats']['xs']));
        $this->assertNull(fit::linear([1, 1], [2, 3]));
        $this->assertNull(fit::origin([0], [1]));
    }
}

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
 * Checks a numeric answer with a unit: the student may use any unit of the same kind (km/h for m/s, kJ for J).
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class checker {
    /** @var string The answer is right. */
    public const CORRECT = 'correct';
    /** @var string The value is wrong. */
    public const WRONG = 'wrong';
    /** @var string The unit measures something else, or is missing. */
    public const UNIT = 'unit';
    /** @var string The answer is not a number with a unit. */
    public const UNPARSED = 'unparsed';
    /** @var string The number is right in the unit of the question, but the unit is missing or wrong. */
    public const NUMBER = 'number';

    /** @var float Relative tolerance when the question gives none: only rounding errors. */
    private const ROUNDING = 1e-9;

    /**
     * Is a tolerance valid: a number, or a number with % for a relative tolerance?
     *
     * @param string $tolerance
     * @return bool
     */
    public static function valid_tolerance(string $tolerance): bool {
        return trim($tolerance) === '' || (bool)preg_match('/^\d+(?:[.,]\d+)?\s*%?$/', trim($tolerance));
    }

    /**
     * Is the expected answer valid: a number without a unit, and a unit that can be parsed?
     *
     * @param string $answer
     * @param string $unit
     * @return bool
     */
    public static function valid_answer(string $answer, string $unit): bool {
        $number = units::parse_number($answer);
        return $number !== null && trim($number['rest']) === '' && units::parse_unit($unit) !== null;
    }

    /**
     * Check a response.
     *
     * @param string $response what the student typed, for example "20 m/s" or "72 km/h"
     * @param string $answer the expected number, in the unit of the question
     * @param string $unit the unit of the question; empty for a pure number
     * @param string $tolerance absolute in the unit of the question ("0.1"), or relative ("2%"); empty for exact
     * @return string one of the constants
     */
    public static function check(string $response, string $answer, string $unit, string $tolerance): string {
        $expected = units::parse_quantity(trim($answer) . ' ' . trim($unit));
        if ($expected === null) {
            return self::UNPARSED;
        }
        $unitinfo = units::parse_unit($unit);
        $allowed = self::ROUNDING * abs($expected['value']);
        $tolerance = str_replace(',', '.', trim($tolerance));
        if (str_ends_with($tolerance, '%')) {
            $allowed += abs($expected['value']) * (float)rtrim($tolerance, '% ') / 100;
        } else if ($tolerance !== '') {
            $allowed += (float)$tolerance * $unitinfo['factor'];
        }
        $given = units::parse_quantity($response);
        if ($given !== null && $given['dims'] === $expected['dims']) {
            return abs($given['value'] - $expected['value']) <= $allowed ? self::CORRECT : self::WRONG;
        }
        // The number alone, read in the unit of the question: right number, missing or wrong unit.
        $number = units::parse_number($response);
        if ($number !== null && trim($unit) !== '') {
            $value = ($number['value'] + $unitinfo['offset']) * $unitinfo['factor'];
            if (abs($value - $expected['value']) <= $allowed) {
                return self::NUMBER;
            }
        }
        return $given === null ? self::UNPARSED : self::UNIT;
    }
}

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

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/mathslib.php');

/**
 * Per-student parameters of a question: each attempt draws its own values from a seed.
 *
 * One definition per line, evaluated in order:
 * - `m = 2 .. 10 step 0.5`: a value from 2 to 10 in steps of 0.5 (the step defaults to 1);
 * - `mu = {0.1, 0.2, 0.25}`: one of the listed values;
 * - `a = g*(sin(alpha*pi()/180) - mu*cos(alpha*pi()/180))`: a formula of the values defined above.
 * Names are lowercase: a letter, then letters, digits or _. Lines starting with # are comments.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class params {
    /** @var string Pattern of a name. */
    public const NAME = '[a-z][a-z0-9_]*';

    /** @var int Most values a range may have. */
    private const MAX_STEPS = 100000;

    /** @var int Most definitions of a question. */
    public const MAX_LINES = 30;

    /**
     * Parse the definitions.
     *
     * @param string $text
     * @return array ['defs' => list of definitions, 'errors' => list of [line number, error key]]
     */
    public static function parse(string $text): array {
        $defs = [];
        $errors = [];
        $names = [];
        $lines = preg_split('/\r\n|\r|\n/', $text);
        foreach ($lines as $i => $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $def = self::parse_line($line, $names);
            if (is_string($def)) {
                $errors[] = [$i + 1, $def];
                continue;
            }
            $names[] = $def['name'];
            $defs[] = $def;
        }
        if (count($defs) > self::MAX_LINES) {
            $errors[] = [0, 'params_toomany'];
        }
        return ['defs' => $defs, 'errors' => $errors];
    }

    /**
     * Parse one definition.
     *
     * @param string $line
     * @param array $names names defined above
     * @return array|string the definition, or the key of an error
     */
    private static function parse_line(string $line, array $names): array|string {
        if (!preg_match('/^(' . self::NAME . ')\s*=\s*(.+)$/', $line, $m)) {
            return 'params_syntax';
        }
        [, $name, $rhs] = $m;
        if (in_array($name, $names, true)) {
            return 'params_twice';
        }
        $number = '(-?\d+(?:\.\d+)?(?:e[-+]?\d+)?)';
        if (preg_match('/^' . $number . '\s*\.\.\s*' . $number . '(?:\s+step\s+' . $number . ')?$/i', $rhs, $r)) {
            $min = (float)$r[1];
            $max = (float)$r[2];
            $step = isset($r[3]) ? (float)$r[3] : 1.0;
            if ($step <= 0 || $max < $min || ($max - $min) / $step > self::MAX_STEPS) {
                return 'params_range';
            }
            $decimals = max(self::decimals($r[1]), self::decimals($r[3] ?? '1'));
            return ['name' => $name, 'kind' => 'range', 'min' => $min, 'max' => $max, 'step' => $step,
                'decimals' => $decimals];
        }
        if (preg_match('/^\{(.*)\}$/', $rhs, $r)) {
            $values = [];
            foreach (explode(',', $r[1]) as $item) {
                if (!preg_match('/^' . $number . '$/i', trim($item))) {
                    return 'params_list';
                }
                $values[] = (float)trim($item);
            }
            return ['name' => $name, 'kind' => 'list', 'values' => $values];
        }
        $formula = new \calc_formula('=' . $rhs);
        if ($formula->get_error() !== false) {
            return 'params_formula';
        }
        return ['name' => $name, 'kind' => 'formula', 'formula' => $rhs];
    }

    /**
     * Digits after the decimal point of a number as written.
     *
     * @param string $number
     * @return int
     */
    private static function decimals(string $number): int {
        if (stripos($number, 'e') !== false) {
            return 10;
        }
        $dot = strpos($number, '.');
        return $dot === false ? 0 : strlen($number) - $dot - 1;
    }

    /**
     * The values of one attempt. A range or list value is drawn from the seed: the n-th draw of the generator is used
     * for the n-th drawn definition, so adding a formula does not change the other values.
     *
     * @param array $defs parsed definitions
     * @param int $seed seed of the attempt
     * @param string|null $pick 'min' or 'max' to take the first or last value of every range and list (checks)
     * @return array|null name => value, or null when a formula cannot be evaluated
     */
    public static function values(array $defs, int $seed, ?string $pick = null): ?array {
        $rng = new noise($seed);
        $values = [];
        foreach ($defs as $def) {
            if ($def['kind'] === 'range') {
                $count = (int)floor(($def['max'] - $def['min']) / $def['step'] + 1e-9) + 1;
                $index = $pick === 'min' ? 0 : ($pick === 'max' ? $count - 1 : $rng->int(0, $count - 1));
                $values[$def['name']] = round($def['min'] + $index * $def['step'], $def['decimals']);
            } else if ($def['kind'] === 'list') {
                $count = count($def['values']);
                $index = $pick === 'min' ? 0 : ($pick === 'max' ? $count - 1 : $rng->int(0, $count - 1));
                $values[$def['name']] = $def['values'][$index];
            } else {
                $value = self::evaluate($def['formula'], $values);
                if ($value === null) {
                    return null;
                }
                $values[$def['name']] = $value;
            }
        }
        return $values;
    }

    /**
     * Evaluate a formula of the values.
     *
     * @param string $formula for example m*9.81 or sqrt(2*h/g)
     * @param array $values name => value
     * @return float|null null when the formula is invalid, uses an unknown name or gives no finite number
     */
    public static function evaluate(string $formula, array $values): ?float {
        if (trim($formula) === '') {
            return null;
        }
        $calc = new \calc_formula('=' . $formula, $values);
        $result = $calc->evaluate();
        if ($result === false || !is_numeric($result) || !is_finite((float)$result)) {
            return null;
        }
        return (float)$result;
    }

    /**
     * Is a formula a plain number?
     *
     * @param string $formula
     * @return bool
     */
    public static function is_number(string $formula): bool {
        $number = units::parse_number($formula);
        return $number !== null && trim($number['rest']) === '';
    }

    /**
     * Write a value for the question text: at most 6 significant figures, or the given decimals, with the decimal
     * separator of the language.
     *
     * @param float $value
     * @param int|null $decimals
     * @return string
     */
    public static function format(float $value, ?int $decimals = null): string {
        if ($decimals !== null) {
            $text = number_format($value, $decimals, '.', '');
        } else {
            $text = sprintf('%.6G', $value);
            if (stripos($text, 'E') !== false) {
                [$mantissa, $exponent] = explode('E', strtoupper($text));
                $mantissa = rtrim(rtrim($mantissa, '0'), '.');
                $text = $mantissa . '·10^' . (int)$exponent;
            }
        }
        if (str_starts_with($text, '-') && (float)$text == 0) {
            $text = substr($text, 1);
        }
        return str_replace('.', get_string('decsep', 'langconfig'), $text);
    }

    /**
     * Replace {name} and {name:decimals} in a text with the values.
     *
     * @param string $text
     * @param array $values
     * @return string
     */
    public static function substitute(string $text, array $values): string {
        return preg_replace_callback('/\{(' . self::NAME . ')(?::(\d))?\}/', function (array $m) use ($values): string {
            if (!array_key_exists($m[1], $values)) {
                return $m[0];
            }
            return self::format($values[$m[1]], isset($m[2]) ? (int)$m[2] : null);
        }, $text);
    }

    /**
     * Placeholders of a text that name no value.
     *
     * @param string $text
     * @param array $names
     * @return array
     */
    public static function unknown_placeholders(string $text, array $names): array {
        preg_match_all('/\{(' . self::NAME . ')(?::\d)?\}/', $text, $m);
        return array_values(array_unique(array_diff($m[1], $names)));
    }
}

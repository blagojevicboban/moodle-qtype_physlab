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
 * Physical quantities with units, the PHP copy of filter_physlab/engine/units: parses what a student types
 * ("72 km/h", "9,81 m/s^2", "1.6·10^-19 C") into an SI value and a dimension vector. Both are tested against
 * tests/fixtures/units-vectors.json.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class units {
    /** @var float[] SI prefixes, in the order they are tried. */
    public const PREFIXES = [
        'p' => 1e-12, 'n' => 1e-9, 'u' => 1e-6, 'µ' => 1e-6, 'μ' => 1e-6, 'm' => 1e-3, 'c' => 1e-2, 'd' => 1e-1,
        'h' => 1e2, 'k' => 1e3, 'M' => 1e6, 'G' => 1e9,
    ];

    /** @var array Units: [factor to SI, dimension vector (m, kg, s, A, K, mol), prefixable]. */
    public const UNITS = [
        'm' => [1, [1, 0, 0, 0, 0, 0], true],
        'g' => [1e-3, [0, 1, 0, 0, 0, 0], true],
        's' => [1, [0, 0, 1, 0, 0, 0], true],
        'A' => [1, [0, 0, 0, 1, 0, 0], true],
        'K' => [1, [0, 0, 0, 0, 1, 0], true],
        'mol' => [1, [0, 0, 0, 0, 0, 1], true],
        'N' => [1, [1, 1, -2, 0, 0, 0], true],
        'J' => [1, [2, 1, -2, 0, 0, 0], true],
        'W' => [1, [2, 1, -3, 0, 0, 0], true],
        'Pa' => [1, [-1, 1, -2, 0, 0, 0], true],
        'C' => [1, [0, 0, 1, 1, 0, 0], true],
        'V' => [1, [2, 1, -3, -1, 0, 0], true],
        'Ω' => [1, [2, 1, -3, -2, 0, 0], true],
        'ohm' => [1, [2, 1, -3, -2, 0, 0], true],
        'F' => [1, [-2, -1, 4, 2, 0, 0], true],
        'Hz' => [1, [0, 0, -1, 0, 0, 0], true],
        'T' => [1, [0, 1, -2, -1, 0, 0], true],
        'Wb' => [1, [2, 1, -2, -1, 0, 0], true],
        'H' => [1, [2, 1, -2, -2, 0, 0], true],
        'Wh' => [3600, [2, 1, -2, 0, 0, 0], true],
        'eV' => [1.602176634e-19, [2, 1, -2, 0, 0, 0], true],
        'L' => [1e-3, [3, 0, 0, 0, 0, 0], true],
        'Bq' => [1, [0, 0, -1, 0, 0, 0], true],
        'Gy' => [1, [2, 0, -2, 0, 0, 0], true],
        'Sv' => [1, [2, 0, -2, 0, 0, 0], true],
        'min' => [60, [0, 0, 1, 0, 0, 0], false],
        'h' => [3600, [0, 0, 1, 0, 0, 0], false],
        'day' => [86400, [0, 0, 1, 0, 0, 0], false],
        'year' => [31557600, [0, 0, 1, 0, 0, 0], false],
        't' => [1000, [0, 1, 0, 0, 0, 0], false],
        'bar' => [1e5, [-1, 1, -2, 0, 0, 0], false],
        'atm' => [101325, [-1, 1, -2, 0, 0, 0], false],
        'cal' => [4.184, [2, 1, -2, 0, 0, 0], true],
        'au' => [149597870700, [1, 0, 0, 0, 0, 0], false],
        'ly' => [9460730472580800, [1, 0, 0, 0, 0, 0], false],
        'pc' => [3.085677581491367e16, [1, 0, 0, 0, 0, 0], false],
        'rad' => [1, [0, 0, 0, 0, 0, 0], false],
        '°' => [M_PI / 180, [0, 0, 0, 0, 0, 0], false],
        'deg' => [M_PI / 180, [0, 0, 0, 0, 0, 0], false],
        '%' => [0.01, [0, 0, 0, 0, 0, 0], false],
    ];

    /** @var float[] Temperature scales with an offset; only valid as the whole unit. */
    private const OFFSET_UNITS = ['°C' => 273.15, 'degC' => 273.15, '℃' => 273.15];

    /** @var string[] Superscript characters. */
    private const SUPERSCRIPTS = ['⁰' => '0', '¹' => '1', '²' => '2', '³' => '3', '⁴' => '4', '⁵' => '5', '⁶' => '6',
        '⁷' => '7', '⁸' => '8', '⁹' => '9', '⁻' => '-'];

    /** @var string[] The tokens of the unit being parsed. */
    private array $tokens = [];

    /** @var int The position in the tokens. */
    private int $pos = 0;

    /**
     * Replace superscript digits by ^digits and the typographic minus by a hyphen.
     *
     * @param string $text
     * @return string
     */
    private static function normalise(string $text): string {
        $text = preg_replace_callback(
            '/[⁻⁰¹²³⁴⁵⁶⁷⁸⁹]+/u',
            fn($m) => '^' . strtr($m[0], self::SUPERSCRIPTS),
            $text
        );
        return trim(preg_replace('/[−–]/u', '-', $text));
    }

    /**
     * One unit symbol with an optional prefix.
     *
     * @param string $symbol
     * @return array|null ['factor' => float, 'dims' => int[]]
     */
    private static function lookup(string $symbol): ?array {
        if (isset(self::UNITS[$symbol])) {
            return ['factor' => self::UNITS[$symbol][0], 'dims' => self::UNITS[$symbol][1]];
        }
        foreach (self::PREFIXES as $prefix => $multiplier) {
            $prefix = (string)$prefix;
            $rest = substr($symbol, strlen($prefix));
            if (str_starts_with($symbol, $prefix) && $rest !== '' && isset(self::UNITS[$rest]) && self::UNITS[$rest][2]) {
                return ['factor' => self::UNITS[$rest][0] * $multiplier, 'dims' => self::UNITS[$rest][1]];
            }
        }
        return null;
    }

    /**
     * Parse a unit expression: symbols joined by *, · or a space, / divides the next factor, ^n, ² or a digit powers,
     * parentheses group ("J/(kg*K)").
     *
     * @param string $text
     * @return array|null ['factor' => float, 'dims' => int[], 'offset' => float]: SI value = (value + offset) * factor
     */
    public static function parse_unit(string $text): ?array {
        $source = self::normalise($text);
        if ($source === '') {
            return ['factor' => 1, 'dims' => [0, 0, 0, 0, 0, 0], 'offset' => 0];
        }
        if (isset(self::OFFSET_UNITS[$source])) {
            return ['factor' => 1, 'dims' => [0, 0, 0, 0, 1, 0], 'offset' => self::OFFSET_UNITS[$source]];
        }
        $parser = new self();
        preg_match_all('/[A-Za-zµμΩ°%]+|\^-?\d+|\d+|[*·\/()]|\s+|./u', $source, $matches);
        $parser->tokens = $matches[0];
        $unit = $parser->product();
        $parser->skip_space();
        if ($unit === null || $parser->pos !== count($parser->tokens)) {
            return null;
        }
        return ['factor' => $unit['factor'], 'dims' => $unit['dims'], 'offset' => 0];
    }

    /**
     * The current token.
     *
     * @return string|null
     */
    private function peek(): ?string {
        return $this->tokens[$this->pos] ?? null;
    }

    /**
     * Skip white space.
     */
    private function skip_space(): void {
        while ($this->pos < count($this->tokens) && preg_match('/^\s+$/u', $this->tokens[$this->pos])) {
            $this->pos++;
        }
    }

    /**
     * Factor: a symbol or a group in parentheses, with an optional power.
     *
     * @return array|null
     */
    private function factor(): ?array {
        $this->skip_space();
        $unit = null;
        if ($this->peek() === '(') {
            $this->pos++;
            $unit = $this->product();
            $this->skip_space();
            if ($unit === null || $this->peek() !== ')') {
                return null;
            }
            $this->pos++;
        } else if ($this->peek() !== null && preg_match('/^[A-Za-zµμΩ°%]+$/u', $this->peek())) {
            $unit = self::lookup($this->tokens[$this->pos++]);
        }
        if ($unit === null) {
            return null;
        }
        // A power: m^2, m², or m2 as students often type it.
        if ($this->peek() !== null && preg_match('/^\^?-?\d+$/', $this->peek())) {
            $power = (int)str_replace('^', '', $this->tokens[$this->pos++]);
            $unit = ['factor' => pow($unit['factor'], $power), 'dims' => array_map(fn($d) => $d * $power, $unit['dims'])];
        }
        return $unit;
    }

    /**
     * Product: factors joined by *, ·, a space or /.
     *
     * @return array|null
     */
    private function product(): ?array {
        $result = $this->factor();
        if ($result === null) {
            return null;
        }
        for (;;) {
            $before = $this->pos;
            $this->skip_space();
            $op = $this->peek();
            if ($op === null || $op === ')') {
                $this->pos = $op === ')' ? $this->pos : $before;
                return $result;
            }
            $divide = false;
            if ($op === '/' || $op === '*' || $op === '·') {
                $divide = $op === '/';
                $this->pos++;
            } else if ($this->pos === $before) {
                return null;
            }
            $next = $this->factor();
            if ($next === null) {
                return null;
            }
            $dims = [];
            foreach ($result['dims'] as $i => $d) {
                $dims[] = $divide ? $d - $next['dims'][$i] : $d + $next['dims'][$i];
            }
            $result = [
                'factor' => $divide ? $result['factor'] / $next['factor'] : $result['factor'] * $next['factor'],
                'dims' => $dims,
            ];
        }
    }

    /**
     * Parse a number as a student types it: decimal point or comma, exponent as e-19, ×10^-19, *10^-19 or ·10^-19.
     *
     * @param string $text
     * @return array|null ['value' => float, 'rest' => string, 'digits' => string]
     */
    public static function parse_number(string $text): ?array {
        $pattern = '/^([+-]?(?:\d+(?:[.,]\d*)?|[.,]\d+))(?:\s*[eE]([+-]?\d+)|\s*[x×*·]\s*10\s*\^\s*\(?([+-]?\d+)\)?)?\s*(.*)$/us';
        if (!preg_match($pattern, self::normalise($text), $m, PREG_UNMATCHED_AS_NULL)) {
            return null;
        }
        $exponent = $m[2] ?? $m[3];
        $value = (float)str_replace(',', '.', $m[1]) * ($exponent !== null ? pow(10, (int)$exponent) : 1);
        return is_finite($value) ? ['value' => $value, 'rest' => (string)$m[4], 'digits' => $m[1]] : null;
    }

    /**
     * Parse a quantity: a number followed by a unit.
     *
     * @param string $text
     * @return array|null ['value' => float in SI units, 'dims' => int[], 'digits' => string]
     */
    public static function parse_quantity(string $text): ?array {
        $number = self::parse_number($text);
        if ($number === null) {
            return null;
        }
        $unit = self::parse_unit($number['rest']);
        if ($unit === null) {
            return null;
        }
        return [
            'value' => ($number['value'] + $unit['offset']) * $unit['factor'],
            'dims' => $unit['dims'],
            'digits' => $number['digits'],
        ];
    }

    /**
     * Convert a value between two units.
     *
     * @param float $value
     * @param string $from
     * @param string $to
     * @return float|null null when the units do not measure the same thing
     */
    public static function convert(float $value, string $from, string $to): ?float {
        $a = self::parse_unit($from);
        $b = self::parse_unit($to);
        if ($a === null || $b === null || $a['dims'] !== $b['dims']) {
            return null;
        }
        return ($value + $a['offset']) * $a['factor'] / $b['factor'] - $b['offset'];
    }

    /**
     * The number of significant figures of a number as typed ("0.0340" has 3).
     *
     * @param string $digits
     * @return int
     */
    public static function significant_figures(string $digits): int {
        $mantissa = str_replace(',', '.', ltrim($digits, '+-'));
        $haspoint = str_contains($mantissa, '.');
        $all = ltrim(str_replace('.', '', $mantissa), '0');
        if (!$haspoint) {
            $all = rtrim($all, '0');
        }
        return max(strlen($all), 1);
    }
}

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
 * Seeded measurement noise, the PHP copy of filter_physlab/engine/noise: the same seed gives the same readings as in the
 * browser, so the server can rebuild the measurements a student saw. Both are tested against tests/fixtures/noise-vectors.json.
 *
 * The generator is mulberry32 on unsigned 32-bit values kept in PHP integers; the seed of a text is its FNV-1a hash.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class noise {
    /** @var int Mask of 32 bits. */
    private const MASK = 0xffffffff;

    /** @var int The state of the generator, an unsigned 32-bit value. */
    private int $state;

    /**
     * A generator.
     *
     * @param int|string $seed a whole number (used modulo 2^32) or a text that is hashed
     */
    public function __construct(int|string $seed) {
        $this->state = is_int($seed) ? ($seed & self::MASK) : self::hash_seed($seed);
    }

    /**
     * Math.imul of JavaScript on unsigned 32-bit values, without overflowing a 64-bit integer.
     *
     * @param int $a
     * @param int $b
     * @return int unsigned 32-bit result
     */
    public static function imul(int $a, int $b): int {
        $low = $a * ($b & 0xffff);
        $high = (($a * ($b >> 16)) & 0xffff) << 16;
        return ($low + $high) & self::MASK;
    }

    /**
     * The 32-bit FNV-1a hash of the UTF-8 bytes of a text.
     *
     * @param string $text
     * @return int
     */
    public static function hash_seed(string $text): int {
        $hash = 0x811c9dc5;
        $length = strlen($text);
        for ($i = 0; $i < $length; $i++) {
            $hash = self::imul($hash ^ ord($text[$i]), 0x01000193);
        }
        return $hash;
    }

    /**
     * Round half up, as Math.floor(x + 0.5) in JavaScript.
     *
     * @param float $value
     * @return float
     */
    public static function round_half_up(float $value): float {
        return floor($value + 0.5);
    }

    /**
     * The next number in [0, 1).
     *
     * @return float
     */
    public function next(): float {
        $this->state = ($this->state + 0x6d2b79f5) & self::MASK;
        $t = $this->state;
        $t = self::imul($t ^ ($t >> 15), $t | 1);
        $t = ($t ^ (($t + self::imul($t ^ ($t >> 7), $t | 61)) & self::MASK)) & self::MASK;
        return (($t ^ ($t >> 14)) & self::MASK) / 4294967296;
    }

    /**
     * A number in [min, max).
     *
     * @param float $min
     * @param float $max
     * @return float
     */
    public function uniform(float $min, float $max): float {
        return $min + ($max - $min) * $this->next();
    }

    /**
     * A whole number from min to max, both included.
     *
     * @param int $min
     * @param int $max
     * @return int
     */
    public function int(int $min, int $max): int {
        return $min + (int)floor($this->next() * ($max - $min + 1));
    }

    /**
     * A normally distributed number (Box-Muller; uses two numbers of the sequence).
     *
     * @param float $mean
     * @param float $sd standard deviation
     * @return float
     */
    public function gauss(float $mean = 0, float $sd = 1): float {
        $u1 = 1 - $this->next();
        $u2 = $this->next();
        return $mean + $sd * sqrt(-2 * log($u1)) * cos(2 * M_PI * $u2);
    }

    /**
     * One reading of an instrument: the true value with normal noise, rounded to the resolution of the instrument.
     *
     * @param float $value the true value
     * @param array $instrument sd (absolute), relative (standard deviation per unit of the value), resolution
     * @return float
     */
    public function reading(float $value, array $instrument = []): float {
        $sd = ($instrument['sd'] ?? 0) + abs($value) * ($instrument['relative'] ?? 0);
        $result = $this->gauss($value, $sd);
        $resolution = $instrument['resolution'] ?? 0;
        if ($resolution > 0) {
            $result = self::round_half_up($result / $resolution) * $resolution;
        }
        return $result;
    }
}

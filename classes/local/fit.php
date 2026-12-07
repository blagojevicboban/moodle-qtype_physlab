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
 * Statistics of the laboratory exercises, the PHP copy of filter_physlab/engine/fit. Both are tested against
 * tests/fixtures/fit-vectors.json.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class fit {
    /**
     * The arithmetic mean.
     *
     * @param float[] $xs
     * @return float NAN for an empty list
     */
    public static function mean(array $xs): float {
        return $xs ? array_sum($xs) / count($xs) : NAN;
    }

    /**
     * The sample standard deviation (divided by n - 1).
     *
     * @param float[] $xs
     * @return float NAN for fewer than two values
     */
    public static function stdev(array $xs): float {
        if (count($xs) < 2) {
            return NAN;
        }
        $m = self::mean($xs);
        $sum = 0.0;
        foreach ($xs as $x) {
            $sum += ($x - $m) * ($x - $m);
        }
        return sqrt($sum / (count($xs) - 1));
    }

    /**
     * The least squares line y = slope * x + intercept, with the standard errors of both and r².
     *
     * @param float[] $xs
     * @param float[] $ys
     * @return array|null slope, intercept, slopeError, interceptError, r2, n; null for fewer than two points, lists of
     *     different length or all x equal
     */
    public static function linear(array $xs, array $ys): ?array {
        $xs = array_values($xs);
        $ys = array_values($ys);
        $n = count($xs);
        if ($n < 2 || count($ys) !== $n) {
            return null;
        }
        $mx = self::mean($xs);
        $my = self::mean($ys);
        $sxx = 0.0;
        $sxy = 0.0;
        $syy = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $sxx += ($xs[$i] - $mx) * ($xs[$i] - $mx);
            $sxy += ($xs[$i] - $mx) * ($ys[$i] - $my);
            $syy += ($ys[$i] - $my) * ($ys[$i] - $my);
        }
        if ($sxx == 0) {
            return null;
        }
        $slope = $sxy / $sxx;
        $intercept = $my - $slope * $mx;
        $sse = 0.0;
        $sxsq = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $r = $ys[$i] - ($slope * $xs[$i] + $intercept);
            $sse += $r * $r;
            $sxsq += $xs[$i] * $xs[$i];
        }
        $s2 = $n > 2 ? $sse / ($n - 2) : 0;
        return [
            'slope' => $slope,
            'intercept' => $intercept,
            'slopeError' => sqrt($s2 / $sxx),
            'interceptError' => sqrt($s2 * $sxsq / ($n * $sxx)),
            'r2' => $syy == 0 ? 1 : 1 - $sse / $syy,
            'n' => $n,
        ];
    }

    /**
     * The least squares line through the origin, y = slope * x.
     *
     * @param float[] $xs
     * @param float[] $ys
     * @return array|null slope, slopeError, n
     */
    public static function origin(array $xs, array $ys): ?array {
        $xs = array_values($xs);
        $ys = array_values($ys);
        $n = count($xs);
        if ($n < 1 || count($ys) !== $n) {
            return null;
        }
        $sxx = 0.0;
        $sxy = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $sxx += $xs[$i] * $xs[$i];
            $sxy += $xs[$i] * $ys[$i];
        }
        if ($sxx == 0) {
            return null;
        }
        $slope = $sxy / $sxx;
        $sse = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $r = $ys[$i] - $slope * $xs[$i];
            $sse += $r * $r;
        }
        return ['slope' => $slope, 'slopeError' => $n > 1 ? sqrt($sse / ($n - 1) / $sxx) : 0, 'n' => $n];
    }
}

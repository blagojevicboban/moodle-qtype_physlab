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
 * A graph that the student draws: the points they placed are compared with the expected curve at evenly spaced places.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class draw {
    /** @var int Most points of a drawing. */
    public const MAX_POINTS = 60;

    /** @var int Places along the expected curve where the drawing is compared. */
    public const SAMPLES = 20;

    /** @var float Tolerance when the teacher gives none: this part of the height of the graph. */
    public const DEFAULT_TOLERANCE = 0.08;

    /** @var float Part of the places that must agree for the full mark. */
    public const FULL = 0.9;

    /**
     * The points of a drawing, one "x; y" per line, in order of x.
     *
     * @param string $text
     * @return array[] x, y; empty when the text is not a drawing
     */
    public static function parse(string $text): array {
        $points = [];
        foreach (preg_split('/\R/u', trim($text)) as $line) {
            $parts = explode(';', str_replace(',', '.', $line));
            if (count($parts) !== 2 || !is_numeric(trim($parts[0])) || !is_numeric(trim($parts[1]))) {
                continue;
            }
            $x = (float)trim($parts[0]);
            $y = (float)trim($parts[1]);
            if (is_finite($x) && is_finite($y)) {
                $points[] = [$x, $y];
            }
            if (count($points) >= self::MAX_POINTS) {
                break;
            }
        }
        usort($points, fn($a, $b) => $a[0] <=> $b[0]);
        return $points;
    }

    /**
     * The value of a polyline at x (points in order of x); null outside of it.
     *
     * @param array[] $points
     * @param float $x
     * @return float|null
     */
    public static function value_at(array $points, float $x): ?float {
        $n = count($points);
        if ($n < 1 || $x < $points[0][0] - 1e-9 || $x > $points[$n - 1][0] + 1e-9) {
            return null;
        }
        for ($i = $n - 1; $i >= 1; $i--) {
            [$x0, $y0] = $points[$i - 1];
            [$x1, $y1] = $points[$i];
            if ($x >= $x0 - 1e-9 && $x <= $x1 + 1e-9) {
                return $x1 - $x0 < 1e-12 ? $y1 : $y0 + ($y1 - $y0) * ($x - $x0) / ($x1 - $x0);
            }
        }
        return $points[0][1];
    }

    /**
     * The allowed distance in y: a number, a percentage of the height of the expected graph, or the default.
     *
     * @param string $tolerance as the teacher wrote it
     * @param array[] $expected
     * @return float
     */
    public static function tolerance(string $tolerance, array $expected): float {
        $ys = array_column($expected, 1);
        $height = max(max($ys) - min($ys), 1e-9);
        $text = str_replace(',', '.', trim($tolerance));
        if ($text === '') {
            return self::DEFAULT_TOLERANCE * $height;
        }
        $value = (float)$text;
        return str_ends_with($text, '%') ? $value / 100 * $height : $value;
    }

    /**
     * How well a drawing follows the expected curve.
     *
     * @param array[] $expected points of the expected curve, in order of x
     * @param array[] $drawn points of the drawing, in order of x
     * @param float $tolerance allowed distance in y
     * @return array hit, total, fraction (0 to 1)
     */
    public static function compare(array $expected, array $drawn, float $tolerance): array {
        $total = self::SAMPLES;
        $hit = 0;
        if (count($expected) >= 2 && count($drawn) >= 2) {
            $x0 = $expected[0][0];
            $span = end($expected)[0] - $x0;
            for ($i = 0; $i < $total; $i++) {
                $x = $x0 + $span * ($i + 0.5) / $total;
                $want = self::value_at($expected, $x);
                $got = self::value_at($drawn, $x);
                if ($want !== null && $got !== null && abs($want - $got) <= $tolerance + 1e-9) {
                    $hit++;
                }
            }
        }
        $share = $hit / $total;
        return ['hit' => $hit, 'total' => $total, 'fraction' => $share >= self::FULL ? 1.0 : round($share, 7)];
    }

    /**
     * The axes of the drawing area from the expected curve: [xmin, xmax, xstep, ymin, ymax, ystep].
     *
     * @param array[] $expected
     * @return float[]
     */
    public static function axes(array $expected): array {
        [$xmin, $xmax, $xstep] = graph::axis(array_column($expected, 0));
        [$ymin, $ymax, $ystep] = graph::axis(array_column($expected, 1));
        return [$xmin, $xmax, $xstep, $ymin, $ymax, $ystep];
    }
}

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
 * A graph to read from (graph_read): points joined by straight lines, for example a v-t graph. Drawn on the server as
 * SVG, so the student sees it without JavaScript and the numbers of the attempt are never sent as data.
 *
 * Points: one per line, "x; y", where x and y are numbers or formulas of the parameters ("2; v", "t1 + 4; 0").
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class graph {
    /** @var int Most points of a graph. */
    public const MAX_POINTS = 50;

    /** @var int Width of the drawing. */
    private const WIDTH = 480;

    /** @var int Height of the drawing. */
    private const HEIGHT = 300;

    /** @var array Margins: left, right, top, bottom. */
    private const MARGIN = [56, 16, 16, 44];

    /**
     * Split the points into formulas.
     *
     * @param string $text
     * @return array|null list of [x formula, y formula], null when a line is not "x; y"
     */
    public static function parse(string $text): ?array {
        $points = [];
        foreach (preg_split('/\r\n|\r|\n/', $text) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = explode(';', $line);
            if (count($parts) !== 2 || trim($parts[0]) === '' || trim($parts[1]) === '') {
                return null;
            }
            $points[] = [trim($parts[0]), trim($parts[1])];
        }
        return count($points) > self::MAX_POINTS ? null : $points;
    }

    /**
     * The points of an attempt.
     *
     * @param array $formulas from parse()
     * @param array $values values of the attempt
     * @return array|null list of [x, y], null when a formula fails or x goes backwards
     */
    public static function points(array $formulas, array $values): ?array {
        $points = [];
        foreach ($formulas as [$fx, $fy]) {
            $x = params::evaluate($fx, $values);
            $y = params::evaluate($fy, $values);
            if ($x === null || $y === null) {
                return null;
            }
            if ($points && $x < end($points)[0]) {
                return null;
            }
            $points[] = [$x, $y];
        }
        return count($points) >= 2 ? $points : null;
    }

    /**
     * A round step for about n ticks over a span: 1, 2 or 5 times a power of ten.
     *
     * @param float $span
     * @param int $n
     * @return float
     */
    public static function nice_step(float $span, int $n = 6): float {
        if ($span <= 0) {
            return 1.0;
        }
        $raw = $span / $n;
        $power = 10 ** floor(log10($raw));
        foreach ([1, 2, 5, 10] as $factor) {
            if ($factor * $power >= $raw) {
                return $factor * $power;
            }
        }
        return 10 * $power;
    }

    /**
     * The axis range: from the smallest to the largest value (always with 0), widened to whole steps.
     *
     * @param array $values
     * @return array [min, max, step]
     */
    public static function axis(array $values): array {
        $min = min(0, min($values));
        $max = max(0, max($values));
        if ($max - $min < 1e-12) {
            $max = $min + 1;
        }
        $step = self::nice_step($max - $min);
        $min = floor($min / $step + 1e-9) * $step;
        $max = ceil($max / $step - 1e-9) * $step;
        return [$min, $max, $step];
    }

    /**
     * The SVG drawing: grid at every step, labelled axes, the line and its points.
     *
     * @param array $points from points()
     * @param string $xlabel for example "t (s)"
     * @param string $ylabel for example "v (m/s)"
     * @return string
     */
    public static function svg(array $points, string $xlabel, string $ylabel): string {
        [$left, $right, $top, $bottom] = self::MARGIN;
        $w = self::WIDTH - $left - $right;
        $h = self::HEIGHT - $top - $bottom;
        [$x0, $x1, $xs] = self::axis(array_column($points, 0));
        [$y0, $y1, $ys] = self::axis(array_column($points, 1));
        $px = fn(float $x): float => round($left + ($x - $x0) / ($x1 - $x0) * $w, 1);
        $py = fn(float $y): float => round($top + $h - ($y - $y0) / ($y1 - $y0) * $h, 1);

        $parts = [];
        for ($x = $x0; $x <= $x1 + $xs / 2; $x += $xs) {
            $parts[] = sprintf('<line x1="%s" y1="%s" x2="%s" y2="%s" class="grid"/>', $px($x), $top, $px($x), $top + $h);
            $parts[] = sprintf(
                '<text x="%s" y="%s" text-anchor="middle">%s</text>',
                $px($x),
                $top + $h + 16,
                params::format(round($x, 10))
            );
        }
        for ($y = $y0; $y <= $y1 + $ys / 2; $y += $ys) {
            $parts[] = sprintf('<line x1="%s" y1="%s" x2="%s" y2="%s" class="grid"/>', $left, $py($y), $left + $w, $py($y));
            $parts[] = sprintf(
                '<text x="%s" y="%s" text-anchor="end">%s</text>',
                $left - 6,
                $py($y) + 4,
                params::format(round($y, 10))
            );
        }
        $parts[] = sprintf(
            '<line x1="%s" y1="%s" x2="%s" y2="%s" class="axis"/>',
            $px(max($x0, min(0, $x1))),
            $top,
            $px(max($x0, min(0, $x1))),
            $top + $h
        );
        $parts[] = sprintf(
            '<line x1="%s" y1="%s" x2="%s" y2="%s" class="axis"/>',
            $left,
            $py(max($y0, min(0, $y1))),
            $left + $w,
            $py(max($y0, min(0, $y1)))
        );
        $line = implode(' ', array_map(fn($p) => $px($p[0]) . ',' . $py($p[1]), $points));
        $parts[] = '<polyline points="' . $line . '" class="curve"/>';
        foreach ($points as [$x, $y]) {
            $parts[] = sprintf('<circle cx="%s" cy="%s" r="3" class="dot"/>', $px($x), $py($y));
        }
        $parts[] = sprintf(
            '<text x="%s" y="%s" text-anchor="middle" class="label">%s</text>',
            $left + $w / 2,
            self::HEIGHT - 6,
            s($xlabel)
        );
        $parts[] = sprintf(
            '<text x="14" y="%s" text-anchor="middle" class="label" transform="rotate(-90 14 %s)">%s</text>',
            $top + $h / 2,
            $top + $h / 2,
            s($ylabel)
        );

        $style = '<style>.grid{stroke:#d0d4d9;stroke-width:1}.axis{stroke:#333;stroke-width:1.5}'
            . '.curve{fill:none;stroke:#0f6cbf;stroke-width:2.5}.dot{fill:#0f6cbf}'
            . 'text{font:12px sans-serif;fill:#333}.label{font-weight:bold}</style>';
        return '<svg xmlns="http://www.w3.org/2000/svg" class="qtype-physlab-graph" role="img" viewBox="0 0 '
            . self::WIDTH . ' ' . self::HEIGHT . '" width="' . self::WIDTH . '" height="' . self::HEIGHT
            . '" style="max-width:100%;height:auto" aria-label="' . s($ylabel . ' – ' . $xlabel) . '">'
            . $style . implode('', $parts) . '</svg>';
    }
}

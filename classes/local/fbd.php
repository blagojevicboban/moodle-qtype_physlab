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
 * A free-body diagram that the student draws: each force has a kind, a direction and a length. The teacher writes the
 * expected forces one per line as "kind; angle; size" (the size is optional) and may add a line "scene; incline;
 * angle" or "scene; flat". Angles are in degrees from the x axis, counterclockwise, as formulas of the parameters.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class fbd {
    /** @var string[] The kinds of force the student can choose from. */
    public const KINDS = ['weight', 'normal', 'friction', 'applied', 'tension', 'buoyancy', 'drag', 'spring', 'electric',
        'magnetic'];

    /** @var string[] The pictures around the body. */
    public const SCENES = ['none', 'flat', 'incline'];

    /** @var int Most forces. */
    public const MAX_FORCES = 8;

    /** @var float How far the direction may be off, in degrees. */
    public const ANGLE_TOLERANCE = 15.0;

    /** @var float How far the relative size may be off (the longest force is 1). */
    public const SIZE_TOLERANCE = 0.2;

    /** @var float Part of the mark lost for each force that should not be there. */
    public const EXTRA_PENALTY = 0.5;

    /**
     * The forces and the scene as the teacher wrote them (formulas not yet evaluated).
     *
     * @param string $text
     * @return array|null forces [kind, angle formula, size formula or null], scene [name, angle formula or null]
     */
    public static function parse_spec(string $text): ?array {
        $forces = [];
        $scene = ['none', null];
        foreach (preg_split('/\R/u', $text) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode(';', $line));
            if ($parts[0] === 'scene') {
                $name = $parts[1] ?? '';
                $noangle = $name === 'incline' && ($parts[2] ?? '') === '';
                if (!in_array($name, self::SCENES, true) || count($parts) > 3 || $noangle) {
                    return null;
                }
                $scene = [$name, $name === 'incline' ? $parts[2] : null];
                continue;
            }
            $badshape = count($parts) < 2 || count($parts) > 3 || $parts[1] === '' || ($parts[2] ?? 'x') === '';
            if (!in_array($parts[0], self::KINDS, true) || $badshape) {
                return null;
            }
            $forces[] = [$parts[0], $parts[1], $parts[2] ?? null];
        }
        return $forces && count($forces) <= self::MAX_FORCES ? ['forces' => $forces, 'scene' => $scene] : null;
    }

    /**
     * The expected forces and the scene for the values of an attempt.
     *
     * @param array $spec from parse_spec
     * @param array $values the parameters
     * @return array|null forces [kind, angle, size or null], scene [name, angle]; null when a formula fails
     */
    public static function evaluate(array $spec, array $values): ?array {
        $forces = [];
        foreach ($spec['forces'] as [$kind, $fangle, $fsize]) {
            $angle = params::evaluate($fangle, $values);
            $size = $fsize === null ? null : params::evaluate($fsize, $values);
            if ($angle === null || ($fsize !== null && ($size === null || $size <= 0))) {
                return null;
            }
            $forces[] = [$kind, fmod(fmod($angle, 360) + 360, 360), $size];
        }
        $sceneangle = null;
        if ($spec['scene'][1] !== null) {
            $sceneangle = params::evaluate($spec['scene'][1], $values);
            if ($sceneangle === null || $sceneangle < 0 || $sceneangle > 85) {
                return null;
            }
        }
        return ['forces' => $forces, 'scene' => [$spec['scene'][0], $sceneangle]];
    }

    /**
     * The forces of a drawing, one "kind; angle; length" per line.
     *
     * @param string $text
     * @return array[] kind, angle, length
     */
    public static function parse_drawing(string $text): array {
        $forces = [];
        foreach (preg_split('/\R/u', trim($text)) as $line) {
            $parts = array_map('trim', explode(';', str_replace(',', '.', $line)));
            $numbers = count($parts) === 3 && is_numeric($parts[1]) && is_numeric($parts[2]);
            if (!$numbers || !in_array($parts[0], self::KINDS, true) || (float)$parts[2] <= 0 || !is_finite((float)$parts[1])) {
                continue;
            }
            $forces[] = [$parts[0], fmod(fmod((float)$parts[1], 360) + 360, 360), (float)$parts[2]];
            if (count($forces) >= self::MAX_FORCES) {
                break;
            }
        }
        return $forces;
    }

    /**
     * The difference of two directions, 0 to 180 degrees.
     *
     * @param float $a
     * @param float $b
     * @return float
     */
    public static function angle_distance(float $a, float $b): float {
        $d = abs(fmod($a - $b, 360));
        return $d > 180 ? 360 - $d : $d;
    }

    /**
     * Compare a drawing with the expected forces. Every expected force takes the drawn force of its kind that is
     * nearest in direction: right direction and size is 1, right direction alone 0.5 when sizes are asked for.
     *
     * @param array[] $expected kind, angle, size or null
     * @param array[] $drawn kind, angle, length
     * @return array right, total, extra, fraction (0 to 1)
     */
    public static function compare(array $expected, array $drawn): array {
        $total = count($expected);
        $longestwanted = 0.0;
        foreach ($expected as $force) {
            $longestwanted = max($longestwanted, (float)$force[2]);
        }
        $longestdrawn = $drawn ? max(array_column($drawn, 2)) : 1.0;
        $used = [];
        $score = 0.0;
        $right = 0;
        foreach ($expected as [$kind, $angle, $size]) {
            $best = null;
            $bestdistance = INF;
            foreach ($drawn as $i => $force) {
                $distance = self::angle_distance($angle, $force[1]);
                if (!isset($used[$i]) && $force[0] === $kind && $distance < $bestdistance) {
                    $best = $i;
                    $bestdistance = $distance;
                }
            }
            if ($best === null || $bestdistance > self::ANGLE_TOLERANCE) {
                continue;
            }
            $used[$best] = true;
            if ($size === null || $longestwanted <= 0) {
                $score += 1;
                $right++;
            } else if (abs($drawn[$best][2] / $longestdrawn - $size / $longestwanted) <= self::SIZE_TOLERANCE) {
                $score += 1;
                $right++;
            } else {
                $score += 0.5;
            }
        }
        $extra = count($drawn) - count($used);
        $fraction = $total ? max(0.0, ($score - self::EXTRA_PENALTY * $extra) / $total) : 0.0;
        return ['right' => $right, 'total' => $total, 'extra' => $extra, 'fraction' => round(min(1.0, $fraction), 7)];
    }
}

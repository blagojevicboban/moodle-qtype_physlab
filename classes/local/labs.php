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
 * The laboratory exercises of filter_physlab as the server checks them: the columns of their tables, which rows are
 * real measurements (they agree with the hidden values of the attempt and the accuracy of the instruments), and the
 * result that follows from the valid rows. The constants are copies of those of the filter modules; the shared test
 * vectors (tests/fixtures/lab-vectors.json) keep the two in step.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class labs {
    /** @var array The exercises: columns of the table, rows needed for full marks, the result and its unit. */
    public const LABS = [
        'lab-reaction-time' => ['columns' => ['d', 't'], 'minrows' => 10, 'result' => 'tmean', 'unit' => 's'],
        'lab-energy-pendulum' => ['columns' => ['h', 'dt', 'v', 'Ep', 'Ek', 'ratio'], 'minrows' => 5,
            'result' => 'ratiomean', 'unit' => ''],
        'lab-salt-freezing' => ['columns' => ['salt', 't', 'T'], 'minrows' => 5, 'result' => 'slope', 'unit' => ''],
        'lab-mixing-water' => ['columns' => ['m1', 'T1', 'm2', 'T2', 'Tmix', 'Tcalc', 'diff'], 'minrows' => 5,
            'result' => 'diffmean', 'unit' => '°C'],
        'lab-ohm' => ['columns' => ['U', 'I'], 'minrows' => 6, 'result' => 'Rfit', 'unit' => 'Ω'],
        'lab-tangent-galvanometer' => ['columns' => ['turns', 'I', 'alpha', 'tan', 'Bc'], 'minrows' => 6,
            'result' => 'Bhfit', 'unit' => 'µT'],
        'lab-g-pendulum' => ['columns' => ['L', 't10', 'Tp', 'Tsq'], 'minrows' => 5, 'result' => 'gfit', 'unit' => 'm/s²'],
        'lab-laser-divergence' => ['columns' => ['Lwall', 'D'], 'minrows' => 6, 'result' => 'thetafit', 'unit' => 'mrad'],
        'measure-ruler' => ['columns' => ['value'], 'minrows' => 8, 'result' => 'mean', 'unit' => 'm'],
        'measure-stopwatch' => ['columns' => ['value'], 'minrows' => 8, 'result' => 'mean', 'unit' => 's'],
    ];

    /** @var int Most rows that are read from a table. */
    public const MAX_ROWS = 200;

    /** @var float Standard gravity in m/s², as G0 in the filter. */
    private const G0 = 9.81;

    /** @var int[] The resistors of exercise I-5 in Ω, as RESISTORS in the filter. */
    private const RESISTORS = [47, 56, 68, 82, 100, 120, 150, 180, 220, 270, 330, 390, 470];

    /** @var float Permeability of vacuum in T·m/A, as MU0 in the filter. */
    private const MU0 = 4 * M_PI * 1e-7;

    /** @var float Relative error of numbers that were rounded or typed with four significant figures. */
    private const ROUNDING = 2e-3;

    /** @var float How many standard deviations a reading may be off. */
    private const SIGMAS = 4;

    /**
     * Is this one of the laboratory exercises?
     *
     * @param string $lab
     * @return bool
     */
    public static function is_lab(string $lab): bool {
        return isset(self::LABS[$lab]);
    }

    /**
     * The columns of the table of an exercise.
     *
     * @param string $lab
     * @return string[]
     */
    public static function columns(string $lab): array {
        return self::LABS[$lab]['columns'] ?? [];
    }

    /**
     * Rows of a table written as text: one row per line, the numbers separated by tabs, semicolons or spaces, with a
     * decimal point or comma. Lines that are not all numbers (a header) are skipped; extra numbers are ignored.
     *
     * @param string $text the table as the workspace copies it, or pasted
     * @param string $lab
     * @return array[] rows, column => number
     */
    public static function parse_table(string $text, string $lab): array {
        $columns = self::columns($lab);
        $rows = [];
        foreach (preg_split('/\R/u', $text) as $line) {
            $cells = preg_split('/[\t; ]+/u', trim(str_replace(['−', ','], ['-', '.'], $line)), -1, PREG_SPLIT_NO_EMPTY);
            if (!$columns || count($cells) < count($columns)) {
                continue;
            }
            $row = [];
            foreach ($columns as $i => $column) {
                if (!is_numeric($cells[$i]) || !is_finite((float)$cells[$i])) {
                    continue 2;
                }
                $row[$column] = (float)$cells[$i];
            }
            $rows[] = $row;
            if (count($rows) >= self::MAX_ROWS) {
                break;
            }
        }
        return $rows;
    }

    /**
     * The hidden values of an exercise in an attempt, as the workspace draws them from the seed.
     *
     * @param string $lab
     * @param int $seed
     * @return array name => value
     */
    public static function hidden(string $lab, int $seed): array {
        if ($lab === 'lab-ohm') {
            $rng = new noise($seed);
            return ['R' => self::RESISTORS[(int)floor($rng->next() * count(self::RESISTORS))]];
        }
        if ($lab === 'lab-tangent-galvanometer') {
            // The horizontal field of the Earth in µT, between 19 and 24.
            return ['Bh' => 19 + 5 * (new noise($seed))->next()];
        }
        if ($lab === 'lab-laser-divergence') {
            // The divergence of the beam in mrad, between 0.8 and 1.4.
            return ['theta' => 0.8 + 0.6 * (new noise($seed))->next()];
        }
        if ($lab === 'measure-ruler') {
            // The length of the pencil in m, as INSTRUMENTS.ruler in the filter.
            return ['truth' => round((0.12 + 0.08 * (new noise($seed))->next()) * 10000) / 10000];
        }
        if ($lab === 'measure-stopwatch') {
            return ['truth' => sqrt(2 * 1.2 / self::G0)];
        }
        return [];
    }

    /**
     * Is a row a real measurement of the exercise in this attempt?
     *
     * @param string $lab
     * @param array $row column => number
     * @param int $seed seed of the attempt
     * @return bool
     */
    public static function valid_row(string $lab, array $row, int $seed): bool {
        switch ($lab) {
            case 'lab-reaction-time':
                return self::valid_reaction($row);
            case 'lab-energy-pendulum':
                return self::valid_pendulum($row);
            case 'lab-salt-freezing':
                return self::valid_salt($row);
            case 'lab-mixing-water':
                return self::valid_mixing($row);
            case 'lab-ohm':
                return self::valid_ohm($row, self::hidden($lab, $seed)['R']);
            case 'lab-tangent-galvanometer':
                return self::valid_tangent($row, self::hidden($lab, $seed)['Bh']);
            case 'lab-g-pendulum':
                return self::valid_swing($row);
            case 'lab-laser-divergence':
                return self::valid_laser($row, self::hidden($lab, $seed)['theta']);
            case 'measure-ruler':
                // The ruler is read to a millimetre, the spread of a reading is 0.4 mm.
                return abs($row['value'] - self::hidden($lab, $seed)['truth']) <= self::SIGMAS * 0.0004 + 0.0006;
            case 'measure-stopwatch':
                // The hand stopwatch reads to 0.01 s, the spread is 0.04 s.
                return abs($row['value'] - self::hidden($lab, $seed)['truth']) <= self::SIGMAS * 0.04 + 0.006;
        }
        return false;
    }

    /**
     * The valid rows of a table.
     *
     * @param string $lab
     * @param array[] $rows
     * @param int $seed
     * @return array[]
     */
    public static function valid_rows(string $lab, array $rows, int $seed): array {
        return array_values(array_filter($rows, fn($row) => self::valid_row($lab, $row, $seed)));
    }

    /**
     * The result of an exercise from its rows, in the unit of the exercise: R in Ω, the mean ratio Ek/Ep, the slope
     * of the freezing point in °C·kg/g, the mean difference Tmix - Tcalc in °C, the mean reaction time in s.
     *
     * @param string $lab
     * @param array[] $rows
     * @return float|null null when there are too few rows
     */
    public static function result(string $lab, array $rows): ?float {
        if (!$rows) {
            return null;
        }
        $column = fn($id) => array_column($rows, $id);
        switch ($lab) {
            case 'lab-ohm':
                $fit = fit::origin($column('I'), $column('U'));
                return $fit === null ? null : $fit['slope'] * 1000;
            case 'lab-salt-freezing':
                $fit = fit::linear($column('salt'), $column('T'));
                return $fit === null ? null : $fit['slope'];
            case 'lab-energy-pendulum':
                return fit::mean($column('ratio'));
            case 'lab-mixing-water':
                return fit::mean($column('diff'));
            case 'lab-reaction-time':
                return fit::mean($column('t'));
            case 'measure-ruler':
            case 'measure-stopwatch':
                return fit::mean($column('value'));
            case 'lab-tangent-galvanometer':
                $fit = fit::origin($column('Bc'), $column('tan'));
                return $fit === null || $fit['slope'] <= 0 ? null : 1 / $fit['slope'];
            case 'lab-g-pendulum':
                $fit = fit::origin($column('L'), $column('Tsq'));
                return $fit === null || $fit['slope'] <= 0 ? null : 4 * M_PI ** 2 / $fit['slope'];
            case 'lab-laser-divergence':
                $fit = fit::linear($column('Lwall'), $column('D'));
                return $fit === null || $fit['slope'] <= 0 ? null : $fit['slope'];
        }
        return null;
    }

    /**
     * Are two numbers equal up to rounding?
     *
     * @param float $a
     * @param float $b
     * @param float $absolute an absolute allowance as well
     * @return bool
     */
    private static function close(float $a, float $b, float $absolute = 0): bool {
        return abs($a - $b) <= self::ROUNDING * max(abs($a), abs($b)) + $absolute;
    }

    /**
     * Exercise I-1: the ruler falls d (at most its length) and t = sqrt(2 d / g).
     *
     * @param array $r
     * @return bool
     */
    private static function valid_reaction(array $r): bool {
        return $r['d'] > 0 && $r['d'] <= 0.5 && self::close($r['t'], sqrt(2 * $r['d'] / self::G0), 1e-4);
    }

    /**
     * Exercise I-2: h on the ruler, dt in the light gate of 2 cm, v, Ep = m g h and Ek = m v² / 2 with the same mass
     * (0.1 to 1 kg), and Ek / Ep near 0.99 within the accuracy of the ruler (2 mm) and the timer (1 %).
     *
     * @param array $r
     * @return bool
     */
    private static function valid_pendulum(array $r): bool {
        $hmax = 1.5 * (1 - cos(deg2rad(70))) + 0.01;
        if ($r['h'] <= 0 || $r['h'] > $hmax || $r['dt'] <= 0 || $r['Ep'] <= 0 || $r['Ek'] <= 0) {
            return false;
        }
        $mass = $r['Ep'] / (self::G0 * $r['h']);
        $sigma = sqrt(0.02 ** 2 + (0.0025 / $r['h']) ** 2);
        return self::close($r['v'], 0.02 / $r['dt']) && $mass >= 0.095 && $mass <= 1.05
            && self::close(2 * $r['Ek'] / ($r['v'] ** 2), $mass) && self::close($r['ratio'], $r['Ek'] / $r['Ep'])
            && abs($r['ratio'] - 0.99) <= self::SIGMAS * $sigma + 0.01;
    }

    /**
     * Freezing point of salt water in °C, as freezingPoint in the filter.
     *
     * @param float $salt grams of NaCl per kilogram of water
     * @return float
     */
    public static function freezing_point(float $salt): float {
        return -1.86 * 2 * $salt / 58.44;
    }

    /**
     * Exercise I-3: a temperature on the plateau, between the freezing point of the water at the start and when 80 %
     * of it is ice (the salt stays in the liquid).
     *
     * @param array $r
     * @return bool
     */
    private static function valid_salt(array $r): bool {
        return $r['salt'] >= 0 && $r['salt'] <= 100 && $r['t'] >= 0 && $r['t'] <= 40
            && $r['T'] >= self::freezing_point($r['salt'] / 0.2) - 0.3 && $r['T'] <= self::freezing_point($r['salt']) + 0.3;
    }

    /**
     * Exercise I-4: masses and temperatures within the ranges of the exercise, Tcalc from the balance, diff = Tmix -
     * Tcalc, and Tmix one that the calorimeter reaches in its 90 s (from the cold water towards the room).
     *
     * @param array $r
     * @return bool
     */
    private static function valid_mixing(array $r): bool {
        foreach (['m1', 'm2'] as $m) {
            if ($r[$m] < 0.045 || $r[$m] > 0.405) {
                return false;
            }
        }
        if ($r['T1'] < 39.5 || $r['T1'] > 90.5 || $r['T2'] < 4.5 || $r['T2'] > 30.5) {
            return false;
        }
        $tcalc = ($r['m1'] * $r['T1'] + $r['m2'] * $r['T2']) / ($r['m1'] + $r['m2']);
        if (!self::close($r['Tcalc'], $tcalc, 0.01) || !self::close($r['diff'], $r['Tmix'] - $r['Tcalc'], 0.01)) {
            return false;
        }
        // The calorimeter of the filter (CALORIMETER, mixtureAt): heat capacity 60 J/K, room 22 °C, mixing in 5 s,
        // losses in 900 s.
        $c = 4186;
        $teq = ($r['m1'] * $c * $r['T1'] + ($r['m2'] * $c + 60) * $r['T2']) / (($r['m1'] + $r['m2']) * $c + 60);
        $low = INF;
        $high = -INF;
        for ($t = 0; $t <= 90; $t += 0.5) {
            $temperature = 22 + ($teq - 22) * exp(-$t / 900) + ($r['T2'] - $teq) * exp(-$t / 5);
            $low = min($low, $temperature);
            $high = max($high, $temperature);
        }
        return $r['Tmix'] >= $low - 0.6 && $r['Tmix'] <= $high + 0.6;
    }

    /**
     * Exercise I-5: U from 0 to 12 V and I = U / R in mA, within the accuracy of the voltmeter (0.5 %) and the
     * ammeter (1 %, 0.01 mA).
     *
     * @param array $r
     * @param int $resistance the hidden resistor in Ω
     * @return bool
     */
    private static function valid_ohm(array $r, int $resistance): bool {
        if ($r['U'] < 0 || $r['U'] > 12.5 || $r['I'] < 0) {
            return false;
        }
        $current = 1000 * $r['U'] / $resistance;
        return abs($r['I'] - $current) <= self::SIGMAS * hypot(0.01, 0.005) * $current + 0.015;
    }

    /**
     * Exercise II-1: N whole turns, the current on the ammeter (1 %, 0.01 A), the deflection of the compass in whole
     * degrees (0.7° noise) from the field of the coil and the hidden horizontal field of the Earth, tan α and the
     * field of the coil Bc = µ0 N I / (2 r) with r = 10 cm in µT.
     *
     * @param array $r
     * @param float $earth the hidden horizontal field in µT
     * @return bool
     */
    private static function valid_tangent(array $r, float $earth): bool {
        $whole = $r['turns'] >= 1 && $r['turns'] <= 20 && $r['turns'] == floor($r['turns'])
            && $r['alpha'] == round($r['alpha']);
        if (!$whole || $r['I'] < 0 || $r['I'] > 1.05) {
            return false;
        }
        $bc = fn(float $current) => self::MU0 * $r['turns'] * $current / 0.2 * 1e6;
        if (!self::close($r['tan'], tan(deg2rad($r['alpha'])), 1e-6) || !self::close($r['Bc'], $bc($r['I']), 1e-6)) {
            return false;
        }
        // The true current lies within the accuracy of the ammeter of the reading.
        $slack = self::SIGMAS * 0.01 * $r['I'] + 0.015;
        $low = rad2deg(atan2($bc(max(0, $r['I'] - $slack)), $earth));
        $high = rad2deg(atan2($bc($r['I'] + $slack), $earth));
        return $r['alpha'] >= $low - self::SIGMAS * 0.7 - 0.5 && $r['alpha'] <= $high + self::SIGMAS * 0.7 + 0.5;
    }

    /**
     * Exercise II-2: the length on the ruler (2 mm), the time of ten swings on the stopwatch (0.08 s), the period
     * and its square.
     *
     * @param array $r
     * @return bool
     */
    private static function valid_swing(array $r): bool {
        if ($r['L'] < 0.19 || $r['L'] > 2.01 || $r['t10'] <= 0) {
            return false;
        }
        if (!self::close($r['Tp'], $r['t10'] / 10, 1e-9) || !self::close($r['Tsq'], $r['Tp'] ** 2, 1e-9)) {
            return false;
        }
        $slack = self::SIGMAS * 0.002 + 0.001;
        $low = 20 * M_PI * sqrt(max(0, $r['L'] - $slack) / self::G0);
        $high = 20 * M_PI * sqrt(($r['L'] + $slack) / self::G0);
        return $r['t10'] >= $low - self::SIGMAS * 0.08 - 0.01 && $r['t10'] <= $high + self::SIGMAS * 0.08 + 0.01;
    }

    /**
     * Exercise II-3: the distance on the ruler (1 cm) and the diameter of the spot D = 1 + θ L in mm on the caliper
     * (0.3 mm noise, 0.5 mm steps) with the hidden divergence θ of the laser.
     *
     * @param array $r
     * @param float $theta the hidden divergence in mrad
     * @return bool
     */
    private static function valid_laser(array $r, float $theta): bool {
        if ($r['Lwall'] < 0.9 || $r['Lwall'] > 10.1 || $r['D'] <= 0) {
            return false;
        }
        $expected = 1 + $theta * $r['Lwall'];
        return abs($r['D'] - $expected) <= self::SIGMAS * 0.3 + 0.25 + $theta * (self::SIGMAS * 0.01 + 0.005);
    }
}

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

/**
 * Live sample preview external API for the PhysLab question edit form.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_physlab\external;

use context;
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use qtype_physlab\local\fbd;
use qtype_physlab\local\graph;
use qtype_physlab\local\params;
use qtype_physlab\local\units;
use required_capability_exception;

/**
 * Computes one sample variant (seed, parameter values, expected answer, graph SVG or FBD summary).
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class preview_sample extends external_api {
    /**
     * Input parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'contextid' => new external_value(PARAM_INT, 'Question editing context ID'),
            'mode' => new external_value(PARAM_ALPHANUMEXT, 'Question mode', VALUE_DEFAULT, 'numeric'),
            'params' => new external_value(PARAM_RAW, 'Parameter definitions', VALUE_DEFAULT, ''),
            'answer' => new external_value(PARAM_RAW, 'Expected answer or formula', VALUE_DEFAULT, ''),
            'unit' => new external_value(PARAM_RAW, 'Expected unit', VALUE_DEFAULT, ''),
            'graphpoints' => new external_value(PARAM_RAW, 'Graph points specification', VALUE_DEFAULT, ''),
            'graphxlabel' => new external_value(PARAM_TEXT, 'Graph X axis label', VALUE_DEFAULT, ''),
            'graphylabel' => new external_value(PARAM_TEXT, 'Graph Y axis label', VALUE_DEFAULT, ''),
            'forces' => new external_value(PARAM_RAW, 'FBD forces specification', VALUE_DEFAULT, ''),
            'seed' => new external_value(PARAM_INT, 'Optional seed (0 for random)', VALUE_DEFAULT, 0),
        ]);
    }

    /**
     * Compute a sample preview.
     *
     * @param int $contextid
     * @param string $mode
     * @param string $paramstext
     * @param string $answer
     * @param string $unit
     * @param string $graphpoints
     * @param string $graphxlabel
     * @param string $graphylabel
     * @param string $forces
     * @param int $seed
     * @return array
     */
    public static function execute(
        int $contextid,
        string $mode = 'numeric',
        string $paramstext = '',
        string $answer = '',
        string $unit = '',
        string $graphpoints = '',
        string $graphxlabel = '',
        string $graphylabel = '',
        string $forces = '',
        int $seed = 0
    ): array {
        $p = self::validate_parameters(self::execute_parameters(), [
            'contextid' => $contextid,
            'mode' => $mode,
            'params' => $paramstext,
            'answer' => $answer,
            'unit' => $unit,
            'graphpoints' => $graphpoints,
            'graphxlabel' => $graphxlabel,
            'graphylabel' => $graphylabel,
            'forces' => $forces,
            'seed' => $seed,
        ]);

        $context = context::instance_by_id($p['contextid']);
        self::validate_context($context);
        if (!has_any_capability(['moodle/question:add', 'moodle/question:editmine', 'moodle/question:editall'], $context)) {
            throw new required_capability_exception($context, 'moodle/question:add', 'nopermissions', '');
        }

        $usedseed = $p['seed'] > 0 ? $p['seed'] : random_int(1, 999999);
        $parsed = params::parse($p['params']);
        if ($parsed['errors']) {
            [$line, $key] = $parsed['errors'][0];
            return self::error_result($usedseed, get_string($key, 'qtype_physlab', $line));
        }
        $values = params::values($parsed['defs'], $usedseed);
        if ($values === null) {
            return self::error_result($usedseed, get_string('params_value', 'qtype_physlab'));
        }

        $paramlist = [];
        foreach ($values as $name => $val) {
            $paramlist[] = $name . ' = ' . params::format($val);
        }

        $answertext = '';
        if ($p['mode'] === 'numeric' && trim($p['answer']) !== '') {
            $val = params::is_number($p['answer'])
                ? (float)str_replace(',', '.', trim($p['answer']))
                : params::evaluate($p['answer'], $values);
            if ($val === null) {
                return self::error_result($usedseed, get_string('error_answer', 'qtype_physlab'));
            }
            $u = units::parse_unit($p['unit']);
            if ($u === null) {
                return self::error_result($usedseed, get_string('error_unit', 'qtype_physlab'));
            }
            $answertext = trim(params::format($val) . ' ' . trim($p['unit']));
        }

        $svg = '';
        if (trim($p['graphpoints']) !== '') {
            $formulas = graph::parse($p['graphpoints']);
            $pts = $formulas !== null ? graph::points($formulas, $values) : null;
            if ($pts === null) {
                return self::error_result($usedseed, get_string('error_graphpoints', 'qtype_physlab', graph::MAX_POINTS));
            }
            $xl = params::substitute($p['graphxlabel'], $values);
            $yl = params::substitute($p['graphylabel'], $values);
            $svg = graph::svg($pts, $xl, $yl);
        }

        $forcestext = '';
        if ($p['mode'] === 'fbd' && trim($p['forces']) !== '') {
            $spec = fbd::parse_spec($p['forces']);
            $eval = $spec !== null ? fbd::evaluate($spec, $values) : null;
            if ($eval === null) {
                return self::error_result($usedseed, get_string('error_forces', 'qtype_physlab'));
            }
            $parts = [];
            foreach ($eval['forces'] as [$kind, $angle]) {
                $parts[] = get_string('force_' . $kind, 'qtype_physlab') . ' (' . round($angle, 1) . '°)';
            }
            $forcestext = implode(', ', $parts);
        }

        return [
            'ok' => true,
            'seed' => $usedseed,
            'params' => implode(', ', $paramlist),
            'answer' => $answertext,
            'forces' => $forcestext,
            'svg' => $svg,
            'error' => '',
        ];
    }

    /**
     * Helper to return an error payload.
     *
     * @param int $seed
     * @param string $message
     * @return array
     */
    private static function error_result(int $seed, string $message): array {
        return [
            'ok' => false,
            'seed' => $seed,
            'params' => '',
            'answer' => '',
            'forces' => '',
            'svg' => '',
            'error' => $message,
        ];
    }

    /**
     * Return value description.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'ok' => new external_value(PARAM_BOOL, 'Whether the sample evaluated cleanly'),
            'seed' => new external_value(PARAM_INT, 'Seed used for the sample'),
            'params' => new external_value(PARAM_TEXT, 'Formatted parameter values'),
            'answer' => new external_value(PARAM_TEXT, 'Computed answer with unit'),
            'forces' => new external_value(PARAM_TEXT, 'Evaluated forces summary'),
            'svg' => new external_value(PARAM_RAW, 'Rendered SVG graph if any'),
            'error' => new external_value(PARAM_TEXT, 'Error message if evaluation failed'),
        ]);
    }
}

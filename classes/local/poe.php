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
 * The explanations of a predict-observe-explain question.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class poe {
    /**
     * Explanations written one per line; the correct ones start with *.
     *
     * @param string $text
     * @return array[] text, correct
     */
    public static function parse_choices(string $text): array {
        $choices = [];
        foreach (preg_split('/\R/u', $text) as $line) {
            $line = trim($line);
            $correct = str_starts_with($line, '*');
            $line = $correct ? trim(substr($line, 1)) : $line;
            if ($line !== '') {
                $choices[] = ['text' => $line, 'correct' => $correct];
            }
        }
        return $choices;
    }

    /**
     * Are the explanations usable: at least two, and at least one correct?
     *
     * @param array[] $choices
     * @return bool
     */
    public static function valid(array $choices): bool {
        return count($choices) >= 2 && in_array(true, array_column($choices, 'correct'), true);
    }
}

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
 * Upgrade steps of qtype_physlab.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade the PhysLab question type.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_qtype_physlab_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    if ($oldversion < 2026120701) {
        // Formulas as the answer, per-student parameters, a fraction for the right number without its unit, a graph.
        $table = new xmldb_table('qtype_physlab_options');
        $field = new xmldb_field('answer', XMLDB_TYPE_CHAR, '255', null, null, null, null, 'questionid');
        $dbman->change_field_precision($table, $field);
        $fields = [
            new xmldb_field('unitfraction', XMLDB_TYPE_NUMBER, '12, 7', null, XMLDB_NOTNULL, null, '0', 'tolerance'),
            new xmldb_field('params', XMLDB_TYPE_TEXT, null, null, null, null, null, 'unitfraction'),
            new xmldb_field('graphpoints', XMLDB_TYPE_TEXT, null, null, null, null, null, 'params'),
            new xmldb_field('graphxlabel', XMLDB_TYPE_CHAR, '64', null, null, null, null, 'graphpoints'),
            new xmldb_field('graphylabel', XMLDB_TYPE_CHAR, '64', null, null, null, null, 'graphxlabel'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        upgrade_plugin_savepoint(true, 2026120701, 'qtype', 'physlab');
    }

    return true;
}

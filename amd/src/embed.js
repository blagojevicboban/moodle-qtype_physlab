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
 * Fills the response fields of a PhysLab question from the events of its embedded exercise (filter_physlab):
 * physlab:table writes the table of measurements, physlab:prediction and physlab:observed the poe step.
 *
 * @module     qtype_physlab/embed
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * The table as text: a header of the column ids, then one row per line, separated by tabs.
 *
 * @param {Object[]} rows
 * @param {string[]} columns
 * @returns {string}
 */
export const tableText = (rows, columns) => (rows.length ? [columns.join('\t')]
    .concat(rows.map((row) => columns.map((c) => String(row[c])).join('\t'))).join('\n') : '');

/**
 * Listen to the events of an embedded exercise.
 *
 * @param {string} embedId id of the embed
 * @param {Object} fields table, prediction, observed: ids of the response fields; columns of the table
 */
export const init = (embedId, fields) => {
    const embed = document.getElementById(embedId);
    if (!embed) {
        return;
    }
    const set = (name, value) => {
        const field = fields[name] ? document.getElementById(fields[name]) : null;
        if (field && field.value !== value) {
            field.value = value;
            // The quiz saves changed fields on its own (autosave) and asks before leaving a changed page.
            field.dispatchEvent(new Event('change', {bubbles: true}));
        }
    };
    embed.addEventListener('physlab:table', (e) => set('table', tableText(e.detail.rows, fields.columns || [])));
    embed.addEventListener('physlab:prediction', (e) => set('prediction', String(e.detail.prediction)));
    embed.addEventListener('physlab:observed', () => set('observed', '1'));
};

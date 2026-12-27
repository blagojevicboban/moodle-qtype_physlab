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
 * Live sample preview button inside the PhysLab question edit form.
 *
 * @module     qtype_physlab/preview-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Ajax from 'core/ajax';
import {getStrings} from 'core/str';

const val = (id) => {
    const el = document.getElementById(id);
    return el ? el.value : '';
};

const addLine = (parent, label, text) => {
    if (!text) {
        return;
    }
    const p = document.createElement('p');
    p.className = 'mb-1';
    const b = document.createElement('strong');
    b.textContent = `${label}: `;
    p.append(b, document.createTextNode(text));
    parent.appendChild(p);
};

/**
 * Bind the sample preview button in the question editing form.
 *
 * @param {number} contextId
 */
export const init = (contextId) => {
    const btn = document.getElementById('qtype-physlab-preview-btn');
    const out = document.getElementById('qtype-physlab-preview-out');
    if (!btn || !out) {
        return;
    }
    btn.addEventListener('click', async() => {
        btn.disabled = true;
        try {
            const [sParams, sAnswer, sForces, sError] = await getStrings([
                {key: 'preview_params', component: 'qtype_physlab'},
                {key: 'preview_answer', component: 'qtype_physlab'},
                {key: 'preview_forces', component: 'qtype_physlab'},
                {key: 'preview_error', component: 'qtype_physlab'},
            ]);
            const res = await Ajax.call([{
                methodname: 'qtype_physlab_preview_sample',
                args: {
                    contextid: contextId,
                    mode: val('id_mode'),
                    params: val('id_params'),
                    answer: val('id_answer'),
                    unit: val('id_unit'),
                    graphpoints: val('id_graphpoints'),
                    graphxlabel: val('id_graphxlabel'),
                    graphylabel: val('id_graphylabel'),
                    forces: val('id_forces'),
                    seed: 0,
                },
            }])[0];
            out.textContent = '';
            if (!res.ok) {
                const err = document.createElement('div');
                err.className = 'alert alert-danger py-1 px-2 mb-0';
                err.textContent = res.error || sError;
                out.appendChild(err);
                return;
            }
            const card = document.createElement('div');
            card.className = 'border rounded p-2 bg-light';
            addLine(card, `${sParams} (seed ${res.seed})`, res.params);
            addLine(card, sAnswer, res.answer);
            addLine(card, sForces, res.forces);
            if (res.svg) {
                const wrap = document.createElement('div');
                wrap.className = 'mt-2';
                const doc = new DOMParser().parseFromString(res.svg, 'image/svg+xml');
                if (doc.documentElement && doc.documentElement.nodeName.toLowerCase() === 'svg') {
                    wrap.appendChild(document.importNode(doc.documentElement, true));
                    card.appendChild(wrap);
                }
            }
            out.appendChild(card);
        } catch (e) {
            out.textContent = e.message || String(e);
        } finally {
            btn.disabled = false;
        }
    });
};

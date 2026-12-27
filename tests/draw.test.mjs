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
 * Unit tests for qtype_physlab drawing parsing and serialization helpers.
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {parseGraphPoints, formatGraphPoints, parseForceList} from '../amd/src/draw-lazy.js';

test('parseGraphPoints accepts decimal commas, ignores bad lines and caps at 60', () => {
    const pts = parseGraphPoints('0; 0\n1,5; 3,25\nbad line\n2; NaN\n4; 8');
    assert.deepEqual(pts, [{x: 0, y: 0}, {x: 1.5, y: 3.25}, {x: 4, y: 8}]);
    assert.equal(formatGraphPoints(pts), '0; 0\n1.5; 3.25\n4; 8');
    const many = Array.from({length: 80}, (_, i) => `${i}; ${i}`).join('\n');
    assert.equal(parseGraphPoints(many).length, 60);
});

test('parseForceList normalises angles, clamps length, filters unknown kinds and caps at 8', () => {
    const allowed = ['weight', 'normal', 'friction'];
    const forces = parseForceList('weight; -90; 2,5\nnormal; 450; 10\nunknown; 0; 1\nfriction; 180; 0', allowed, 3);
    assert.deepEqual(forces, [
        {kind: 'weight', angle: 270, length: 2.5},
        {kind: 'normal', angle: 90, length: 3},
    ]);
    const many = Array.from({length: 12}, () => 'weight; 270; 1').join('\n');
    assert.equal(parseForceList(many, allowed, 3).length, 8);
});

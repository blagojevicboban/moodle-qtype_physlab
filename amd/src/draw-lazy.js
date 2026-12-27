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
 * The drawing area of the PhysLab questions in which the student draws: a graph from points, or the forces on a body.
 * The drawing is kept as text in a hidden field: "x; y" per line (graph) or "kind; angle; length" per line (forces).
 *
 * @module     qtype_physlab/draw-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const NS = 'http://www.w3.org/2000/svg';
const COLORS = ['#1c7ed6', '#e03131', '#2f9e44', '#f08c00', '#7048e8', '#0c8599', '#c2255c', '#5c940d', '#495057', '#d9480f'];

/**
 * Make an element.
 *
 * @param {string} tag
 * @param {Object} attrs
 * @param {Element} [parent]
 * @param {boolean} [svg] an SVG element
 * @returns {Element}
 */
const make = (tag, attrs = {}, parent = null, svg = false) => {
    const node = svg ? document.createElementNS(NS, tag) : document.createElement(tag);
    const names = {cls: 'class', htmlFor: 'for'};
    Object.keys(attrs).forEach((name) => node.setAttribute(names[name] || name, attrs[name]));
    if (parent) {
        parent.appendChild(node);
    }
    return node;
};

/**
 * Round for the stored text.
 *
 * @param {number} value
 * @param {number} digits
 * @returns {number}
 */
const round = (value, digits) => Math.round(value * 10 ** digits) / 10 ** digits;

/**
 * Parse "x; y" lines into graph points (decimal comma allowed, capped at 60 points).
 *
 * @param {string} value
 * @returns {{x: number, y: number}[]}
 */
export const parseGraphPoints = (value) => {
    const out = [];
    String(value || '').split(/\r?\n/).forEach((row) => {
        const parts = row.replace(/,/g, '.').split(';');
        const x = parseFloat(parts[0]);
        const y = parseFloat(parts[1]);
        if (parts.length === 2 && isFinite(x) && isFinite(y)) {
            out.push({x, y});
        }
    });
    return out.slice(0, 60);
};

/**
 * Format graph points back to "x; y" lines.
 *
 * @param {{x: number, y: number}[]} points
 * @returns {string}
 */
export const formatGraphPoints = (points) => points.map((p) => `${round(p.x, 4)}; ${round(p.y, 4)}`).join('\n');

/**
 * Parse "kind; angle; length" lines into force vectors (capped at 8).
 *
 * @param {string} value
 * @param {string[]} allowedKinds
 * @param {number} [maxLength]
 * @returns {{kind: string, angle: number, length: number}[]}
 */
export const parseForceList = (value, allowedKinds, maxLength = 3) => {
    const out = [];
    String(value || '').split(/\r?\n/).forEach((row) => {
        const parts = row.replace(/,/g, '.').split(';').map((s) => s.trim());
        const ang = parseFloat(parts[1]);
        const len = parseFloat(parts[2]);
        if (parts.length === 3 && allowedKinds.includes(parts[0]) && isFinite(ang) && len > 0) {
            out.push({kind: parts[0], angle: ((ang % 360) + 360) % 360, length: Math.min(len, maxLength)});
        }
    });
    return out.slice(0, 8);
};

/**
 * Write the drawing into the field of the response; the quiz saves changed fields on its own.
 *
 * @param {HTMLInputElement} field
 * @param {string} text
 */
const save = (field, text) => {
    if (field.value !== text) {
        field.value = text;
        field.dispatchEvent(new Event('change', {bubbles: true}));
    }
};

/**
 * The buttons Undo and Clear, and the text of the drawing for those who do not use a pointer.
 *
 * @param {Element} area
 * @param {Object} config
 * @param {HTMLInputElement} field
 * @param {Object} api set(list), undo(), clear(), text()
 * @returns {HTMLTextAreaElement} the text box
 */
const addControls = (area, config, field, api) => {
    const bar = make('div', {cls: 'd-flex flex-wrap align-items-center gap-2 my-2'}, area);
    if (!config.readonly) {
        const undo = make('button', {type: 'button', cls: 'btn btn-secondary btn-sm'}, bar);
        undo.textContent = config.strings.undo;
        undo.addEventListener('click', () => api.undo());
        const clear = make('button', {type: 'button', cls: 'btn btn-secondary btn-sm'}, bar);
        clear.textContent = config.strings.clear;
        clear.addEventListener('click', () => api.clear());
    }
    const hint = make('span', {cls: 'text-muted small'}, bar);
    hint.textContent = config.strings.hint;
    const details = make('details', {cls: 'small'}, area);
    make('summary', {}, details).textContent = config.strings.text;
    const box = make('textarea', {rows: 4, cols: 36, cls: 'form-control font-monospace', spellcheck: 'false',
        'aria-label': config.strings.aria}, details);
    if (config.readonly) {
        box.setAttribute('readonly', 'readonly');
    } else {
        box.addEventListener('change', () => {
            api.fromText(box.value);
        });
    }
    return box;
};

/**
 * The drawing of a graph.
 *
 * @param {Element} area
 * @param {Object} config
 * @param {HTMLInputElement} field
 */
const initGraph = (area, config, field) => {
    const a = config.axes;
    const W = 520;
    const H = 340;
    const L = 58;
    const R = 16;
    const T = 16;
    const B = 46;
    const px = (x) => L + (x - a.xmin) / (a.xmax - a.xmin) * (W - L - R);
    const py = (y) => H - B - (y - a.ymin) / (a.ymax - a.ymin) * (H - T - B);
    const ux = (x) => a.xmin + (x - L) / (W - L - R) * (a.xmax - a.xmin);
    const uy = (y) => a.ymin + (H - B - y) / (H - T - B) * (a.ymax - a.ymin);
    const sx = (a.xmax - a.xmin) / 40;
    const sy = (a.ymax - a.ymin) / 40;
    let points = [];

    const svg = make('svg', {viewBox: `0 0 ${W} ${H}`, cls: 'qtype-physlab-drawsvg', role: 'img',
        'aria-label': config.strings.aria, style: 'width:100%;max-width:560px;touch-action:none;background:#fff;'
        + 'border:1px solid #ced4da;border-radius:4px'}, area, true);
    const grid = make('g', {}, svg, true);
    const line = make('polyline', {fill: 'none', stroke: COLORS[0], 'stroke-width': 2.5}, svg, true);
    const dots = make('g', {}, svg, true);

    const label = (text, x, y, anchor, extra = {}) => {
        const node = make('text', Object.assign({x, y, 'text-anchor': anchor, 'font-size': 12, fill: '#495057'}, extra), grid,
            true);
        node.textContent = text;
    };
    for (let v = a.xmin; v <= a.xmax + a.xstep / 1e3; v += a.xstep) {
        make('line', {x1: px(v), x2: px(v), y1: T, y2: H - B, stroke: '#e9ecef'}, grid, true);
        label(String(round(v, 6)), px(v), H - B + 16, 'middle');
    }
    for (let v = a.ymin; v <= a.ymax + a.ystep / 1e3; v += a.ystep) {
        make('line', {x1: L, x2: W - R, y1: py(v), y2: py(v), stroke: '#e9ecef'}, grid, true);
        label(String(round(v, 6)), L - 6, py(v) + 4, 'end');
    }
    make('rect', {x: L, y: T, width: W - L - R, height: H - T - B, fill: 'none', stroke: '#868e96'}, grid, true);
    label(config.xlabel, (L + W - R) / 2, H - 8, 'middle', {'font-size': 13});
    label(config.ylabel, 14, (T + H - B) / 2, 'middle', {'font-size': 13, transform: `rotate(-90 14 ${(T + H - B) / 2})`});

    let box = null;
    const text = () => formatGraphPoints(points);
    const commit = () => {
        points.sort((p, q) => p.x - q.x);
        save(field, text());
        if (box) {
            box.value = text();
        }
    };
    const draw = () => {
        line.setAttribute('points', points.map((p) => `${px(p.x)},${py(p.y)}`).join(' '));
        dots.textContent = '';
        points.forEach((p, i) => {
            const dot = make('circle', {cx: px(p.x), cy: py(p.y), r: 6, fill: '#fff', stroke: COLORS[0], 'stroke-width': 2.5,
                style: config.readonly ? '' : 'cursor:grab'}, dots, true);
            if (config.readonly) {
                return;
            }
            dot.addEventListener('pointerdown', (e) => {
                e.preventDefault();
                e.stopPropagation();
                dot.setPointerCapture(e.pointerId);
                const move = (ev) => {
                    const at = place(ev);
                    if (at) {
                        points[i] = at;
                        dot.setAttribute('cx', px(at.x));
                        dot.setAttribute('cy', py(at.y));
                        line.setAttribute('points', points.map((q) => `${px(q.x)},${py(q.y)}`).join(' '));
                    }
                };
                const up = () => {
                    dot.removeEventListener('pointermove', move);
                    dot.removeEventListener('pointerup', up);
                    commit();
                    draw();
                };
                dot.addEventListener('pointermove', move);
                dot.addEventListener('pointerup', up);
            });
            dot.addEventListener('dblclick', (e) => {
                e.stopPropagation();
                points.splice(i, 1);
                commit();
                draw();
            });
        });
    };
    const place = (e) => {
        const rect = svg.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width * W;
        const y = (e.clientY - rect.top) / rect.height * H;
        if (x < L - 4 || x > W - R + 4 || y < T - 4 || y > H - B + 4) {
            return null;
        }
        const snap = (v, s, lo, hi) => Math.min(hi, Math.max(lo, round(Math.round(v / s) * s, 6)));
        return {x: snap(ux(x), sx, a.xmin, a.xmax), y: snap(uy(y), sy, a.ymin, a.ymax)};
    };
    const fromText = (value) => {
        points = parseGraphPoints(value);
    };
    box = addControls(area, config, field, {
        undo: () => {
            points.pop();
            commit();
            draw();
        },
        clear: () => {
            points = [];
            commit();
            draw();
        },
        fromText: (value) => {
            fromText(value);
            commit();
            draw();
        },
    });
    if (!config.readonly) {
        svg.addEventListener('pointerdown', (e) => {
            const at = place(e);
            if (at && points.length < 60) {
                points.push(at);
                commit();
                draw();
            }
        });
    }
    fromText(field.value);
    box.value = text();
    draw();
};

/**
 * The arrow of a force: a line with a head, from the centre of the body.
 *
 * @param {Element} parent
 * @param {number} cx
 * @param {number} cy
 * @param {number} dx
 * @param {number} dy
 * @param {string} color
 * @returns {Element} the group
 */
const arrow = (parent, cx, cy, dx, dy, color) => {
    const group = make('g', {}, parent, true);
    const len = Math.hypot(dx, dy);
    if (len < 1) {
        return group;
    }
    const ux = dx / len;
    const uy = dy / len;
    const head = Math.min(14, len / 2);
    const tx = cx + dx;
    const ty = cy + dy;
    make('line', {x1: cx, y1: cy, x2: tx - ux * head * 0.6, y2: ty - uy * head * 0.6, stroke: color, 'stroke-width': 3,
        'stroke-linecap': 'round'}, group, true);
    make('polygon', {points: `${tx},${ty} ${tx - ux * head - uy * head * 0.45},${ty - uy * head + ux * head * 0.45} `
        + `${tx - ux * head + uy * head * 0.45},${ty - uy * head - ux * head * 0.45}`, fill: color}, group, true);
    return group;
};

/**
 * The drawing of the forces on a body.
 *
 * @param {Element} area
 * @param {Object} config
 * @param {HTMLInputElement} field
 */
const initForces = (area, config, field) => {
    const W = 520;
    const H = 360;
    const cx = W / 2;
    const cy = H / 2;
    const UNIT = 100;
    const MAXLEN = 160;
    let forces = [];
    let kind = config.kinds[0].id;
    const colorOf = (id) => COLORS[config.kinds.findIndex((k) => k.id === id) % COLORS.length];
    const nameOf = (id) => (config.kinds.find((k) => k.id === id) || {label: id}).label;

    if (!config.readonly) {
        const row = make('div', {cls: 'd-flex flex-wrap align-items-center gap-2 mb-2'}, area);
        const id = field.id + '_kind';
        make('label', {htmlFor: id, cls: 'mb-0'}, row).textContent = config.strings.kind;
        const select = make('select', {id, cls: 'form-select w-auto'}, row);
        config.kinds.forEach((k) => {
            make('option', {value: k.id}, select).textContent = k.label;
        });
        select.addEventListener('change', () => {
            kind = select.value;
        });
    }
    const svg = make('svg', {viewBox: `0 0 ${W} ${H}`, cls: 'qtype-physlab-drawsvg', role: 'img',
        'aria-label': config.strings.aria, style: 'width:100%;max-width:560px;touch-action:none;background:#fff;'
        + 'border:1px solid #ced4da;border-radius:4px'}, area, true);
    const scene = make('g', {}, svg, true);
    const angle = config.scene.angle || 0;
    const rot = `rotate(${-angle} ${cx} ${cy})`;
    const body = make('g', {transform: config.scene.name === 'incline' ? rot : ''}, scene, true);
    if (config.scene.name !== 'none') {
        make('line', {x1: -400, x2: W + 400, y1: cy + 21, y2: cy + 21, stroke: '#868e96', 'stroke-width': 3}, body, true);
        if (config.scene.name === 'flat') {
            body.removeAttribute('transform');
        }
    }
    make('rect', {x: cx - 30, y: cy - 20, width: 60, height: 40, fill: '#dee2e6', stroke: '#495057', 'stroke-width': 2,
        rx: 3}, body, true);
    const bodylabel = make('text', {x: cx, y: cy + 5, 'text-anchor': 'middle', 'font-size': 12, fill: '#495057',
        transform: config.scene.name === 'incline' ? `rotate(${-angle} ${cx} ${cy})` : ''}, scene, true);
    bodylabel.textContent = config.strings.body;
    // The body is drawn rotated with the incline, its label stays upright.
    const layer = make('g', {}, svg, true);
    const preview = make('g', {}, svg, true);

    const list = make('ul', {cls: 'list-unstyled small mt-2 mb-0'}, area);
    let box = null;
    const text = () => forces.map((f) => `${f.kind}; ${round(f.angle, 1)}; ${round(f.length, 2)}`).join('\n');
    const commit = () => {
        save(field, text());
        if (box) {
            box.value = text();
        }
    };
    const draw = () => {
        layer.textContent = '';
        list.textContent = '';
        forces.forEach((f, i) => {
            const rad = f.angle * Math.PI / 180;
            const dx = Math.cos(rad) * f.length * UNIT;
            const dy = -Math.sin(rad) * f.length * UNIT;
            arrow(layer, cx, cy, dx, dy, colorOf(f.kind));
            const tag = make('text', {x: cx + dx * 1.0 + (dx >= 0 ? 6 : -6), y: cy + dy + 4, 'font-size': 12,
                'text-anchor': dx >= 0 ? 'start' : 'end', fill: colorOf(f.kind)}, layer, true);
            tag.textContent = nameOf(f.kind);
            const item = make('li', {cls: 'd-flex align-items-center gap-2'}, list);
            item.textContent = `${nameOf(f.kind)}: ${round(f.angle, 0)}°`;
            if (!config.readonly) {
                const del = make('button', {type: 'button', cls: 'btn btn-link btn-sm p-0'}, item);
                del.textContent = config.strings.remove;
                del.addEventListener('click', () => {
                    forces.splice(i, 1);
                    commit();
                    draw();
                });
            }
        });
    };
    const fromText = (value) => {
        forces = [];
        value.split(/\r?\n/).forEach((row) => {
            const parts = row.replace(/,/g, '.').split(';').map((s) => s.trim());
            const ang = parseFloat(parts[1]);
            const len = parseFloat(parts[2]);
            if (parts.length === 3 && config.kinds.some((k) => k.id === parts[0]) && isFinite(ang) && len > 0) {
                forces.push({kind: parts[0], angle: ((ang % 360) + 360) % 360, length: Math.min(len, MAXLEN / UNIT)});
            }
        });
        forces = forces.slice(0, 8);
    };
    box = addControls(area, config, field, {
        undo: () => {
            forces.pop();
            commit();
            draw();
        },
        clear: () => {
            forces = [];
            commit();
            draw();
        },
        fromText: (value) => {
            fromText(value);
            commit();
            draw();
        },
    });
    if (!config.readonly) {
        svg.addEventListener('pointerdown', (e) => {
            const rect = svg.getBoundingClientRect();
            const point = (ev) => [(ev.clientX - rect.left) / rect.width * W - cx, (ev.clientY - rect.top) / rect.height * H - cy];
            const [x0, y0] = point(e);
            if (Math.hypot(x0, y0) > 60 || forces.length >= 8) {
                return;
            }
            e.preventDefault();
            svg.setPointerCapture(e.pointerId);
            const move = (ev) => {
                const [x, y] = point(ev);
                const len = Math.min(Math.hypot(x, y), MAXLEN);
                preview.textContent = '';
                if (len > 4) {
                    const f = len / Math.hypot(x, y);
                    arrow(preview, cx, cy, x * f, y * f, colorOf(kind));
                }
            };
            const up = (ev) => {
                svg.removeEventListener('pointermove', move);
                svg.removeEventListener('pointerup', up);
                preview.textContent = '';
                const [x, y] = point(ev);
                const len = Math.hypot(x, y);
                if (len >= 14) {
                    forces.push({kind, angle: ((Math.atan2(-y, x) * 180 / Math.PI) + 360) % 360,
                        length: Math.min(len, MAXLEN) / UNIT});
                    commit();
                    draw();
                }
            };
            svg.addEventListener('pointermove', move);
            svg.addEventListener('pointerup', up);
        });
    }
    fromText(field.value);
    box.value = text();
    draw();
};

/**
 * Start a drawing area.
 *
 * @param {Object} config id of the hidden field, mode, readonly, strings, and the axes or the kinds and the scene
 */
export const init = (config) => {
    const field = document.getElementById(config.id);
    const area = document.getElementById(config.id + '_area');
    if (!field || !area) {
        return;
    }
    if (config.mode === 'draw') {
        initGraph(area, config, field);
    } else {
        initForces(area, config, field);
    }
};

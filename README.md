# PhysLab question type for Moodle (qtype_physlab)

Physics questions checked on the server. Part of the PhysLab family: `filter_physlab` (simulations and laboratory
exercises), `tiny_physlab` (TinyMCE button) and `qtype_physlab` (this one).

**Status: 0.1.0 alpha (phase 0).** One numeric answer with a unit and a tolerance. The student may answer in any unit
of the same kind: the server converts `72 km/h` to `20 m/s`, `298.15 K` to `25 °C`, `1 eV` to joules. A missing or
wrong unit gets its own feedback. A PhysLab exercise can be put into the question text with the PhysLab button of the
editor.

- `classes/local/units.php`, `noise.php`, `fit.php`: PHP copies of the engine of filter_physlab (quantities with units,
  seeded measurement noise, straight-line fits). `tests/fixtures/*.json` are the vectors written by filter_physlab;
  `tests/local/vectors_test.php` checks that both sides give the same numbers, so later the server can rebuild the
  measurements a student saw in a laboratory exercise.
- `classes/local/checker.php`: the check of a number with a unit and a tolerance (absolute in the unit of the question,
  or relative with `%`).

Per-student parameters, laboratory exercises, graph reading and predict-observe-explain steps come in phase 4
(`DOCS/physlab-plan.md`).

Requires `filter_physlab`.

## License

GNU GPL v3 or later.

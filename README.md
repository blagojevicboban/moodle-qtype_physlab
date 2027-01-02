# PhysLab question type for Moodle (qtype_physlab)

**Website:** [PhysLab on CodeLab Edu](https://codelabedu.com/physics-lab-simulations-moodle) · [playground](https://codelabedu.com/play-physlab) · [free question packs](https://codelabedu.com/packs)

Physics questions checked on the server. Part of the PhysLab family: `filter_physlab` (simulations and laboratory
exercises), `tiny_physlab` (TinyMCE button), `qtype_physlab` (this one) and `assignsubmission_physlab` (assignment
submissions).

**Status: 1.1.0 stable.** Five kinds of question (`numeric`, `lab`, `poe`, `draw`, `fbd`), live sample preview in the
question edit form, and optional per-question AI hints via `local_labtutor`. Number with a unit: one numeric answer
with a unit and a tolerance. The student may answer in any unit
of the same kind: the server converts `72 km/h` to `20 m/s`, `298.15 K` to `25 °C`, `1 eV` to joules. A missing or
wrong unit gets its own feedback. A PhysLab exercise can be put into the question text with the PhysLab button of the
editor.

- `classes/local/units.php`, `noise.php`, `fit.php`: PHP copies of the engine of filter_physlab (quantities with units,
  seeded measurement noise, straight-line fits). `tests/fixtures/*.json` are the vectors written by filter_physlab;
  `tests/local/vectors_test.php` checks that both sides give the same numbers, so later the server can rebuild the
  measurements a student saw in a laboratory exercise.
- `classes/local/checker.php`: the check of a number with a unit and a tolerance (absolute in the unit of the question,
  or relative with `%`).

### Per-student values

Each attempt may get its own numbers. Parameters, one per line:

```text
m = 2 .. 10 step 0.5
alpha = 30 .. 50 step 5
mu = {0.1, 0.2, 0.25}
g = 9.81
```

In the question text `{m}` shows a value and `{a:2}` shows it with 2 decimals. The correct answer may be a formula:
`g*(sin(alpha*pi()/180) - mu*cos(alpha*pi()/180))` with the unit `m/s^2`. Formulas are evaluated with Moodle's
`calc_formula` (no `eval`). The seed is stored in the attempt, so a review or a regrade shows the same numbers.

### Graph to read from

Points `x; y`, one per line, which may be formulas of the parameters (`0; 0`, `t1; v`, `t2; v`, `t2 + 2; 0`), and
the labels of the axes. The graph is drawn on the server as SVG under the question text, so the numbers of the attempt
are not sent to the browser as data. The answer is a formula of the same parameters (the area under a v-t graph:
`v*t1/2 + v*(t2 - t1)`).

### Unit mistakes

A right number with a missing or wrong unit (`4.43` for `4.43 m/s²`) gets its own feedback and the part of the mark
set in "Right number, unit missing or wrong" (0 by default).

### Laboratory exercise

The student does one of the ten laboratory and measurement exercises of filter_physlab (I-1 reaction time, I-2
conservation of energy, I-3 salt and the freezing point, I-4 mixing water, I-5 Ohm's law, II-1 horizontal magnetic
field of the Earth, II-2 gravitational acceleration with a pendulum, II-3 laser beam divergence, plus ruler and
stopwatch measurement) in the question, with the seed of the
attempt: each student gets their own hidden values (the unknown resistor) and measurement noise. The table of
measurements is saved with the response as the student measures (it can also be pasted). The server checks each row
(`classes/local/labs.php`): does it agree with the hidden values and the accuracy of the instruments? The mark is
"Mark for the table of measurements" (30 % by default) times the share of valid rows (less with fewer rows than the
exercise needs), plus the rest for the result, which must agree with the valid rows within the tolerance.
`tests/fixtures/lab-vectors.json` holds rows measured in filter_physlab; all must be valid here.

### Predict, observe, explain

The student locks a prediction in the exercise, runs it and then chooses one of the teacher's explanations (one per
line, the correct ones start with `*`). The exercise does not show its own explanation. Only the explanation is
graded; the prediction is saved with the response. The response is complete only after the experiment has run.

### Draw a graph

The student draws a graph in the browser: a click puts a point, a drag moves it, a double click removes it, and the
points are joined by straight lines. The expected graph is the "Points of the graph" of the question (formulas of the
parameters, so every student can have their own), the tolerance is a number in the unit of y or a percentage of the
height of the graph (8 % when empty). The server compares the drawing with the expected curve at 20 places along it;
the mark is the share of places that agree, and 90 % or more is the full mark. The expected graph is not shown in the
question, only in the right answer after the attempt.

### Draw the forces on a body

The student chooses the kind of force (weight, normal force, friction, applied force, tension, buoyancy, drag, spring,
electric, magnetic) and drags from the body in the direction of the force; a longer arrow is a larger force. The
teacher writes the expected forces as `kind; angle; size` (angles in degrees from the x axis, counterclockwise, as
formulas of the parameters; the size is optional) and the picture as `scene; flat` or `scene; incline; alpha`. A force
is right when its kind agrees and its direction is within 15 degrees; with sizes, the relative length (the longest
force is 1) must be within 0.2, otherwise the force gets half a mark. A force that should not be there costs half a
force. Both kinds of drawing have a text box ("The drawing as text") for those who do not use a pointer.

Requires `filter_physlab` 1.0.0 or later.

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.

## License

GNU GPL v3 or later.

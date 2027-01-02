# Changelog

## 1.1.1 (2027010200), 2027-01-02

- Added dark theme support (`styles.css`) for graph drawing (`draw`), free-body diagram (`fbd`) and server-rendered SVG graphs.
- Updated README and Marketplace description for the stable release and all five question modes.

## 1.1.0 (2027010101), 2027-01-01

- New option *Lab Tutor hints* of a question: with the plugin `local_labtutor` 0.8.0 or later installed and switched on, students can ask for hints on that question, also in a quiz. Off by default. The option is kept in Moodle XML and in backups.

## 1.0.0 (2027010100), 2027-01-01

- Graduated from beta to `MATURITY_STABLE` (1.0.0) alongside `filter_physlab` 1.0.0.

## 0.7.0 - 2026-12-27

- A button in the question form shows a sample of the question: the values, the correct answer, the graph and the forces.
- Review of an attempt: the table and the prediction of the exercise are locked, the simulation can still be run.
- The editor for drawing graphs and forces is loaded only on pages with drawing questions.
- Requires filter_physlab 0.9.0. Maturity: beta.

## 0.6.2

- The laboratory exercise with the divergence of a laser beam (lab-laser-divergence) never gave more than the mark of the table: the unit mrad could not be read, so no result was right. Prefixes of rad are read now. Attempts graded before need a regrade.

## 0.6.1

- Import of Moodle XML: PhysLab questions could not be imported, also the ones exported from Moodle ("Cannot assign an empty string to a string offset"). Files exported by earlier versions can be imported now.

## 0.6.0

- Laboratory exercises `measure-ruler` and `measure-stopwatch` (repeated measurements with a ruler and a hand stopwatch) can be chosen in a question of the kind lab: the rows are checked against the hidden true value of the attempt, the result is the mean. All laboratory exercises of filter_physlab are now covered.

## 0.5.0

- Phase 6: two new kinds of question in which the student draws. Draw a graph (`mode` draw): points placed in the
  browser (`amd/src/draw.js`) are compared with the expected graph of the question at 20 places along it, within a
  tolerance in the unit of y or a percentage of the height; the expected graph stays hidden until the answer is shown.
  Draw the forces on a body (`mode` fbd): arrows of a chosen kind, direction and length are compared with the forces
  the teacher lists (`kind; angle; size`, with a flat or inclined scene); 15 degrees for the direction, 0.2 for the
  relative size, half a mark off for every force that should not be there. New field `forces` (upgrade, backup and
  restore), classes `local/draw.php` and `local/fbd.php` with tests.

## 0.4.0

- Second grade: the laboratory exercises II-1 (tangent galvanometer, the horizontal field of the Earth), II-2 (the
  acceleration of gravity from a pendulum) and II-3 (the divergence of a laser beam) can be chosen and are checked on
  the server like the first-grade ones (`classes/local/labs.php`, `tests/fixtures/lab-vectors.json` from
  filter_physlab 0.6.0). Five more predict-observe-explain exercises can be chosen: motor-commutator, induction-speed,
  spring-period, pendulum-period and half-life-prediction.
- Fixed the Serbian Cyrillic strings whose placeholders had been transliterated (`{$а}`, `{$а->роwс}`), which showed
  the placeholder text instead of the values.
- Requires filter_physlab 0.6.0.

## 0.3.0

- Phase 4b (0.3.0): the kind of question. Laboratory exercise: one of the five laboratory exercises of filter_physlab
  in the question with the seed of the attempt; the table of measurements is saved with the response (filled in by the
  exercise, `amd/src/embed.js`, or pasted); every row is checked against the hidden values of the attempt and the
  accuracy of the instruments (`classes/local/labs.php`, tested with `tests/fixtures/lab-vectors.json` from
  filter_physlab); the mark is split between the table (30 % by default) and the result of the valid rows. Predict,
  observe, explain: a prediction locked in the exercise, the experiment run, then one of the teacher's explanations;
  only the explanation is graded. New fields `mode`, `preset`, `tableweight`, `poechoices` (upgrade, backup and
  restore). A percentage tolerance is refused for a temperature in °C. Requires filter_physlab 0.4.0.

- Phase 4a (0.2.0): per-student values. Parameters are defined one per line (`m = 2 .. 10 step 0.5`,
  `mu = {0.1, 0.2}`, `a = g*sin(alpha*pi()/180)`); each attempt draws its own values from a seed stored in the attempt,
  `{m}` and `{a:2}` in the question text show them, and the correct answer may be a formula of them.
- Graph to read from (graph_read): points as formulas of the parameters, drawn on the server as SVG under the question
  text.
- A right number with a missing or wrong unit gets its own feedback and, if the teacher sets it, part of the mark.
- The correct answer is printed with superscripts (`m/s²`). The edit form checks the parameters, the placeholders of
  the question text, the answer formula and the graph for the smallest, largest and a few drawn values.
- Database upgrade: `answer` widened to 255 characters; new fields `unitfraction`, `params`, `graphpoints`,
  `graphxlabel`, `graphylabel` (also in backup and restore, and in the Moodle XML export through the extra fields).

- Phase 0: the question type skeleton with one numeric answer, a unit and a tolerance; answers in any unit of the same
  kind are converted on the server; feedback for a missing or wrong unit. PHP copies of the units, noise and fit code of
  filter_physlab, tested against the same vectors. Backup and restore, English and Serbian (Latin and Cyrillic) strings.

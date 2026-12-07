# Changelog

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

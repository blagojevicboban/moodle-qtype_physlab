# Changelog

## Unreleased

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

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
 * Editing form for PhysLab questions.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_physlab\local\checker;
use qtype_physlab\local\fbd;
use qtype_physlab\local\graph;
use qtype_physlab\local\labs;
use qtype_physlab\local\params;
use qtype_physlab\local\poe;

/**
 * PhysLab question editing form: an exercise can go into the question text (the PhysLab button of the editor); each
 * attempt may get its own values; the answer is a number or a formula with a unit and a tolerance; a graph is optional.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_physlab_edit_form extends question_edit_form {
    /** @var string[] The exercises of filter_physlab with a predict-observe-explain step. */
    public const POE_PRESETS = ['newton-second', 'newton-third', 'weightlessness', 'loop-the-loop', 'newton-tube',
        'archimedes', 'thermal-expansion', 'water-anomaly', 'faraday-cage', 'motor-commutator', 'induction-speed',
        'spring-period', 'pendulum-period', 'half-life-prediction'];

    /**
     * Add the PhysLab fields.
     *
     * @param MoodleQuickForm $mform
     */
    protected function definition_inner($mform) {
        $mform->addElement('header', 'modeheader', get_string('modeheader', 'qtype_physlab'));
        $mform->setExpanded('modeheader');
        $modes = [];
        foreach (['numeric', 'lab', 'poe', 'draw', 'fbd'] as $mode) {
            $modes[$mode] = get_string('mode_' . $mode, 'qtype_physlab');
        }
        $mform->addElement('select', 'mode', get_string('mode', 'qtype_physlab'), $modes);
        $mform->setDefault('mode', 'numeric');
        $mform->addHelpButton('mode', 'mode', 'qtype_physlab');
        $mform->addElement('selectgroups', 'preset', get_string('preset', 'qtype_physlab'), self::preset_options());
        $mform->addHelpButton('preset', 'preset', 'qtype_physlab');
        foreach (['numeric', 'draw', 'fbd'] as $hidden) {
            $mform->hideIf('preset', 'mode', 'eq', $hidden);
        }
        $weights = [];
        foreach (range(0, 100, 10) as $weight) {
            $weights[$weight] = $weight . '%';
        }
        $mform->addElement('select', 'tableweight', get_string('tableweight', 'qtype_physlab'), $weights);
        $mform->setDefault('tableweight', 30);
        $mform->addHelpButton('tableweight', 'tableweight', 'qtype_physlab');
        $mform->hideIf('tableweight', 'mode', 'neq', 'lab');
        $mform->addElement('textarea', 'poechoices', get_string('poechoices', 'qtype_physlab'), ['rows' => 5, 'cols' => 60]);
        $mform->setType('poechoices', PARAM_RAW);
        $mform->addHelpButton('poechoices', 'poechoices', 'qtype_physlab');
        $mform->hideIf('poechoices', 'mode', 'neq', 'poe');
        $mform->addElement('textarea', 'forces', get_string('forces', 'qtype_physlab'), ['rows' => 6, 'cols' => 60,
            'class' => 'font-monospace']);
        $mform->setType('forces', PARAM_RAW);
        $mform->addHelpButton('forces', 'forces', 'qtype_physlab');
        $mform->hideIf('forces', 'mode', 'neq', 'fbd');

        $mform->addElement('header', 'paramsheader', get_string('paramsheader', 'qtype_physlab'));
        $mform->setExpanded('paramsheader');
        $mform->addElement(
            'textarea',
            'params',
            get_string('params', 'qtype_physlab'),
            ['rows' => 5, 'cols' => 60, 'class' => 'font-monospace']
        );
        $mform->setType('params', PARAM_RAW);
        $mform->addHelpButton('params', 'params', 'qtype_physlab');

        $mform->addElement('header', 'physlabheader', get_string('physlabheader', 'qtype_physlab'));
        $mform->setExpanded('physlabheader');
        $mform->addElement('text', 'answer', get_string('answer', 'qtype_physlab'), ['size' => 50]);
        $mform->setType('answer', PARAM_RAW_TRIMMED);
        $mform->hideIf('answer', 'mode', 'neq', 'numeric');
        $mform->addRule('answer', get_string('maximumchars', '', 255), 'maxlength', 255, 'server');
        $mform->addHelpButton('answer', 'answer', 'qtype_physlab');
        $mform->addElement('text', 'unit', get_string('unit', 'qtype_physlab'), ['size' => 12]);
        $mform->setType('unit', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('unit', 'unit', 'qtype_physlab');
        $mform->hideIf('unit', 'mode', 'neq', 'numeric');
        $mform->addElement('text', 'tolerance', get_string('tolerance', 'qtype_physlab'), ['size' => 8]);
        $mform->setType('tolerance', PARAM_RAW_TRIMMED);
        $mform->setDefault('tolerance', '2%');
        $mform->addHelpButton('tolerance', 'tolerance', 'qtype_physlab');
        $mform->hideIf('tolerance', 'mode', 'eq', 'poe');
        $mform->hideIf('tolerance', 'mode', 'eq', 'fbd');
        $fractions = [];
        foreach (['0', '0.25', '0.5', '0.75'] as $fraction) {
            $fractions[$fraction] = format_float((float)$fraction * 100, 0) . '%';
        }
        $mform->addElement('select', 'unitfraction', get_string('unitfraction', 'qtype_physlab'), $fractions);
        $mform->setDefault('unitfraction', '0');
        $mform->addHelpButton('unitfraction', 'unitfraction', 'qtype_physlab');
        foreach (['poe', 'draw', 'fbd'] as $hidden) {
            $mform->hideIf('unitfraction', 'mode', 'eq', $hidden);
        }

        $mform->addElement(
            'advcheckbox',
            'aihints',
            get_string('aihints', 'qtype_physlab'),
            get_string('aihints_desc', 'qtype_physlab')
        );
        $mform->addHelpButton('aihints', 'aihints', 'qtype_physlab');
        $mform->setDefault('aihints', 0);

        $mform->addElement('header', 'graphheader', get_string('graphheader', 'qtype_physlab'));
        $mform->addElement(
            'textarea',
            'graphpoints',
            get_string('graphpoints', 'qtype_physlab'),
            ['rows' => 5, 'cols' => 30, 'class' => 'font-monospace']
        );
        $mform->setType('graphpoints', PARAM_RAW);
        $mform->addHelpButton('graphpoints', 'graphpoints', 'qtype_physlab');
        foreach (['graphxlabel', 'graphylabel'] as $field) {
            $mform->addElement('text', $field, get_string($field, 'qtype_physlab'), ['size' => 20]);
            $mform->setType($field, PARAM_TEXT);
            $mform->addRule($field, get_string('maximumchars', '', 64), 'maxlength', 64, 'server');
        }
        $mform->addHelpButton('graphxlabel', 'graphxlabel', 'qtype_physlab');
        $mform->setExpanded('graphheader', !empty($this->question->options->graphpoints));

        $previewhtml = html_writer::tag(
            'button',
            get_string('preview_btn', 'qtype_physlab'),
            ['type' => 'button', 'id' => 'qtype-physlab-preview-btn', 'class' => 'btn btn-outline-primary btn-sm']
        ) . html_writer::div('', 'mt-2', ['id' => 'qtype-physlab-preview-out']);
        $mform->addElement('static', 'previewbox', get_string('preview_btn', 'qtype_physlab'), $previewhtml);
        global $PAGE;
        $PAGE->requires->js_call_amd('qtype_physlab/preview-lazy', 'init', [$this->context->id]);
    }

    /**
     * The exercises to choose from, by mode, with their titles from filter_physlab.
     *
     * @return array[] group => [id => title]
     */
    public static function preset_options(): array {
        $title = fn($id) => get_string('preset_' . $id . '_title', 'filter_physlab');
        $groups = [get_string('preset_none', 'qtype_physlab') => ['' => get_string('choosedots')]];
        foreach (['lab' => array_keys(labs::LABS), 'poe' => self::POE_PRESETS] as $mode => $ids) {
            $groups[get_string('mode_' . $mode, 'qtype_physlab')] = array_combine($ids, array_map($title, $ids));
        }
        return $groups;
    }

    /**
     * Fill the fields from the stored options.
     *
     * @param stdClass $question
     * @return stdClass
     */
    protected function data_preprocessing($question) {
        $question = parent::data_preprocessing($question);
        foreach (
            ['answer', 'unit', 'tolerance', 'params', 'graphpoints', 'graphxlabel', 'graphylabel', 'mode', 'preset',
                'tableweight', 'poechoices', 'forces'] as $field
        ) {
            if (isset($question->options->$field)) {
                $question->$field = $question->options->$field;
            }
        }
        if (isset($question->options->unitfraction)) {
            $question->unitfraction = (string)(float)$question->options->unitfraction;
        }
        return $question;
    }

    /**
     * Validate the answer, the unit and the tolerance.
     *
     * @param array $fromform
     * @param array $files
     * @return array errors by field
     */
    public function validation($fromform, $files) {
        $errors = parent::validation($fromform, $files);
        $parsed = params::parse((string)($fromform['params'] ?? ''));
        if ($parsed['errors']) {
            [$line, $key] = $parsed['errors'][0];
            $errors['params'] = get_string($key, 'qtype_physlab', $line);
            return $errors;
        }
        $samples = self::sample_values($parsed['defs']);
        if ($samples === null) {
            $errors['params'] = get_string('params_value', 'qtype_physlab');
            return $errors;
        }
        $names = array_keys($samples[0]);
        $questiontext = (string)($fromform['questiontext']['text'] ?? '');
        $unknown = params::unknown_placeholders($questiontext, $names);
        if ($unknown) {
            $list = '{' . implode('}, {', $unknown) . '}';
            $errors['questiontext'] = get_string('error_placeholder', 'qtype_physlab', $list);
        }

        $mode = (string)($fromform['mode'] ?? 'numeric');
        $preset = (string)($fromform['preset'] ?? '');
        if ($mode === 'lab' && !labs::is_lab($preset)) {
            $errors['preset'] = get_string('error_preset_lab', 'qtype_physlab');
        } else if ($mode === 'poe' && !in_array($preset, self::POE_PRESETS, true)) {
            $errors['preset'] = get_string('error_preset_poe', 'qtype_physlab');
        }
        if ($mode === 'draw' || $mode === 'fbd') {
            return $errors + $this->validate_drawing($mode, $fromform, $samples);
        }
        if ($mode === 'poe') {
            if (!poe::valid(poe::parse_choices((string)($fromform['poechoices'] ?? '')))) {
                $errors['poechoices'] = get_string('error_poechoices', 'qtype_physlab');
            }
            return $errors;
        }

        $unit = $mode === 'lab' ? (labs::LABS[$preset]['unit'] ?? '') : (string)($fromform['unit'] ?? '');
        $tolerance = (string)($fromform['tolerance'] ?? '');
        if ($mode === 'numeric') {
            $answer = (string)($fromform['answer'] ?? '');
            if (\qtype_physlab\local\units::parse_unit($unit) === null) {
                $errors['unit'] = get_string('error_unit', 'qtype_physlab');
            } else if (trim($answer) === '') {
                $errors['answer'] = get_string('required');
            } else if (
                params::is_number($answer) ? !checker::valid_answer($answer, $unit)
                    : !self::evaluates($answer, $samples)
            ) {
                $errors['answer'] = get_string('error_answer', 'qtype_physlab');
            }
        }
        if (!checker::valid_tolerance($tolerance)) {
            $errors['tolerance'] = get_string('error_tolerance', 'qtype_physlab');
        } else if (str_ends_with(trim($tolerance), '%') && (\qtype_physlab\local\units::parse_unit($unit)['offset'] ?? 0)) {
            // A percentage of a temperature in kelvin would be far too wide.
            $errors['tolerance'] = get_string('error_tolerance_offset', 'qtype_physlab');
        }

        $points = (string)($fromform['graphpoints'] ?? '');
        if (trim($points) !== '') {
            $formulas = graph::parse($points);
            $ok = $formulas !== null;
            foreach ($ok ? $samples : [] as $values) {
                $ok = $ok && graph::points($formulas, $values) !== null;
            }
            if (!$ok) {
                $errors['graphpoints'] = get_string('error_graphpoints', 'qtype_physlab', graph::MAX_POINTS);
            }
        }
        return $errors;
    }

    /**
     * Check the expected graph or forces of a drawing question for the sample values of the parameters.
     *
     * @param string $mode draw or fbd
     * @param array $fromform
     * @param array $samples
     * @return array errors by field
     */
    private function validate_drawing(string $mode, array $fromform, array $samples): array {
        $errors = [];
        if ($mode === 'draw') {
            $formulas = graph::parse((string)($fromform['graphpoints'] ?? ''));
            $ok = $formulas !== null && count($formulas) >= 2;
            foreach ($ok ? $samples : [] as $values) {
                $ok = $ok && graph::points($formulas, $values) !== null;
            }
            if (!$ok) {
                $errors['graphpoints'] = get_string('error_graphpoints', 'qtype_physlab', graph::MAX_POINTS);
            }
            if (!checker::valid_tolerance((string)($fromform['tolerance'] ?? ''))) {
                $errors['tolerance'] = get_string('error_tolerance', 'qtype_physlab');
            }
            return $errors;
        }
        $spec = fbd::parse_spec((string)($fromform['forces'] ?? ''));
        $ok = $spec !== null;
        foreach ($ok ? $samples : [] as $values) {
            $ok = $ok && fbd::evaluate($spec, $values) !== null;
        }
        if (!$ok) {
            $errors['forces'] = get_string('error_forces', 'qtype_physlab');
        }
        return $errors;
    }

    /**
     * Values to check the formulas with: the smallest and largest of every parameter, and a few drawn ones.
     *
     * @param array $defs parsed definitions
     * @return array|null lists of values, null when some values cannot be computed
     */
    private static function sample_values(array $defs): ?array {
        $samples = [params::values($defs, 1, 'min'), params::values($defs, 1, 'max')];
        foreach ([1, 2, 3, 4, 5] as $seed) {
            $samples[] = params::values($defs, $seed);
        }
        return in_array(null, $samples, true) ? null : $samples;
    }

    /**
     * Does a formula give a number for all the sample values?
     *
     * @param string $formula
     * @param array $samples
     * @return bool
     */
    private static function evaluates(string $formula, array $samples): bool {
        foreach ($samples as $values) {
            if (params::evaluate($formula, $values) === null) {
                return false;
            }
        }
        return true;
    }

    /**
     * Question type identifier.
     *
     * @return string
     */
    public function qtype(): string {
        return 'physlab';
    }
}

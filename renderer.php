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
 * PhysLab question renderer class.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_physlab\local\labs;

/**
 * Renders a PhysLab question: the question text (with an embedded exercise, if any) and the answer field; in lab
 * and poe mode the exercise of the question with its table of measurements or its explanations.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_physlab_renderer extends qtype_renderer {
    /**
     * The question text and the answer field.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    public function formulation_and_controls(question_attempt $qa, question_display_options $options): string {
        if (class_exists('\\local_labtutor\\local\\question')) {
            \local_labtutor\local\question::mount($this->page, $qa, $options, 'physlab', ['shown' => true]);
        }
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        if ($question->mode === qtype_physlab_question::POE) {
            return $this->poe_controls($qa, $options);
        }
        if ($question->mode === qtype_physlab_question::DRAW || $question->mode === qtype_physlab_question::FBD) {
            return $this->drawing_controls($qa, $options);
        }
        $inputname = $qa->get_qt_field_name('answer');
        $attrs = [
            'type' => 'text',
            'name' => $inputname,
            'id' => $inputname,
            'value' => $response['answer'] ?? '',
            'class' => 'form-control d-inline-block w-auto',
            'size' => 24,
            'autocomplete' => 'off',
            'spellcheck' => 'false',
        ];
        if ($options->readonly) {
            $attrs['readonly'] = 'readonly';
        }
        $output = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);
        $label = get_string('answerwithunit', 'qtype_physlab');
        if ($question->mode === qtype_physlab_question::LAB) {
            $output .= $this->lab_table($qa, $options);
            $label = get_string('labresult_' . $question->preset, 'qtype_physlab');
        }
        $field = html_writer::tag('label', $label, ['for' => $inputname, 'class' => 'me-2']);
        $field .= html_writer::empty_tag('input', $attrs);
        if ($options->correctness && isset($response['answer'])) {
            $fraction = $question->grade_response($response)[0];
            $field .= ' ' . $this->feedback_image($fraction);
        }
        $output .= html_writer::div($field, 'ablock physlab-answer');
        if ($qa->get_state() == question_state::$invalid) {
            $output .= html_writer::div($question->get_validation_error($response), 'validationerror');
        }
        return $output;
    }

    /**
     * The exercise of the question: filter_physlab draws it in the element, with the seed of the attempt; the
     * events of the workspace fill the fields of the response (qtype_physlab/embed).
     *
     * @param question_attempt $qa
     * @param array $data more data attributes
     * @param array $fields response field => element id, and columns of the table
     * @return string
     */
    protected function embed(question_attempt $qa, array $data, array $fields): string {
        $question = $qa->get_question();
        $id = $qa->get_qt_field_name('physlab');
        $attrs = ['id' => $id, 'class' => 'qtype-physlab-embed my-2', 'data-physlab' => '',
            'data-preset' => $question->preset, 'data-seed' => $question->get_seed()];
        foreach ($data as $name => $value) {
            $attrs['data-' . $name] = $value;
        }
        $this->page->requires->js_call_amd('filter_physlab/viewer', 'init');
        $this->page->requires->js_call_amd('qtype_physlab/embed', 'init', [$id, $fields]);
        return html_writer::div('', '', $attrs);
    }

    /**
     * Lab mode: the exercise and its table of measurements, which the workspace fills and a copied table may be
     * pasted into.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    protected function lab_table(question_attempt $qa, question_display_options $options): string {
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        $rows = $question->table_rows($response);
        $name = $qa->get_qt_field_name('table');
        $columns = labs::columns($question->preset);
        $data = ['rows' => json_encode($rows)];
        if ($options->readonly) {
            $data['readonly'] = '1';
        }
        $output = $this->embed($qa, $data, ['table' => $name, 'columns' => $columns]);
        $attrs = ['name' => $name, 'id' => $name, 'rows' => 6, 'class' => 'form-control font-monospace',
            'spellcheck' => 'false'];
        if ($options->readonly) {
            $attrs['readonly'] = 'readonly';
        }
        $text = is_string($response['table'] ?? null) ? $response['table'] : '';
        $box = html_writer::tag('label', get_string('lab_table', 'qtype_physlab'), ['for' => $name]);
        $box .= html_writer::tag('textarea', s($text), $attrs);
        $summary = html_writer::tag('summary', get_string('lab_tablesummary', 'qtype_physlab', count($rows)));
        return $output . html_writer::tag('details', $summary . $box, ['class' => 'qtype-physlab-table mb-2']);
    }

    /**
     * The drawing area of a draw or fbd question: the student draws in the browser and the drawing is kept as text in
     * a hidden field.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    protected function drawing_controls(question_attempt $qa, question_display_options $options): string {
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        $isdraw = $question->mode === qtype_physlab_question::DRAW;
        $name = $qa->get_qt_field_name('drawing');
        $text = is_string($response['drawing'] ?? null) ? $response['drawing'] : '';
        $output = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);

        $config = ['id' => $name, 'mode' => $question->mode, 'readonly' => (bool)$options->readonly,
            'strings' => ['hint' => get_string($isdraw ? 'draw_hint' : 'fbd_hint', 'qtype_physlab'),
                'undo' => get_string('draw_undo', 'qtype_physlab'), 'clear' => get_string('draw_clear', 'qtype_physlab'),
                'kind' => get_string('fbd_kind', 'qtype_physlab'), 'remove' => get_string('fbd_remove', 'qtype_physlab'),
                'body' => get_string('fbd_body', 'qtype_physlab'), 'aria' => get_string('draw_aria', 'qtype_physlab'),
                'text' => get_string('draw_text', 'qtype_physlab')]];
        if ($isdraw) {
            $curve = $question->expected_curve();
            if ($curve === null) {
                return $output . html_writer::div(get_string('error_draw_broken', 'qtype_physlab'), 'alert alert-danger');
            }
            [$xmin, $xmax, $xstep, $ymin, $ymax, $ystep] = \qtype_physlab\local\draw::axes($curve);
            $values = $question->get_values();
            $config['axes'] = compact('xmin', 'xmax', 'xstep', 'ymin', 'ymax', 'ystep');
            $config['xlabel'] = \qtype_physlab\local\params::substitute((string)$question->graphxlabel, $values);
            $config['ylabel'] = \qtype_physlab\local\params::substitute((string)$question->graphylabel, $values);
        } else {
            $expected = $question->expected_forces();
            if ($expected === null) {
                return $output . html_writer::div(get_string('error_fbd_broken', 'qtype_physlab'), 'alert alert-danger');
            }
            $config['scene'] = ['name' => $expected['scene'][0], 'angle' => $expected['scene'][1]];
            $config['kinds'] = [];
            foreach (\qtype_physlab\local\fbd::KINDS as $kind) {
                $config['kinds'][] = ['id' => $kind, 'label' => get_string('force_' . $kind, 'qtype_physlab')];
            }
        }
        $this->page->requires->js_call_amd('qtype_physlab/draw', 'init', [$config]);

        $hidden = html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $name, 'id' => $name, 'value' => $text]);
        $area = html_writer::div('', 'qtype-physlab-draw', ['id' => $name . '_area']);
        $output .= html_writer::div($area . $hidden, 'ablock physlab-drawing');
        if ($options->correctness && $text !== '') {
            $output .= $this->feedback_image($question->grade_response($response)[0]);
        }
        if ($qa->get_state() == question_state::$invalid) {
            $output .= html_writer::div($question->get_validation_error($response), 'validationerror');
        }
        return $output;
    }

    /**
     * Poe mode: the exercise (prediction and observation, without its explanation) and the explanations to choose
     * from.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    protected function poe_controls(question_attempt $qa, question_display_options $options): string {
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        $output = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);
        $fields = [];
        $hidden = '';
        foreach (['prediction', 'observed'] as $field) {
            $name = $qa->get_qt_field_name($field);
            $fields[$field] = $name;
            $hidden .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $name, 'id' => $name,
                'value' => (int)($response[$field] ?? 0) ?: '']);
        }
        $data = ['explain' => '0'];
        if ($options->readonly) {
            $data['readonly'] = '1';
        }
        if ((int)($response['prediction'] ?? 0) >= 1) {
            $data['prediction'] = (int)$response['prediction'];
        }
        $output .= $this->embed($qa, $data, $fields) . $hidden;

        $name = $qa->get_qt_field_name('choice');
        $chosen = (int)($response['choice'] ?? 0);
        $radios = '';
        foreach ($question->poe_choices() as $i => $choice) {
            $id = $name . '_' . ($i + 1);
            $attrs = ['type' => 'radio', 'name' => $name, 'id' => $id, 'value' => $i + 1, 'class' => 'form-check-input'];
            if ($chosen === $i + 1) {
                $attrs['checked'] = 'checked';
            }
            if ($options->readonly) {
                $attrs['disabled'] = 'disabled';
            }
            $text = $question->format_text($choice['text'], FORMAT_PLAIN, $qa, 'question', 'questiontext', $question->id);
            $line = html_writer::empty_tag('input', $attrs) . html_writer::tag(
                'label',
                $text,
                ['for' => $id, 'class' => 'form-check-label']
            );
            if ($options->correctness && $chosen === $i + 1) {
                $line .= ' ' . $this->feedback_image($choice['correct'] ? 1 : 0);
            }
            $radios .= html_writer::div($line, 'form-check');
        }
        $prompt = html_writer::tag('legend', get_string('poe_explain', 'qtype_physlab'), ['class' => 'prompt h6']);
        $output .= html_writer::tag('fieldset', $prompt . $radios, ['class' => 'ablock physlab-poe']);
        if ($qa->get_state() == question_state::$invalid) {
            $output .= html_writer::div($question->get_validation_error($response), 'validationerror');
        }
        return $output;
    }

    /**
     * Why the answer is wrong, when it is not just a wrong number: a missing or wrong unit (with or without the right
     * number), or text that is not a number.
     *
     * @param question_attempt $qa
     * @return string
     */
    public function specific_feedback(question_attempt $qa): string {
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        if ($question->mode === qtype_physlab_question::DRAW || $question->mode === qtype_physlab_question::FBD) {
            if (!$question->is_complete_response($response)) {
                return '';
            }
            $check = $question->drawing_check($response);
            $key = $question->mode === qtype_physlab_question::DRAW ? 'draw_feedback' : 'fbd_feedback';
            return html_writer::tag('p', get_string($key, 'qtype_physlab', (object)$check));
        }
        if ($question->mode === qtype_physlab_question::POE || !isset($response['answer'])) {
            return '';
        }
        $feedback = '';
        if ($question->mode === qtype_physlab_question::LAB) {
            $lab = $question->lab_check($response);
            $feedback .= html_writer::tag('p', get_string('lab_valid', 'qtype_physlab', ['valid' => count($lab['valid']),
                'total' => count($lab['rows']), 'min' => labs::LABS[$question->preset]['minrows']]));
            if ($lab['result'] !== null) {
                $result = trim(\qtype_physlab\local\params::format($lab['result'], null) . ' '
                    . self::pretty_unit($question->answer_unit()));
                $feedback .= html_writer::tag('p', get_string('lab_result', 'qtype_physlab', s($result)));
            }
        }
        $result = $question->check($response);
        if (in_array($result, ['number', 'unit', 'unparsed'], true)) {
            $feedback .= html_writer::tag('p', get_string('feedback_' . $result, 'qtype_physlab'));
        }
        return $feedback;
    }

    /**
     * The expected answer.
     *
     * @param question_attempt $qa
     * @return string
     */
    public function correct_response(question_attempt $qa): string {
        $question = $qa->get_question();
        if ($question->mode === qtype_physlab_question::POE) {
            $right = array_filter($question->poe_choices(), fn($choice) => $choice['correct']);
            $texts = array_map(fn($choice) => s($choice['text']), $right);
            return get_string('poe_correctis', 'qtype_physlab', implode('; ', $texts));
        }
        if ($question->mode === qtype_physlab_question::LAB) {
            // The result of the valid measurements is in the specific feedback.
            return '';
        }
        if ($question->mode === qtype_physlab_question::DRAW) {
            $curve = $question->expected_curve();
            $values = $question->get_values();
            return $curve === null ? '' : html_writer::tag('p', get_string('draw_correctis', 'qtype_physlab'))
                . html_writer::div(\qtype_physlab\local\graph::svg(
                    $curve,
                    \qtype_physlab\local\params::substitute((string)$question->graphxlabel, $values),
                    \qtype_physlab\local\params::substitute((string)$question->graphylabel, $values)
                ), 'qtype-physlab-graphbox my-2');
        }
        if ($question->mode === qtype_physlab_question::FBD) {
            $expected = $question->expected_forces();
            if ($expected === null) {
                return '';
            }
            $lines = array_map(fn($force) => get_string('force_' . $force[0], 'qtype_physlab') . ' ('
                . \qtype_physlab\local\params::format($force[1], 0) . '°)', $expected['forces']);
            return get_string('fbd_correctis', 'qtype_physlab', implode('; ', $lines));
        }
        $value = $question->expected_value();
        if ($value === null) {
            return '';
        }
        $answer = trim(\qtype_physlab\local\params::format($value) . ' ' . self::pretty_unit($question->unit));
        return get_string('correctansweris', 'qtype_physlab', s($answer));
    }

    /**
     * A unit as it is printed: m/s^2 as m/s², kg*m as kg·m.
     *
     * @param string $unit
     * @return string
     */
    public static function pretty_unit(string $unit): string {
        $digits = ['-' => '⁻', '0' => '⁰', '1' => '¹', '2' => '²', '3' => '³', '4' => '⁴', '5' => '⁵', '6' => '⁶',
            '7' => '⁷', '8' => '⁸', '9' => '⁹'];
        $unit = preg_replace_callback('/\^\(?(-?\d+)\)?/', fn($m) => strtr($m[1], $digits), $unit);
        return str_replace('*', '·', $unit);
    }
}

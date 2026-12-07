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

/**
 * PhysLab question editing form: an exercise can go into the question text (the PhysLab button of the editor); the
 * answer is a number with a unit and a tolerance.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_physlab_edit_form extends question_edit_form {
    /**
     * Add the PhysLab fields.
     *
     * @param MoodleQuickForm $mform
     */
    protected function definition_inner($mform) {
        $mform->addElement('header', 'physlabheader', get_string('physlabheader', 'qtype_physlab'));
        $mform->addElement('text', 'answer', get_string('answer', 'qtype_physlab'), ['size' => 20]);
        $mform->setType('answer', PARAM_RAW_TRIMMED);
        $mform->addRule('answer', null, 'required', null, 'client');
        $mform->addHelpButton('answer', 'answer', 'qtype_physlab');
        $mform->addElement('text', 'unit', get_string('unit', 'qtype_physlab'), ['size' => 12]);
        $mform->setType('unit', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('unit', 'unit', 'qtype_physlab');
        $mform->addElement('text', 'tolerance', get_string('tolerance', 'qtype_physlab'), ['size' => 8]);
        $mform->setType('tolerance', PARAM_RAW_TRIMMED);
        $mform->setDefault('tolerance', '2%');
        $mform->addHelpButton('tolerance', 'tolerance', 'qtype_physlab');
    }

    /**
     * Fill the fields from the stored options.
     *
     * @param stdClass $question
     * @return stdClass
     */
    protected function data_preprocessing($question) {
        $question = parent::data_preprocessing($question);
        foreach (['answer', 'unit', 'tolerance'] as $field) {
            if (isset($question->options->$field)) {
                $question->$field = $question->options->$field;
            }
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
        $answer = (string)($fromform['answer'] ?? '');
        $unit = (string)($fromform['unit'] ?? '');
        if (\qtype_physlab\local\units::parse_unit($unit) === null) {
            $errors['unit'] = get_string('error_unit', 'qtype_physlab');
        } else if (!checker::valid_answer($answer, $unit)) {
            $errors['answer'] = get_string('error_answer', 'qtype_physlab');
        }
        if (!checker::valid_tolerance((string)($fromform['tolerance'] ?? ''))) {
            $errors['tolerance'] = get_string('error_tolerance', 'qtype_physlab');
        }
        return $errors;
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

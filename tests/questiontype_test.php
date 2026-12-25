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

namespace qtype_physlab;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/format/xml/format.php');

/**
 * Moodle XML of the PhysLab question type.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_physlab
 */
final class questiontype_test extends \advanced_testcase {
    /**
     * A question imports, saves, exports and imports again with the same fields.
     */
    public function test_xml_round_trip(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $category = $this->getDataGenerator()->get_plugin_generator('core_question')->create_question_category();
        $fields = ['answer' => 's / t', 'unit' => 'm/s', 'tolerance' => '2%', 'params' => "s = 10..20\nt = 2..4",
            'mode' => 'numeric', 'graphpoints' => "0; 0\n1; 2"];
        $xml = '<?xml version="1.0" encoding="UTF-8"?><quiz><question type="physlab"><name><text>Speed</text></name>'
            . '<questiontext format="html"><text>Speed?</text></questiontext>';
        foreach ($fields as $name => $value) {
            $xml .= "<{$name}>" . htmlspecialchars($value, ENT_NOQUOTES | ENT_XML1) . "</{$name}>";
        }
        $xml .= '</question></quiz>';

        $format = new \qformat_xml();
        $questions = $format->readquestions([$xml]);
        $this->assertCount(1, $questions);
        $question = reset($questions);
        $question->category = $category->id . ',' . $category->contextid;
        $question->context = \context::instance_by_id($category->contextid);
        $saved = \question_bank::get_qtype('physlab')->save_question(
            (object) ['category' => $category->id, 'qtype' => 'physlab'],
            $question
        );
        $loaded = \question_bank::load_question_data($saved->id);
        foreach ($fields as $name => $value) {
            $this->assertSame($value, $loaded->options->$name, $name);
        }

        // Two characters that need escaping, with a space between them.
        $fields['graphxlabel'] = $loaded->options->graphxlabel = 'a & <b';
        $exported = '<?xml version="1.0" encoding="UTF-8"?><quiz>' . (new \qformat_xml())->writequestion($loaded) . '</quiz>';
        $again = (new \qformat_xml())->readquestions([$exported]);
        $again = reset($again);
        foreach ($fields as $name => $value) {
            $this->assertSame($value, $again->$name, $name);
        }
    }
}

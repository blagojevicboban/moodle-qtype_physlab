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
 * Language strings for qtype_physlab, language 'sr_cr'.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['answer'] = 'Тачан одговор';
$string['answer_help'] = 'Очекивани број, у јединици испод, на пример 20 или 1.6e-19. Децимални зарез је дозвољен.';
$string['answerwithunit'] = 'Одговор (број и јединица):';
$string['correctansweris'] = 'Тачан одговор је: {$a}';
$string['error_answer'] = 'Упиши само број, на пример 9.81 или 1.6e-19; јединица иде у своје поље.';
$string['error_tolerance'] = 'Упиши толеранцију као број (у јединици питања) или као проценат, на пример 0.1 или 2%.';
$string['error_unit'] = 'Ова јединица није позната. Користи SI ознаке као m/s, m/s^2, kJ/(kg*K), °C или kWh.';
$string['feedback_unit'] = 'Провери јединицу: твој одговор мери нешто друго или јединица недостаје.';
$string['feedback_unparsed'] = 'Одговор не може да се прочита. Упиши број и јединицу, на пример 20 m/s или 1,6·10^-19 C.';
$string['physlabheader'] = 'Одговор';
$string['pleaseenteranswer'] = 'Упиши одговор.';
$string['pluginname'] = 'PhysLab';
$string['pluginname_help'] = 'Ученик одговара бројем и јединицом. Прихвата се свака јединица исте врсте и претвара се на серверу: 72 km/h је исто што и 20 m/s. PhysLab вежба може да се убаци у текст питања PhysLab дугметом у едитору.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'Додавање PhysLab питања';
$string['pluginnameediting'] = 'Уређивање PhysLab питања';
$string['pluginnamesummary'] = 'Питање из физике на које се одговара бројем и јединицом; претвара се и проверава на серверу.';
$string['privacy:metadata'] = 'PhysLab тип питања не чува личне податке осим оних које чува систем питања.';
$string['tolerance'] = 'Толеранција';
$string['tolerance_help'] = 'Колико одговор сме да одступа од тачног: број у јединици питања (0.1) или проценат тачног одговора (2%). Празно значи тачно, до грешке заокруживања.';
$string['unit'] = 'Јединица';
$string['unit_help'] = 'Јединица тачног одговора, са SI ознакама и префиксима: m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Остави празно за чист број.';

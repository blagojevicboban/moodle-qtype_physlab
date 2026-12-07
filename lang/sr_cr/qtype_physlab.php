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
$string['answer_help'] = 'Очекивани број у јединици испод, на пример 20 или 1.6e-19, или формула параметара, на пример m*g*sin(alpha*pi()/180). Формуле користе децималну тачку и функције sin, cos, tan (у радијанима), sqrt, ln, log, exp, abs и pi().';
$string['answerwithunit'] = 'Одговор (број и јединица):';
$string['correctansweris'] = 'Тачан одговор је: {$a}';
$string['error_answer'] = 'Упиши само број (9.81 или 1.6e-19) или формулу параметара која даје број за све њихове вредности; јединица иде у своје поље.';
$string['error_graphpoints'] = 'Упиши по једну тачку у реду као "x; y" (бројеви или формуле параметара), најмање 2 и највише {$а} тачака, а x не сме да опада.';
$string['error_placeholder'] = 'Ове ознаке не именују ниједан параметар: {$а}.';
$string['error_tolerance'] = 'Упиши толеранцију као број (у јединици питања) или као проценат, на пример 0.1 или 2%.';
$string['error_unit'] = 'Ова јединица није позната. Користи SI ознаке као m/s, m/s^2, kJ/(kg*K), °C или kWh.';
$string['feedback_number'] = 'Број је тачан, али јединица недостаје или није добра.';
$string['feedback_unit'] = 'Провери јединицу: твој одговор мери нешто друго или јединица недостаје.';
$string['feedback_unparsed'] = 'Одговор не може да се прочита. Упиши број и јединицу, на пример 20 m/s или 1,6·10^-19 C.';
$string['graphheader'] = 'График за читање';
$string['graphpoints'] = 'Тачке графика';
$string['graphpoints_help'] = 'Остави празно ако нема графика. Иначе по једна тачка у реду као "x; y"; тачке се спајају правим линијама, на пример v-t график:

    0; 0
    2; v
    6; v
    8; 0

x и y могу бити формуле параметара. График се црта на серверу са вредностима покушаја, испод текста питања.';
$string['graphxlabel'] = 'Натпис осе x';
$string['graphxlabel_help'] = 'Назив и јединица сваке осе, на пример "t (s)" и "v (m/s)". Могу се користити ознаке као {m}.';
$string['graphylabel'] = 'Натпис осе y';
$string['params'] = 'Параметри';
$string['params_formula'] = 'Ред {$а}: формула не може да се прочита.';
$string['params_help'] = 'Сваки покушај добија своје вредности. Једна дефиниција по реду:

* m = 2 .. 10 step 0.5: вредност од 2 до 10 у корацима од 0.5 (корак 1 ако није наведен);
* mu = {0.1, 0.2, 0.25}: једна од наведених вредности;
* a = 9.81*sin(alpha*pi()/180): формула параметара изнад.

Имена су малим словима (слово, па слова, цифре или _). У тексту питања {m} приказује вредност, а {a:2} је приказује са 2 децимале. Тачан одговор може бити формула параметара.';
$string['params_list'] = 'Ред {$а}: листа су бројеви у витичастим заградама, на пример {0.1, 0.2}.';
$string['params_range'] = 'Ред {$а}: опсег иде навише (од min до max) са позитивним кораком и највише 100000 вредности.';
$string['params_syntax'] = 'Ред {$а}: упиши ime = vrednost, на пример m = 2 .. 10 step 0.5.';
$string['params_toomany'] = 'Највише 30 параметара.';
$string['params_twice'] = 'Ред {$а}: ово име је већ дефинисано.';
$string['params_value'] = 'Нека формула не даје број за неке вредности (дељење нулом, корен негативног броја или име које није дефинисано изнад).';
$string['paramsheader'] = 'Вредности по ученику';
$string['physlabheader'] = 'Одговор';
$string['pleaseenteranswer'] = 'Упиши одговор.';
$string['pluginname'] = 'PhysLab';
$string['pluginname_help'] = 'Ученик одговара бројем и јединицом. Прихвата се свака јединица исте врсте и претвара се на серверу: 72 km/h је исто што и 20 m/s. Сваки покушај може да добије своје вредности параметара и график за читање. PhysLab вежба може да се убаци у текст питања PhysLab дугметом у едитору.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'Додавање PhysLab питања';
$string['pluginnameediting'] = 'Уређивање PhysLab питања';
$string['pluginnamesummary'] = 'Питање из физике на које се одговара бројем и јединицом, са сопственим вредностима за сваког ученика и графиком за читање по избору; претвара се и проверава на серверу.';
$string['privacy:metadata'] = 'PhysLab тип питања не чува личне податке осим оних које чува систем питања.';
$string['tolerance'] = 'Толеранција';
$string['tolerance_help'] = 'Колико одговор сме да одступа од тачног: број у јединици питања (0.1) или проценат тачног одговора (2%). Празно значи тачно, до грешке заокруживања.';
$string['unit'] = 'Јединица';
$string['unit_help'] = 'Јединица тачног одговора, са SI ознакама и префиксима: m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Остави празно за чист број.';
$string['unitfraction'] = 'Тачан број, јединица недостаје или је погрешна';
$string['unitfraction_help'] = 'Део поена за одговор чији је број тачан у јединици питања, али јединица недостаје или мери нешто друго.';

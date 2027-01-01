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

$string['aihints'] = 'Lab Tutor наговештаји';
$string['aihints_desc'] = 'Дозволи ученицима да траже постепене наговештаје од Lab Tutor-а на овом питању';
$string['aihints_help'] = 'Када је укључено и опциони додатак Lab Tutor (local_labtutor) је активан на сајту, ученици могу тражити постепене наговештаје без готовог решења.';
$string['answer'] = 'Тачан одговор';
$string['answer_help'] = 'Очекивани број у јединици испод, на пример 20 или 1.6e-19, или формула параметара, на пример m*g*sin(alpha*pi()/180). Формуле користе децималну тачку и функције sin, cos, tan (у радијанима), sqrt, ln, log, exp, abs и pi().';
$string['answerwithunit'] = 'Одговор (број и јединица):';
$string['correctansweris'] = 'Тачан одговор је: {$a}';
$string['draw_aria'] = 'Површина за цртање';
$string['draw_clear'] = 'Обриши све';
$string['draw_correctis'] = 'Очекивани график:';
$string['draw_feedback'] = 'Твој график се поклапа са очекиваним на {$a->hit} од {$a->total} места.';
$string['draw_hint'] = 'Кликни у дијаграм да поставиш тачку, превуци тачку да је помериш, двапут кликни тачку да је уклониш. Тачке се спајају правим линијама.';
$string['draw_summary'] = 'График од {$a} тачака';
$string['draw_text'] = 'Цртеж као текст';
$string['draw_undo'] = 'Поништи';
$string['error_answer'] = 'Упиши само број (9.81 или 1.6e-19) или формулу параметара која даје број за све њихове вредности; јединица иде у своје поље.';
$string['error_draw_broken'] = 'Очекивани график овог питања не може да се израчуна.';
$string['error_draw_empty'] = 'Нацртај график: кликни у дијаграм и постави бар две тачке.';
$string['error_fbd_broken'] = 'Очекиване силе овог питања не могу да се израчунају.';
$string['error_fbd_empty'] = 'Нацртај бар једну силу.';
$string['error_forces'] = 'Упиши силе по једну у реду као "врста; угао" или "врста; угао; величина", са познатом врстом и формулама које раде за сваку вредност параметара; нагиб косе равни мора бити од 0 до 85.';
$string['error_graphpoints'] = 'Упиши по једну тачку у реду као "x; y" (бројеви или формуле параметара), најмање 2 и највише {$a} тачака, а x не сме да опада.';
$string['error_placeholder'] = 'Ове ознаке не именују ниједан параметар: {$a}.';
$string['error_poechoices'] = 'Упиши најмање два објашњења, једно по реду, и означи тачна са *.';
$string['error_preset_lab'] = 'Изабери једну од лабораторијских вежби.';
$string['error_preset_poe'] = 'Изабери вежбу са предвиђањем.';
$string['error_tolerance'] = 'Упиши толеранцију као број (у јединици питања) или као проценат, на пример 0.1 или 2%.';
$string['error_tolerance_offset'] = 'За температуру у °C користи апсолутну толеранцију, на пример 0.3.';
$string['error_unit'] = 'Ова јединица није позната. Користи SI ознаке као m/s, m/s^2, kJ/(kg*K), °C или kWh.';
$string['fbd_body'] = 'тело';
$string['fbd_correctis'] = 'Очекиване силе: {$a}';
$string['fbd_feedback'] = 'Тачних сила: {$a->right} од {$a->total}; сила које не треба да постоје: {$a->extra}.';
$string['fbd_hint'] = 'Изабери врсту силе, па превуци од средине тела у смеру силе. Дужа стрелица је већа сила.';
$string['fbd_kind'] = 'Врста силе';
$string['fbd_remove'] = 'Уклони';
$string['fbd_summary'] = 'Силе: {$a}';
$string['feedback_number'] = 'Број је тачан, али јединица недостаје или није добра.';
$string['feedback_unit'] = 'Провери јединицу: твој одговор мери нешто друго или јединица недостаје.';
$string['feedback_unparsed'] = 'Одговор не може да се прочита. Упиши број и јединицу, на пример 20 m/s или 1,6·10^-19 C.';
$string['force_applied'] = 'спољашња сила';
$string['force_buoyancy'] = 'сила потиска';
$string['force_drag'] = 'отпор средине';
$string['force_electric'] = 'електрична сила';
$string['force_friction'] = 'трење';
$string['force_magnetic'] = 'магнетна сила';
$string['force_normal'] = 'нормална сила';
$string['force_spring'] = 'еластична сила';
$string['force_tension'] = 'сила затезања';
$string['force_weight'] = 'тежина';
$string['forces'] = 'Очекиване силе';
$string['forces_help'] = 'Једна сила по реду у облику "врста; угао; величина". Врста је једна од: weight, normal, friction, applied, tension, buoyancy, drag, spring, electric или magnetic. Угао је у степенима од x осе, супротно казаљци сата (0 удесно, 90 горе, 270 доле), број или формула параметара. Величина је необавезна: број или формула, и ако је задата, упоређују се дужине стрелица са њом (најдужа сила је 1). Ред "scene; flat" црта подлогу испод тела, "scene; incline; alpha" косу раван нагиба alpha у степенима (0 до 85). На пример тело на косој равни:

    scene; incline; alpha
    weight; 270; 1
    normal; 90 + alpha; cos(alpha*pi()/180)
    friction; alpha; sin(alpha*pi()/180)

Смерови се проверавају са грешком до 15 степени. Сила која не треба да постоји одузима пола поена једне силе.';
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
$string['lab_measurefirst'] = 'Прво мери: табела мерења је празна.';
$string['lab_result'] = 'Резултат твојих исправних мерења: {$a}.';
$string['lab_summary'] = 'Мерења: {$a->rows}; резултат: {$a->answer}';
$string['lab_table'] = 'Вежба попуњава табелу док мериш; можеш и да налепиш табелу копирану из ње.';
$string['lab_tablesummary'] = 'Табела мерења (редова: {$a})';
$string['lab_valid'] = 'Исправна мерења: {$a->valid} од {$a->total} (вежба тражи најмање {$a->min}).';
$string['labresult_lab-energy-pendulum'] = 'Твој резултат: средња вредност Ek / Ep =';
$string['labresult_lab-g-pendulum'] = 'Твој резултат: g =';
$string['labresult_lab-laser-divergence'] = 'Твој резултат: дивергенција θ =';
$string['labresult_lab-mixing-water'] = 'Твој резултат: средња вредност Tmix − Tcalc =';
$string['labresult_lab-ohm'] = 'Твој резултат: R =';
$string['labresult_lab-reaction-time'] = 'Твој резултат: средње време реакције =';
$string['labresult_lab-salt-freezing'] = 'Твој резултат: нагиб T у зависности од соли, у °C·kg/g =';
$string['labresult_lab-tangent-galvanometer'] = 'Твој резултат: хоризонтална компонента Земљиног поља Bh =';
$string['labresult_measure-ruler'] = 'Твој резултат: средња дужина =';
$string['labresult_measure-stopwatch'] = 'Твој резултат: средње време пада =';
$string['mode'] = 'Врста';
$string['mode_draw'] = 'Цртање графика';
$string['mode_fbd'] = 'Цртање сила на тело';
$string['mode_help'] = 'Број са јединицом: одговор је број са јединицом, проверава се на серверу.

Лабораторијска вежба: ученик у питању ради једну од лабораторијских вежби PhysLab-а. Сваки ред табеле мерења проверава се према скривеним вредностима покушаја (на пример непознатом отпорнику) и тачности инструмената; резултат мора да се слаже са исправним редовима.

Предвиди, посматрај, објасни: ученик у вежби закључа предвиђање, покрене је и затим бира објашњење. Оцењује се само објашњење; предвиђање се чува уз одговор.';
$string['mode_lab'] = 'Лабораторијска вежба';
$string['mode_numeric'] = 'Број са јединицом';
$string['mode_poe'] = 'Предвиди, посматрај, објасни';
$string['modeheader'] = 'Врста питања';
$string['params'] = 'Параметри';
$string['params_formula'] = 'Ред {$a}: формула не може да се прочита.';
$string['params_help'] = 'Сваки покушај добија своје вредности. Једна дефиниција по реду:

* m = 2 .. 10 step 0.5: вредност од 2 до 10 у корацима од 0.5 (корак 1 ако није наведен);
* mu = {0.1, 0.2, 0.25}: једна од наведених вредности;
* a = 9.81*sin(alpha*pi()/180): формула параметара изнад.

Имена су малим словима (слово, па слова, цифре или _). У тексту питања {m} приказује вредност, а {a:2} је приказује са 2 децимале. Тачан одговор може бити формула параметара.';
$string['params_list'] = 'Ред {$a}: листа су бројеви у витичастим заградама, на пример {0.1, 0.2}.';
$string['params_range'] = 'Ред {$a}: опсег иде навише (од min до max) са позитивним кораком и највише 100000 вредности.';
$string['params_syntax'] = 'Ред {$a}: упиши ime = vrednost, на пример m = 2 .. 10 step 0.5.';
$string['params_toomany'] = 'Највише 30 параметара.';
$string['params_twice'] = 'Ред {$a}: ово име је већ дефинисано.';
$string['params_value'] = 'Нека формула не даје број за неке вредности (дељење нулом, корен негативног броја или име које није дефинисано изнад).';
$string['paramsheader'] = 'Вредности по ученику';
$string['physlabheader'] = 'Одговор';
$string['pleaseenteranswer'] = 'Упиши одговор.';
$string['pluginname'] = 'PhysLab';
$string['pluginname_help'] = 'Питање из физике које се проверава на серверу. Број са јединицом: прихвата се свака јединица исте врсте и претвара се, 72 км/х је исто што и 20 м/с; сваки покушај може да добије своје вредности и график за читање. Лабораторијска вежба: ученик мери у вежби PhysLab-а; проверавају се мерења и резултат. Предвиди, посматрај, објасни: ученик предвиђа и посматра у вежби и бира објашњење.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'Додавање PhysLab питања';
$string['pluginnameediting'] = 'Уређивање PhysLab питања';
$string['pluginnamesummary'] = 'Питање из физике које се проверава на серверу: број са јединицом (са сопственим вредностима за сваког ученика и графиком за читање), лабораторијска вежба са мерењима, или предвиди, посматрај, објасни.';
$string['poe_choose'] = 'Изабери објашњење.';
$string['poe_correctis'] = 'Тачно објашњење: {$a}';
$string['poe_explain'] = 'Објасни шта си посматрао: које објашњење је тачно?';
$string['poe_runfirst'] = 'Прво у вежби закључај предвиђање и покрени експеримент.';
$string['poe_summary'] = 'Предвиђање {$a->prediction}; објашњење: {$a->choice}';
$string['poechoices'] = 'Објашњења';
$string['poechoices_help'] = 'Једно објашњење по реду; тачна почињу са *, на пример:

    *На врху само тежина држи колица на кругу, па је тамо v² = g R.
    Колица треба да стигну до врха петље, па је 2 R довољно.

Вежба у питању не приказује своје објашњење.';
$string['preset'] = 'Вежба';
$string['preset_help'] = 'Вежба PhysLab-а приказана испод текста питања, са семеном покушаја: сваки ученик добија своје скривене вредности и шум мерења.';
$string['preset_none'] = 'Ниједна';
$string['preview_answer'] = 'Очекивани одговор';
$string['preview_btn'] = 'Тестирај примерак';
$string['preview_error'] = 'Није могуће израчунати примерак.';
$string['preview_forces'] = 'Очекиване силе';
$string['preview_params'] = 'Извучене вредности';
$string['privacy:metadata'] = 'PhysLab тип питања не чува личне податке осим оних које чува систем питања.';
$string['tableweight'] = 'Део оцене за табелу мерења';
$string['tableweight_help'] = 'Део оцене за мерења: удео исправних редова, мање када има мање редова него што вежба тражи (на пример 6 за Омов закон). Остатак оцене је за резултат. Толеранција резултата је под Одговор.';
$string['tolerance'] = 'Толеранција';
$string['tolerance_help'] = 'Колико одговор сме да одступа од тачног: број у јединици питања (0.1) или проценат тачног одговора (2%). Празно значи тачно, до грешке заокруживања.';
$string['unit'] = 'Јединица';
$string['unit_help'] = 'Јединица тачног одговора, са SI ознакама и префиксима: m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Остави празно за чист број.';
$string['unitfraction'] = 'Тачан број, јединица недостаје или је погрешна';
$string['unitfraction_help'] = 'Део поена за одговор чији је број тачан у јединици питања, али јединица недостаје или мери нешто друго.';

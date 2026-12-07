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
 * Language strings for qtype_physlab, language 'sr_lt'.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['answer'] = 'Tačan odgovor';
$string['answer_help'] = 'Očekivani broj u jedinici ispod, na primer 20 ili 1.6e-19, ili formula parametara, na primer m*g*sin(alpha*pi()/180). Formule koriste decimalnu tačku i funkcije sin, cos, tan (u radijanima), sqrt, ln, log, exp, abs i pi().';
$string['answerwithunit'] = 'Odgovor (broj i jedinica):';
$string['correctansweris'] = 'Tačan odgovor je: {$a}';
$string['error_answer'] = 'Upiši samo broj (9.81 ili 1.6e-19) ili formulu parametara koja daje broj za sve njihove vrednosti; jedinica ide u svoje polje.';
$string['error_graphpoints'] = 'Upiši po jednu tačku u redu kao "x; y" (brojevi ili formule parametara), najmanje 2 i najviše {$a} tačaka, a x ne sme da opada.';
$string['error_placeholder'] = 'Ove oznake ne imenuju nijedan parametar: {$a}.';
$string['error_tolerance'] = 'Upiši toleranciju kao broj (u jedinici pitanja) ili kao procenat, na primer 0.1 ili 2%.';
$string['error_unit'] = 'Ova jedinica nije poznata. Koristi SI oznake kao m/s, m/s^2, kJ/(kg*K), °C ili kWh.';
$string['feedback_number'] = 'Broj je tačan, ali jedinica nedostaje ili nije dobra.';
$string['feedback_unit'] = 'Proveri jedinicu: tvoj odgovor meri nešto drugo ili jedinica nedostaje.';
$string['feedback_unparsed'] = 'Odgovor ne može da se pročita. Upiši broj i jedinicu, na primer 20 m/s ili 1,6·10^-19 C.';
$string['graphheader'] = 'Grafik za čitanje';
$string['graphpoints'] = 'Tačke grafika';
$string['graphpoints_help'] = 'Ostavi prazno ako nema grafika. Inače po jedna tačka u redu kao "x; y"; tačke se spajaju pravim linijama, na primer v-t grafik:

    0; 0
    2; v
    6; v
    8; 0

x i y mogu biti formule parametara. Grafik se crta na serveru sa vrednostima pokušaja, ispod teksta pitanja.';
$string['graphxlabel'] = 'Natpis ose x';
$string['graphxlabel_help'] = 'Naziv i jedinica svake ose, na primer "t (s)" i "v (m/s)". Mogu se koristiti oznake kao {m}.';
$string['graphylabel'] = 'Natpis ose y';
$string['params'] = 'Parametri';
$string['params_formula'] = 'Red {$a}: formula ne može da se pročita.';
$string['params_help'] = 'Svaki pokušaj dobija svoje vrednosti. Jedna definicija po redu:

* m = 2 .. 10 step 0.5: vrednost od 2 do 10 u koracima od 0.5 (korak 1 ako nije naveden);
* mu = {0.1, 0.2, 0.25}: jedna od navedenih vrednosti;
* a = 9.81*sin(alpha*pi()/180): formula parametara iznad.

Imena su malim slovima (slovo, pa slova, cifre ili _). U tekstu pitanja {m} prikazuje vrednost, a {a:2} je prikazuje sa 2 decimale. Tačan odgovor može biti formula parametara.';
$string['params_list'] = 'Red {$a}: lista su brojevi u vitičastim zagradama, na primer {0.1, 0.2}.';
$string['params_range'] = 'Red {$a}: opseg ide naviše (od min do max) sa pozitivnim korakom i najviše 100000 vrednosti.';
$string['params_syntax'] = 'Red {$a}: upiši ime = vrednost, na primer m = 2 .. 10 step 0.5.';
$string['params_toomany'] = 'Najviše 30 parametara.';
$string['params_twice'] = 'Red {$a}: ovo ime je već definisano.';
$string['params_value'] = 'Neka formula ne daje broj za neke vrednosti (deljenje nulom, koren negativnog broja ili ime koje nije definisano iznad).';
$string['paramsheader'] = 'Vrednosti po učeniku';
$string['physlabheader'] = 'Odgovor';
$string['pleaseenteranswer'] = 'Upiši odgovor.';
$string['pluginname'] = 'PhysLab';
$string['pluginname_help'] = 'Učenik odgovara brojem i jedinicom. Prihvata se svaka jedinica iste vrste i pretvara se na serveru: 72 km/h je isto što i 20 m/s. Svaki pokušaj može da dobije svoje vrednosti parametara i grafik za čitanje. PhysLab vežba može da se ubaci u tekst pitanja PhysLab dugmetom u editoru.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'Dodavanje PhysLab pitanja';
$string['pluginnameediting'] = 'Uređivanje PhysLab pitanja';
$string['pluginnamesummary'] = 'Pitanje iz fizike na koje se odgovara brojem i jedinicom, sa sopstvenim vrednostima za svakog učenika i grafikom za čitanje po izboru; pretvara se i proverava na serveru.';
$string['privacy:metadata'] = 'PhysLab tip pitanja ne čuva lične podatke osim onih koje čuva sistem pitanja.';
$string['tolerance'] = 'Tolerancija';
$string['tolerance_help'] = 'Koliko odgovor sme da odstupa od tačnog: broj u jedinici pitanja (0.1) ili procenat tačnog odgovora (2%). Prazno znači tačno, do greške zaokruživanja.';
$string['unit'] = 'Jedinica';
$string['unit_help'] = 'Jedinica tačnog odgovora, sa SI oznakama i prefiksima: m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Ostavi prazno za čist broj.';
$string['unitfraction'] = 'Tačan broj, jedinica nedostaje ili je pogrešna';
$string['unitfraction_help'] = 'Deo poena za odgovor čiji je broj tačan u jedinici pitanja, ali jedinica nedostaje ili meri nešto drugo.';

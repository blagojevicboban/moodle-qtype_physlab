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
$string['answer_help'] = 'Očekivani broj, u jedinici ispod, na primer 20 ili 1.6e-19. Decimalni zarez je dozvoljen.';
$string['answerwithunit'] = 'Odgovor (broj i jedinica):';
$string['correctansweris'] = 'Tačan odgovor je: {$a}';
$string['error_answer'] = 'Upiši samo broj, na primer 9.81 ili 1.6e-19; jedinica ide u svoje polje.';
$string['error_tolerance'] = 'Upiši toleranciju kao broj (u jedinici pitanja) ili kao procenat, na primer 0.1 ili 2%.';
$string['error_unit'] = 'Ova jedinica nije poznata. Koristi SI oznake kao m/s, m/s^2, kJ/(kg*K), °C ili kWh.';
$string['feedback_unit'] = 'Proveri jedinicu: tvoj odgovor meri nešto drugo ili jedinica nedostaje.';
$string['feedback_unparsed'] = 'Odgovor ne može da se pročita. Upiši broj i jedinicu, na primer 20 m/s ili 1,6·10^-19 C.';
$string['physlabheader'] = 'Odgovor';
$string['pleaseenteranswer'] = 'Upiši odgovor.';
$string['pluginname'] = 'PhysLab';
$string['pluginname_help'] = 'Učenik odgovara brojem i jedinicom. Prihvata se svaka jedinica iste vrste i pretvara se na serveru: 72 km/h je isto što i 20 m/s. PhysLab vežba može da se ubaci u tekst pitanja PhysLab dugmetom u editoru.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'Dodavanje PhysLab pitanja';
$string['pluginnameediting'] = 'Uređivanje PhysLab pitanja';
$string['pluginnamesummary'] = 'Pitanje iz fizike na koje se odgovara brojem i jedinicom; pretvara se i proverava na serveru.';
$string['privacy:metadata'] = 'PhysLab tip pitanja ne čuva lične podatke osim onih koje čuva sistem pitanja.';
$string['tolerance'] = 'Tolerancija';
$string['tolerance_help'] = 'Koliko odgovor sme da odstupa od tačnog: broj u jedinici pitanja (0.1) ili procenat tačnog odgovora (2%). Prazno znači tačno, do greške zaokruživanja.';
$string['unit'] = 'Jedinica';
$string['unit_help'] = 'Jedinica tačnog odgovora, sa SI oznakama i prefiksima: m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Ostavi prazno za čist broj.';

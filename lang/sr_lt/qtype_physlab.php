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

$string['aihints'] = 'Lab Tutor nagoveštaji';
$string['aihints_desc'] = 'Dozvoli učenicima da traže postepene nagoveštaje od Lab Tutora na ovom pitanju';
$string['aihints_help'] = 'Kada je uključeno i opcioni plugin Lab Tutor (local_labtutor) je aktivan na sajtu, učenici mogu tražiti postepene nagoveštaje bez gotovog rešenja.';
$string['answer'] = 'Tačan odgovor';
$string['answer_help'] = 'Očekivani broj u jedinici ispod, na primer 20 ili 1.6e-19, ili formula parametara, na primer m*g*sin(alpha*pi()/180). Formule koriste decimalnu tačku i funkcije sin, cos, tan (u radijanima), sqrt, ln, log, exp, abs i pi().';
$string['answerwithunit'] = 'Odgovor (broj i jedinica):';
$string['correctansweris'] = 'Tačan odgovor je: {$a}';
$string['draw_aria'] = 'Površina za crtanje';
$string['draw_clear'] = 'Obriši sve';
$string['draw_correctis'] = 'Očekivani grafik:';
$string['draw_feedback'] = 'Tvoj grafik se poklapa sa očekivanim na {$a->hit} od {$a->total} mesta.';
$string['draw_hint'] = 'Klikni u dijagram da postaviš tačku, prevuci tačku da je pomeriš, dvaput klikni tačku da je ukloniš. Tačke se spajaju pravim linijama.';
$string['draw_summary'] = 'Grafik od {$a} tačaka';
$string['draw_text'] = 'Crtež kao tekst';
$string['draw_undo'] = 'Poništi';
$string['error_answer'] = 'Upiši samo broj (9.81 ili 1.6e-19) ili formulu parametara koja daje broj za sve njihove vrednosti; jedinica ide u svoje polje.';
$string['error_draw_broken'] = 'Očekivani grafik ovog pitanja ne može da se izračuna.';
$string['error_draw_empty'] = 'Nacrtaj grafik: klikni u dijagram i postavi bar dve tačke.';
$string['error_fbd_broken'] = 'Očekivane sile ovog pitanja ne mogu da se izračunaju.';
$string['error_fbd_empty'] = 'Nacrtaj bar jednu silu.';
$string['error_forces'] = 'Upiši sile po jednu u redu kao "vrsta; ugao" ili "vrsta; ugao; veličina", sa poznatom vrstom i formulama koje rade za svaku vrednost parametara; nagib kose ravni mora biti od 0 do 85.';
$string['error_graphpoints'] = 'Upiši po jednu tačku u redu kao "x; y" (brojevi ili formule parametara), najmanje 2 i najviše {$a} tačaka, a x ne sme da opada.';
$string['error_placeholder'] = 'Ove oznake ne imenuju nijedan parametar: {$a}.';
$string['error_poechoices'] = 'Upiši najmanje dva objašnjenja, jedno po redu, i označi tačna sa *.';
$string['error_preset_lab'] = 'Izaberi jednu od laboratorijskih vežbi.';
$string['error_preset_poe'] = 'Izaberi vežbu sa predviđanjem.';
$string['error_tolerance'] = 'Upiši toleranciju kao broj (u jedinici pitanja) ili kao procenat, na primer 0.1 ili 2%.';
$string['error_tolerance_offset'] = 'Za temperaturu u °C koristi apsolutnu toleranciju, na primer 0.3.';
$string['error_unit'] = 'Ova jedinica nije poznata. Koristi SI oznake kao m/s, m/s^2, kJ/(kg*K), °C ili kWh.';
$string['fbd_body'] = 'telo';
$string['fbd_correctis'] = 'Očekivane sile: {$a}';
$string['fbd_feedback'] = 'Tačnih sila: {$a->right} od {$a->total}; sila koje ne treba da postoje: {$a->extra}.';
$string['fbd_hint'] = 'Izaberi vrstu sile, pa prevuci od sredine tela u smeru sile. Duža strelica je veća sila.';
$string['fbd_kind'] = 'Vrsta sile';
$string['fbd_remove'] = 'Ukloni';
$string['fbd_summary'] = 'Sile: {$a}';
$string['feedback_number'] = 'Broj je tačan, ali jedinica nedostaje ili nije dobra.';
$string['feedback_unit'] = 'Proveri jedinicu: tvoj odgovor meri nešto drugo ili jedinica nedostaje.';
$string['feedback_unparsed'] = 'Odgovor ne može da se pročita. Upiši broj i jedinicu, na primer 20 m/s ili 1,6·10^-19 C.';
$string['force_applied'] = 'spoljašnja sila';
$string['force_buoyancy'] = 'sila potiska';
$string['force_drag'] = 'otpor sredine';
$string['force_electric'] = 'električna sila';
$string['force_friction'] = 'trenje';
$string['force_magnetic'] = 'magnetna sila';
$string['force_normal'] = 'normalna sila';
$string['force_spring'] = 'elastična sila';
$string['force_tension'] = 'sila zatezanja';
$string['force_weight'] = 'težina';
$string['forces'] = 'Očekivane sile';
$string['forces_help'] = 'Jedna sila po redu u obliku "vrsta; ugao; veličina". Vrsta je jedna od: weight, normal, friction, applied, tension, buoyancy, drag, spring, electric ili magnetic. Ugao je u stepenima od x ose, suprotno kazaljci sata (0 udesno, 90 gore, 270 dole), broj ili formula parametara. Veličina je neobavezna: broj ili formula, i ako je zadata, upoređuju se dužine strelica sa njom (najduža sila je 1). Red "scene; flat" crta podlogu ispod tela, "scene; incline; alpha" kosu ravan nagiba alpha u stepenima (0 do 85). Na primer telo na kosoj ravni:

    scene; incline; alpha
    weight; 270; 1
    normal; 90 + alpha; cos(alpha*pi()/180)
    friction; alpha; sin(alpha*pi()/180)

Smerovi se proveravaju sa greškom do 15 stepeni. Sila koja ne treba da postoji oduzima pola poena jedne sile.';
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
$string['lab_measurefirst'] = 'Prvo meri: tabela merenja je prazna.';
$string['lab_result'] = 'Rezultat tvojih ispravnih merenja: {$a}.';
$string['lab_summary'] = 'Merenja: {$a->rows}; rezultat: {$a->answer}';
$string['lab_table'] = 'Vežba popunjava tabelu dok meriš; možeš i da nalepiš tabelu kopiranu iz nje.';
$string['lab_tablesummary'] = 'Tabela merenja (redova: {$a})';
$string['lab_valid'] = 'Ispravna merenja: {$a->valid} od {$a->total} (vežba traži najmanje {$a->min}).';
$string['labresult_lab-energy-pendulum'] = 'Tvoj rezultat: srednja vrednost Ek / Ep =';
$string['labresult_lab-g-pendulum'] = 'Tvoj rezultat: g =';
$string['labresult_lab-laser-divergence'] = 'Tvoj rezultat: divergencija θ =';
$string['labresult_lab-mixing-water'] = 'Tvoj rezultat: srednja vrednost Tmix − Tcalc =';
$string['labresult_lab-ohm'] = 'Tvoj rezultat: R =';
$string['labresult_lab-reaction-time'] = 'Tvoj rezultat: srednje vreme reakcije =';
$string['labresult_lab-salt-freezing'] = 'Tvoj rezultat: nagib T u zavisnosti od soli, u °C·kg/g =';
$string['labresult_lab-tangent-galvanometer'] = 'Tvoj rezultat: horizontalna komponenta Zemljinog polja Bh =';
$string['labresult_measure-ruler'] = 'Tvoj rezultat: srednja dužina =';
$string['labresult_measure-stopwatch'] = 'Tvoj rezultat: srednje vreme pada =';
$string['mode'] = 'Vrsta';
$string['mode_draw'] = 'Crtanje grafika';
$string['mode_fbd'] = 'Crtanje sila na telo';
$string['mode_help'] = 'Broj sa jedinicom: odgovor je broj sa jedinicom, proverava se na serveru.

Laboratorijska vežba: učenik u pitanju radi jednu od laboratorijskih vežbi PhysLab-a. Svaki red tabele merenja proverava se prema skrivenim vrednostima pokušaja (na primer nepoznatom otporniku) i tačnosti instrumenata; rezultat mora da se slaže sa ispravnim redovima.

Predvidi, posmatraj, objasni: učenik u vežbi zaključa predviđanje, pokrene je i zatim bira objašnjenje. Ocenjuje se samo objašnjenje; predviđanje se čuva uz odgovor.';
$string['mode_lab'] = 'Laboratorijska vežba';
$string['mode_numeric'] = 'Broj sa jedinicom';
$string['mode_poe'] = 'Predvidi, posmatraj, objasni';
$string['modeheader'] = 'Vrsta pitanja';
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
$string['pluginname_help'] = 'Pitanje iz fizike koje se proverava na serveru. Broj sa jedinicom: prihvata se svaka jedinica iste vrste i pretvara se, 72 km/h je isto što i 20 m/s; svaki pokušaj može da dobije svoje vrednosti i grafik za čitanje. Laboratorijska vežba: učenik meri u vežbi PhysLab-a; proveravaju se merenja i rezultat. Predvidi, posmatraj, objasni: učenik predviđa i posmatra u vežbi i bira objašnjenje.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'Dodavanje PhysLab pitanja';
$string['pluginnameediting'] = 'Uređivanje PhysLab pitanja';
$string['pluginnamesummary'] = 'Pitanje iz fizike koje se proverava na serveru: broj sa jedinicom (sa sopstvenim vrednostima za svakog učenika i grafikom za čitanje), laboratorijska vežba sa merenjima, ili predvidi, posmatraj, objasni.';
$string['poe_choose'] = 'Izaberi objašnjenje.';
$string['poe_correctis'] = 'Tačno objašnjenje: {$a}';
$string['poe_explain'] = 'Objasni šta si posmatrao: koje objašnjenje je tačno?';
$string['poe_runfirst'] = 'Prvo u vežbi zaključaj predviđanje i pokreni eksperiment.';
$string['poe_summary'] = 'Predviđanje {$a->prediction}; objašnjenje: {$a->choice}';
$string['poechoices'] = 'Objašnjenja';
$string['poechoices_help'] = 'Jedno objašnjenje po redu; tačna počinju sa *, na primer:

    *Na vrhu samo težina drži kolica na krugu, pa je tamo v² = g R.
    Kolica treba da stignu do vrha petlje, pa je 2 R dovoljno.

Vežba u pitanju ne prikazuje svoje objašnjenje.';
$string['preset'] = 'Vežba';
$string['preset_help'] = 'Vežba PhysLab-a prikazana ispod teksta pitanja, sa semenom pokušaja: svaki učenik dobija svoje skrivene vrednosti i šum merenja.';
$string['preset_none'] = 'Nijedna';
$string['preview_answer'] = 'Očekivani odgovor';
$string['preview_btn'] = 'Testiraj primerak';
$string['preview_error'] = 'Nije moguće izračunati primerak.';
$string['preview_forces'] = 'Očekivane sile';
$string['preview_params'] = 'Izvučene vrednosti';
$string['privacy:metadata'] = 'PhysLab tip pitanja ne čuva lične podatke osim onih koje čuva sistem pitanja.';
$string['tableweight'] = 'Deo ocene za tabelu merenja';
$string['tableweight_help'] = 'Deo ocene za merenja: udeo ispravnih redova, manje kada ima manje redova nego što vežba traži (na primer 6 za Omov zakon). Ostatak ocene je za rezultat. Tolerancija rezultata je pod Odgovor.';
$string['tolerance'] = 'Tolerancija';
$string['tolerance_help'] = 'Koliko odgovor sme da odstupa od tačnog: broj u jedinici pitanja (0.1) ili procenat tačnog odgovora (2%). Prazno znači tačno, do greške zaokruživanja.';
$string['unit'] = 'Jedinica';
$string['unit_help'] = 'Jedinica tačnog odgovora, sa SI oznakama i prefiksima: m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Ostavi prazno za čist broj.';
$string['unitfraction'] = 'Tačan broj, jedinica nedostaje ili je pogrešna';
$string['unitfraction_help'] = 'Deo poena za odgovor čiji je broj tačan u jedinici pitanja, ali jedinica nedostaje ili meri nešto drugo.';

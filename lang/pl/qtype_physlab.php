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
 * Strings for component 'qtype_physlab', language 'pl'.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Wskazówki Lab Tutor';
$string['aihints_desc'] = 'Pozwól studentom prosić Lab Tutor o stopniowe wskazówki w tym pytaniu';
$string['aihints_help'] = 'Po włączeniu i gdy opcjonalna wtyczka Lab Tutor (local_labtutor) jest aktywna w witrynie, studenci mogą prosić o stopniowe wskazówki bez oglądania rozwiązania.';
$string['answer'] = 'Poprawna odpowiedź';
$string['answer_help'] = 'Oczekiwana liczba w jednostce poniżej, np. 20 lub 1.6e-19, albo wzór z parametrów, np. m*g*sin(alpha*pi()/180). Wzory używają kropki dziesiętnej oraz funkcji sin, cos, tan (w radianach), sqrt, ln, log, exp, abs i pi().';
$string['answerwithunit'] = 'Odpowiedź (liczba i jednostka):';
$string['correctansweris'] = 'Poprawna odpowiedź to: {$a}';
$string['draw_aria'] = 'Obszar rysowania';
$string['draw_clear'] = 'Wyczyść';
$string['draw_correctis'] = 'Oczekiwany wykres:';
$string['draw_feedback'] = 'Twój wykres zgadza się z oczekiwanym w {$a->hit} z {$a->total} punktów.';
$string['draw_hint'] = 'Kliknij na wykresie, aby postawić punkt, przeciągnij punkt, aby go przesunąć, kliknij dwukrotnie, aby go usunąć. Punkty są łączone odcinkami prostymi.';
$string['draw_summary'] = 'Wykres z {$a} punktów';
$string['draw_text'] = 'Rysunek jako tekst';
$string['draw_undo'] = 'Cofnij';
$string['error_answer'] = 'Wpisz odpowiedź wyłącznie jako liczbę (9.81 lub 1.6e-19) albo wzór z parametrów dający liczbę dla wszystkich ich wartości; jednostkę wpisz w osobnym polu.';
$string['error_draw_broken'] = 'Nie można obliczyć oczekiwanego wykresu dla tego pytania.';
$string['error_draw_empty'] = 'Narysuj wykres: kliknij na wykresie, aby umieścić co najmniej dwa punkty.';
$string['error_fbd_broken'] = 'Nie można obliczyć oczekiwanych sił dla tego pytania.';
$string['error_fbd_empty'] = 'Narysuj co najmniej jedną siłę.';
$string['error_forces'] = 'Wpisz siły po jednej w wierszu jako "rodzaj; kąt" lub "rodzaj; kąt; wartość" ze znanym rodzajem i wzorami działającymi dla każdej wartości parametrów; kąt równi musi mieścić się w zakresie 0–85.';
$string['error_graphpoints'] = 'Wpisz jeden punkt w wierszu jako "x; y" (liczby lub wzory parametrów), co najmniej 2 i co najwyżej {$a} punktów, bez cofania się x.';
$string['error_placeholder'] = 'Te symbole zastępcze nie odpowiadają żadnemu parametrowi: {$a}.';
$string['error_poechoices'] = 'Wpisz co najmniej dwa wyjaśnienia, po jednym w wierszu, i oznacz poprawne gwiazdką *.';
$string['error_preset_lab'] = 'Wybierz jedno z ćwiczeń laboratoryjnych.';
$string['error_preset_poe'] = 'Wybierz ćwiczenie z przewidywaniem.';
$string['error_tolerance'] = 'Wpisz tolerancję jako liczbę (w jednostce pytania) lub procent, np. 0.1 lub 2%.';
$string['error_tolerance_offset'] = 'Dla temperatury w °C użyj tolerancji bezwzględnej, np. 0.3.';
$string['error_unit'] = 'Ta jednostka nie jest znana. Użyj symboli SI, takich jak m/s, m/s^2, kJ/(kg*K), °C lub kWh.';
$string['fbd_body'] = 'ciało';
$string['fbd_correctis'] = 'Oczekiwane siły: {$a}';
$string['fbd_feedback'] = 'Poprawne siły: {$a->right} z {$a->total}; nadmiarowe siły: {$a->extra}.';
$string['fbd_hint'] = 'Wybierz rodzaj siły, a następnie przeciągnij ze środka ciała w kierunku działania siły. Dłuższa strzałka oznacza większą siłę.';
$string['fbd_kind'] = 'Rodzaj siły';
$string['fbd_remove'] = 'Usuń';
$string['fbd_summary'] = 'Siły: {$a}';
$string['feedback_number'] = 'Liczba jest poprawna, ale brakuje jednostki lub jest ona błędna.';
$string['feedback_unit'] = 'Sprawdź jednostkę: Twoja odpowiedź mierzy inną wielkość lub brakuje jednostki.';
$string['feedback_unparsed'] = 'Nie udało się odczytać odpowiedzi. Wpisz liczbę i jednostkę, np. 20 m/s lub 1,6·10^-19 C.';
$string['force_applied'] = 'siła przyłożona';
$string['force_buoyancy'] = 'siła wyporu';
$string['force_drag'] = 'opór ośrodka';
$string['force_electric'] = 'siła elektryczna';
$string['force_friction'] = 'tarcie';
$string['force_magnetic'] = 'siła magnetyczna';
$string['force_normal'] = 'siła reakcji podłoża';
$string['force_spring'] = 'siła sprężystości';
$string['force_tension'] = 'naciąg';
$string['force_weight'] = 'ciężar';
$string['forces'] = 'Oczekiwane siły';
$string['forces_help'] = 'Jedna siła w wierszu jako "rodzaj; kąt; wielkość". Rodzaj to weight, normal, friction, applied, tension, buoyancy, drag, spring, electric lub magnetic. Kąt podaje się w stopniach od osi x przeciwnie do ruchu wskazówek zegara (0 w prawo, 90 w górę, 270 w dół) jako liczbę lub wzór. Wielkość jest opcjonalna (liczba lub wzór); jeśli podana, porównywane są długości strzałek (najdłuższa = 1). Wiersz "scene; flat" rysuje podłoże, "scene; incline; alpha" równię o kącie alpha w stopniach (0–85). Przykład klocka na równi:

    scene; incline; alpha
    weight; 270; 1
    normal; 90 + alpha; cos(alpha*pi()/180)
    friction; alpha; sin(alpha*pi()/180)

Kierunki są sprawdzane z tolerancją 15 stopni. Nadmiarowa siła odejmuje połowę punktu za jedną siłę.';
$string['graphheader'] = 'Wykres do odczytu';
$string['graphpoints'] = 'Punkty wykresu';
$string['graphpoints_help'] = 'Pozostaw puste, aby nie wyświetlać wykresu. W przeciwnym razie jeden punkt w wierszu jako "x; y"; punkty są łączone odcinkami prostymi, np. wykres v-t:

    0; 0
    2; v
    6; v
    8; 0

x i y mogą być wzorami parametrów. Wykres jest rysowany na serwerze dla wartości danego podejścia, pod treścią pytania.';
$string['graphxlabel'] = 'Etykieta osi x';
$string['graphxlabel_help'] = 'Nazwa i jednostka każdej osi, np. "t (s)" oraz "v (m/s)". Można używać symboli zastępczych, takich jak {m}.';
$string['graphylabel'] = 'Etykieta osi y';
$string['lab_measurefirst'] = 'Najpierw wykonaj pomiary: tabela pomiarów jest pusta.';
$string['lab_result'] = 'Wynik Twoich poprawnych pomiarów: {$a}.';
$string['lab_summary'] = '{$a->rows} pomiarów; wynik: {$a->answer}';
$string['lab_table'] = 'Ćwiczenie uzupełnia tabelę podczas pomiarów; możesz też wkleić skopiowaną z niego tabelę.';
$string['lab_tablesummary'] = 'Tabela pomiarów ({$a} wierszy)';
$string['lab_valid'] = 'Poprawne pomiary: {$a->valid} z {$a->total} (ćwiczenie wymaga co najmniej {$a->min}).';
$string['labresult_lab-energy-pendulum'] = 'Twój wynik: średnia Ek / Ep =';
$string['labresult_lab-g-pendulum'] = 'Twój wynik: g =';
$string['labresult_lab-laser-divergence'] = 'Twój wynik: rozbieżność θ =';
$string['labresult_lab-mixing-water'] = 'Twój wynik: średnia Tmix − Tcalc =';
$string['labresult_lab-ohm'] = 'Twój wynik: R =';
$string['labresult_lab-reaction-time'] = 'Twój wynik: średni czas reakcji =';
$string['labresult_lab-salt-freezing'] = 'Twój wynik: nachylenie T względem soli, w °C·kg/g =';
$string['labresult_lab-tangent-galvanometer'] = 'Twój wynik: składowa pozioma pola Ziemi Bh =';
$string['labresult_measure-ruler'] = 'Twój wynik: średnia długość =';
$string['labresult_measure-stopwatch'] = 'Twój wynik: średni czas spadku =';
$string['mode'] = 'Rodzaj';
$string['mode_draw'] = 'Narysuj wykres';
$string['mode_fbd'] = 'Narysuj siły działające na ciało';
$string['mode_help'] = 'Liczba z jednostką: odpowiedź to liczba z jednostką sprawdzana na serwerze.

Ćwiczenie laboratoryjne: student wykonuje w pytaniu jedno z ćwiczeń laboratoryjnych PhysLab. Każdy wiersz tabeli pomiarów jest sprawdzany względem ukrytych wartości podejścia (np. nieznanego rezystora) i dokładności przyrządów; wynik musi zgadzać się z poprawnymi wierszami.

Przewiduj, obserwuj, wyjaśnij: student blokuje przewidywanie w ćwiczeniu, uruchamia je, a następnie wybiera wyjaśnienie. Oceniane jest tylko wyjaśnienie; przewidywanie zostaje zapisane wraz z odpowiedzią.';
$string['mode_lab'] = 'Ćwiczenie laboratoryjne';
$string['mode_numeric'] = 'Liczba z jednostką';
$string['mode_poe'] = 'Przewiduj, obserwuj, wyjaśnij';
$string['modeheader'] = 'Rodzaj pytania';
$string['params'] = 'Parametry';
$string['params_formula'] = 'Wiersz {$a}: nie można odczytać wzoru.';
$string['params_help'] = 'Każde podejście otrzymuje własne wartości. Jedna definicja w wierszu:

* m = 2 .. 10 step 0.5: wartość od 2 do 10 z krokiem 0.5 (domyślnie krok 1);
* mu = {0.1, 0.2, 0.25}: jedna z wymienionych wartości;
* a = 9.81*sin(alpha*pi()/180): wzór z powyższych parametrów.

Nazwy pisane są małymi literami (litera, potem litery, cyfry lub _). W treści pytania {m} wyświetla wartość, a {a:2} wyświetla ją z 2 miejscami po przecinku. Poprawna odpowiedź może być wzorem parametrów.';
$string['params_list'] = 'Wiersz {$a}: lista to liczby w nawiasach klamrowych, np. {0.1, 0.2}.';
$string['params_range'] = 'Wiersz {$a}: zakres musi rosnąć (od min do max) z dodatnim krokiem i co najwyżej 100000 wartościami.';
$string['params_syntax'] = 'Wiersz {$a}: wpisz nazwa = wartość, np. m = 2 .. 10 step 0.5.';
$string['params_toomany'] = 'Co najwyżej 30 parametrów.';
$string['params_twice'] = 'Wiersz {$a}: ta nazwa jest już zdefiniowana.';
$string['params_value'] = 'Wzór nie zwraca liczby dla pewnych wartości (dzielenie przez zero, pierwiastek z liczby ujemnej lub nazwa niezdefiniowana powyżej).';
$string['paramsheader'] = 'Wartości indywidualne dla studenta';
$string['physlabheader'] = 'Odpowiedź';
$string['pleaseenteranswer'] = 'Wpisz odpowiedź.';
$string['pluginname'] = 'PhysLab';
$string['pluginname_help'] = 'Pytanie z fizyki sprawdzane na serwerze. Liczba z jednostką: akceptowana i przeliczana jest każda jednostka tego samego rodzaju (72 km/h to tyle samo co 20 m/s); każde podejście może mieć własne wartości i wykres do odczytu. Ćwiczenie laboratoryjne: student wykonuje pomiary w ćwiczeniu PhysLab; sprawdzane są pomiary i wynik. Przewiduj, obserwuj, wyjaśnij: student przewiduje, obserwuje i wybiera wyjaśnienie.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'Dodawanie pytania PhysLab';
$string['pluginnameediting'] = 'Edycja pytania PhysLab';
$string['pluginnamesummary'] = 'Pytanie z fizyki sprawdzane na serwerze: liczba z jednostką (z własnymi wartościami dla studenta i wykresem do odczytu), ćwiczenie laboratoryjne z pomiarami lub przewiduj, obserwuj, wyjaśnij.';
$string['poe_choose'] = 'Wybierz wyjaśnienie.';
$string['poe_correctis'] = 'Poprawne wyjaśnienie: {$a}';
$string['poe_explain'] = 'Wyjaśnij, co zaobserwowałeś: które wyjaśnienie jest poprawne?';
$string['poe_runfirst'] = 'Najpierw zablokuj swoje przewidywanie w ćwiczeniu i uruchom eksperyment.';
$string['poe_summary'] = 'Przewidywanie {$a->prediction}; wyjaśnienie: {$a->choice}';
$string['poechoices'] = 'Wyjaśnienia';
$string['poechoices_help'] = 'Jedno wyjaśnienie w wierszu; poprawne zaczynają się od *, na przykład:

    *Na szczycie sam ciężar utrzymuje wózek na okręgu, więc v² = g R.
    Wózek musi tylko dotrzeć na szczyt pętli, więc 2 R wystarczy.

Ćwiczenie nie pokazuje własnego wyjaśnienia w pytaniu.';
$string['preset'] = 'Ćwiczenie';
$string['preset_help'] = 'Ćwiczenie PhysLab wyświetlane pod treścią pytania z ziarnem podejścia: każdy student otrzymuje własne ukryte wartości i szum pomiarowy.';
$string['preset_none'] = 'Brak';
$string['preview_answer'] = 'Oczekiwana odpowiedź';
$string['preview_btn'] = 'Przetestuj przykład';
$string['preview_error'] = 'Nie udało się obliczyć przykładu.';
$string['preview_forces'] = 'Oczekiwane siły';
$string['preview_params'] = 'Przykładowe wartości';
$string['privacy:metadata'] = 'Typ pytania PhysLab nie przechowuje żadnych danych osobowych poza silnikiem pytań.';
$string['tableweight'] = 'Ocena za tabelę pomiarów';
$string['tableweight_help'] = 'Część oceny za pomiary: udział poprawnych wierszy, pomniejszony, gdy jest mniej wierszy niż wymaga ćwiczenie (np. 6 dla prawa Ohma). Pozostała część oceny dotyczy wyniku. Tolerancja wyniku znajduje się w polu Odpowiedź.';
$string['tolerance'] = 'Tolerancja';
$string['tolerance_help'] = 'Jak bardzo odpowiedź może odbiegać od poprawnej: liczba w jednostce pytania (0.1) lub procent poprawnej odpowiedzi (2%). Puste pole oznacza dokładność do zaokrąglenia.';
$string['unit'] = 'Jednostka';
$string['unit_help'] = 'Jednostka poprawnej odpowiedzi z symbolami i przedrostkami SI: m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Pozostaw puste dla samej liczby.';
$string['unitfraction'] = 'Poprawna liczba, brak lub błędna jednostka';
$string['unitfraction_help'] = 'Część oceny za odpowiedź, której liczba jest poprawna w jednostce pytania, ale brakuje jednostki lub mierzy ona inną wielkość.';

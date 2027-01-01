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
 * Strings for component 'qtype_physlab', language 'de'.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Lab-Tutor-Hinweise';
$string['aihints_desc'] = 'Lernenden erlauben, bei dieser Frage schrittweise Hinweise vom Lab Tutor anzufordern';
$string['aihints_help'] = 'Wenn aktiviert und das optionale Plugin Lab Tutor (local_labtutor) auf der Website aktiv ist, können Lernende schrittweise Hinweise anfordern, ohne die Lösung zu sehen.';
$string['answer'] = 'Richtige Antwort';
$string['answer_help'] = 'Die erwartete Zahl in der unten angegebenen Einheit, z. B. 20 oder 1.6e-19, oder eine Formel aus den Parametern, z. B. m*g*sin(alpha*pi()/180). Formeln verwenden einen Dezimalpunkt und die Funktionen sin, cos, tan (im Bogenmaß), sqrt, ln, log, exp, abs und pi().';
$string['answerwithunit'] = 'Antwort (Zahl und Einheit):';
$string['correctansweris'] = 'Die richtige Antwort ist: {$a}';
$string['draw_aria'] = 'Zeichenfläche';
$string['draw_clear'] = 'Löschen';
$string['draw_correctis'] = 'Der erwartete Graph:';
$string['draw_feedback'] = 'Ihr Graph stimmt an {$a->hit} von {$a->total} Stellen mit dem erwarteten überein.';
$string['draw_hint'] = 'Klicken Sie in das Diagramm, um einen Punkt zu setzen, ziehen Sie einen Punkt zum Verschieben, doppelklicken Sie zum Entfernen. Die Punkte werden durch gerade Linien verbunden.';
$string['draw_summary'] = 'Ein Graph aus {$a} Punkten';
$string['draw_text'] = 'Die Zeichnung als Text';
$string['draw_undo'] = 'Rückgängig';
$string['error_answer'] = 'Schreiben Sie die Antwort nur als Zahl (9.81 oder 1.6e-19) oder als Formel aus den Parametern, die für alle Werte eine Zahl liefert; die Einheit gehört in das eigene Feld.';
$string['error_draw_broken'] = 'Der erwartete Graph dieser Frage kann nicht berechnet werden.';
$string['error_draw_empty'] = 'Zeichnen Sie den Graphen: Klicken Sie in das Diagramm, um mindestens zwei Punkte zu setzen.';
$string['error_fbd_broken'] = 'Die erwarteten Kräfte dieser Frage können nicht berechnet werden.';
$string['error_fbd_empty'] = 'Zeichnen Sie mindestens eine Kraft ein.';
$string['error_forces'] = 'Schreiben Sie eine Kraft pro Zeile als "Art; Winkel" oder "Art; Winkel; Betrag" mit bekannter Art und Formeln, die für alle Parameterwerte funktionieren; der Neigungswinkel muss zwischen 0 und 85 liegen.';
$string['error_graphpoints'] = 'Schreiben Sie einen Punkt pro Zeile als "x; y" (Zahlen oder Parameterformeln), mindestens 2 und höchstens {$a} Punkte, wobei x niemals rückwärts laufen darf.';
$string['error_placeholder'] = 'Diese Platzhalter verweisen auf keinen Parameter: {$a}.';
$string['error_poechoices'] = 'Schreiben Sie mindestens zwei Erklärungen, eine pro Zeile, und markieren Sie die richtigen mit *.';
$string['error_preset_lab'] = 'Wählen Sie eine der Laborübungen aus.';
$string['error_preset_poe'] = 'Wählen Sie eine Übung mit Vorhersage aus.';
$string['error_tolerance'] = 'Geben Sie die Toleranz als Zahl (in der Einheit der Frage) oder als Prozentsatz an, z. B. 0.1 oder 2%.';
$string['error_tolerance_offset'] = 'Verwenden Sie für Temperaturen in °C eine absolute Toleranz, z. B. 0.3.';
$string['error_unit'] = 'Diese Einheit ist unbekannt. Verwenden Sie SI-Symbole wie m/s, m/s^2, kJ/(kg*K), °C oder kWh.';
$string['fbd_body'] = 'Körper';
$string['fbd_correctis'] = 'Die erwarteten Kräfte: {$a}';
$string['fbd_feedback'] = 'Richtige Kräfte: {$a->right} von {$a->total}; überzählige Kräfte: {$a->extra}.';
$string['fbd_hint'] = 'Wählen Sie die Kraftart und ziehen Sie dann aus der Mitte des Körpers in Kraftrichtung. Ein längerer Pfeil bedeutet eine größere Kraft.';
$string['fbd_kind'] = 'Kraftart';
$string['fbd_remove'] = 'Entfernen';
$string['fbd_summary'] = 'Kräfte: {$a}';
$string['feedback_number'] = 'Die Zahl ist richtig, aber die Einheit fehlt oder ist falsch.';
$string['feedback_unit'] = 'Prüfen Sie die Einheit: Ihre Antwort misst etwas anderes oder die Einheit fehlt.';
$string['feedback_unparsed'] = 'Die Antwort konnte nicht gelesen werden. Schreiben Sie eine Zahl und eine Einheit, z. B. 20 m/s oder 1,6·10^-19 C.';
$string['force_applied'] = 'äußere Kraft';
$string['force_buoyancy'] = 'Auftriebskraft';
$string['force_drag'] = 'Strömungswiderstand';
$string['force_electric'] = 'elektrische Kraft';
$string['force_friction'] = 'Reibungskraft';
$string['force_magnetic'] = 'magnetische Kraft';
$string['force_normal'] = 'Normalkraft';
$string['force_spring'] = 'Federkraft';
$string['force_tension'] = 'Seilkraft';
$string['force_weight'] = 'Gewichtskraft';
$string['forces'] = 'Erwartete Kräfte';
$string['forces_help'] = 'Eine Kraft pro Zeile als "Art; Winkel; Größe". Art ist weight, normal, friction, applied, tension, buoyancy, drag, spring, electric oder magnetic. Der Winkel ist in Grad ab der x-Achse gegen den Uhrzeigersinn (0 rechts, 90 oben, 270 unten), als Zahl oder Parameterformel. Die Größe ist optional (Zahl oder Formel); ist sie angegeben, werden die Pfeillängen verglichen (längste Kraft = 1). Eine Zeile "scene; flat" zeichnet den Boden, "scene; incline; alpha" eine schiefe Ebene mit Winkel alpha in Grad (0 bis 85). Beispiel für einen Block auf einer schiefen Ebene:

    scene; incline; alpha
    weight; 270; 1
    normal; 90 + alpha; cos(alpha*pi()/180)
    friction; alpha; sin(alpha*pi()/180)

Richtungen werden innerhalb von 15 Grad geprüft. Eine überzählige Kraft zieht eine halbe Kraftpunktzahl ab.';
$string['graphheader'] = 'Graph zum Ablesen';
$string['graphpoints'] = 'Punkte des Graphen';
$string['graphpoints_help'] = 'Leer lassen für keinen Graphen. Sonst ein Punkt pro Zeile als "x; y"; die Punkte werden durch gerade Linien verbunden, z. B. ein v-t-Diagramm:

    0; 0
    2; v
    6; v
    8; 0

x und y können Formeln der Parameter sein. Der Graph wird auf dem Server mit den Werten des Versuchs unter dem Fragetext gezeichnet.';
$string['graphxlabel'] = 'Beschriftung der x-Achse';
$string['graphxlabel_help'] = 'Name und Einheit jeder Achse, z. B. "t (s)" und "v (m/s)". Platzhalter wie {m} können verwendet werden.';
$string['graphylabel'] = 'Beschriftung der y-Achse';
$string['lab_measurefirst'] = 'Zuerst messen: Die Messtabelle ist leer.';
$string['lab_result'] = 'Das Ergebnis Ihrer gültigen Messungen: {$a}.';
$string['lab_summary'] = '{$a->rows} Messungen; Ergebnis: {$a->answer}';
$string['lab_table'] = 'Die Übung füllt die Tabelle beim Messen aus; Sie können auch eine daraus kopierte Tabelle einfügen.';
$string['lab_tablesummary'] = 'Messtabelle ({$a} Zeilen)';
$string['lab_valid'] = 'Gültige Messungen: {$a->valid} von {$a->total} (die Übung benötigt mindestens {$a->min}).';
$string['labresult_lab-energy-pendulum'] = 'Ihr Ergebnis: Mittelwert von Ek / Ep =';
$string['labresult_lab-g-pendulum'] = 'Ihr Ergebnis: g =';
$string['labresult_lab-laser-divergence'] = 'Ihr Ergebnis: Divergenz θ =';
$string['labresult_lab-mixing-water'] = 'Ihr Ergebnis: Mittelwert von Tmix − Tcalc =';
$string['labresult_lab-ohm'] = 'Ihr Ergebnis: R =';
$string['labresult_lab-reaction-time'] = 'Ihr Ergebnis: mittlere Reaktionszeit =';
$string['labresult_lab-salt-freezing'] = 'Ihr Ergebnis: Steigung von T gegen Salz, in °C·kg/g =';
$string['labresult_lab-tangent-galvanometer'] = 'Ihr Ergebnis: Horizontalkomponente des Erdmagnetfelds Bh =';
$string['labresult_measure-ruler'] = 'Ihr Ergebnis: mittlere Länge =';
$string['labresult_measure-stopwatch'] = 'Ihr Ergebnis: mittlere Fallzeit =';
$string['mode'] = 'Art';
$string['mode_draw'] = 'Graphen zeichnen';
$string['mode_fbd'] = 'Kräfte auf einen Körper zeichnen';
$string['mode_help'] = 'Zahl mit Einheit: Die Antwort ist eine Zahl mit Einheit, die auf dem Server geprüft wird.

Laborübung: Lernende führen eine der Laborübungen von PhysLab direkt in der Frage aus. Jede Zeile der Messtabelle wird gegen die versteckten Werte des Versuchs (z. B. den unbekannten Widerstand) und die Messgenauigkeit geprüft; das Ergebnis muss zu den gültigen Zeilen passen.

Vorhersagen, beobachten, erklären: Lernende legen in der Übung eine Vorhersage fest, führen den Versuch aus und wählen anschließend die Erklärung. Bewertet wird nur die Erklärung; die Vorhersage bleibt in der Antwort gespeichert.';
$string['mode_lab'] = 'Laborübung';
$string['mode_numeric'] = 'Zahl mit Einheit';
$string['mode_poe'] = 'Vorhersagen, beobachten, erklären';
$string['modeheader'] = 'Frageart';
$string['params'] = 'Parameter';
$string['params_formula'] = 'Zeile {$a}: Die Formel kann nicht gelesen werden.';
$string['params_help'] = 'Jeder Versuch erhält eigene Werte. Eine Definition pro Zeile:

* m = 2 .. 10 step 0.5: ein Wert von 2 bis 10 in Schritten von 0.5 (Schritt 1, falls nicht angegeben);
* mu = {0.1, 0.2, 0.25}: einer der aufgeführten Werte;
* a = 9.81*sin(alpha*pi()/180): eine Formel aus den obigen Parametern.

Namen sind kleingeschrieben (Buchstabe, dann Buchstaben, Ziffern oder _). Im Fragetext zeigt {m} den Wert und {a:2} den Wert mit 2 Nachkommastellen. Die richtige Antwort darf eine Formel der Parameter sein.';
$string['params_list'] = 'Zeile {$a}: Eine Liste besteht aus Zahlen in geschweiften Klammern, z. B. {0.1, 0.2}.';
$string['params_range'] = 'Zeile {$a}: Ein Bereich steigt an (von min bis max) mit positivem Schritt und höchstens 100000 Werten.';
$string['params_syntax'] = 'Zeile {$a}: Schreiben Sie Name = Wert, z. B. m = 2 .. 10 step 0.5.';
$string['params_toomany'] = 'Höchstens 30 Parameter.';
$string['params_twice'] = 'Zeile {$a}: Dieser Name ist bereits definiert.';
$string['params_value'] = 'Eine Formel liefert für manche Werte keine Zahl (Division durch Null, Wurzel aus einer negativen Zahl oder ein oben nicht definierter Name).';
$string['paramsheader'] = 'Werte pro Lernendem';
$string['physlabheader'] = 'Antwort';
$string['pleaseenteranswer'] = 'Bitte geben Sie eine Antwort ein.';
$string['pluginname'] = 'PhysLab';
$string['pluginname_help'] = 'Eine serverseitig geprüfte Physikfrage. Zahl mit Einheit: Jede Einheit derselben Art wird akzeptiert und umgerechnet (72 km/h entspricht 20 m/s); jeder Versuch kann eigene Werte und einen Graphen zum Ablesen haben. Laborübung: Lernende messen in einer PhysLab-Übung; Messwerte und Ergebnis werden geprüft. Vorhersagen, beobachten, erklären: Lernende treffen eine Vorhersage, beobachten und wählen die Erklärung.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'PhysLab-Frage hinzufügen';
$string['pluginnameediting'] = 'PhysLab-Frage bearbeiten';
$string['pluginnamesummary'] = 'Eine serverseitig geprüfte Physikfrage: Zahl mit Einheit (mit eigenen Werten pro Person und Graph zum Ablesen), Laborübung mit Messungen oder Vorhersagen, beobachten, erklären.';
$string['poe_choose'] = 'Wählen Sie eine Erklärung.';
$string['poe_correctis'] = 'Die richtige Erklärung: {$a}';
$string['poe_explain'] = 'Erklären Sie Ihre Beobachtung: Welche Erklärung ist richtig?';
$string['poe_runfirst'] = 'Legen Sie zuerst Ihre Vorhersage in der Übung fest und starten Sie das Experiment.';
$string['poe_summary'] = 'Vorhersage {$a->prediction}; Erklärung: {$a->choice}';
$string['poechoices'] = 'Erklärungen';
$string['poechoices_help'] = 'Eine Erklärung pro Zeile; richtige Erklärungen beginnen mit *, zum Beispiel:

    *Oben hält allein die Gewichtskraft den Wagen auf der Kreisbahn, daher gilt dort v² = g R.
    Der Wagen muss nur den höchsten Punkt erreichen, also reicht 2 R.

Die Übung zeigt in der Frage ihre eigene Erklärung nicht an.';
$string['preset'] = 'Übung';
$string['preset_help'] = 'Die unter dem Fragetext angezeigte PhysLab-Übung mit dem Seed des Versuchs: Jede Person erhält eigene versteckte Werte und eigenes Messrauschen.';
$string['preset_none'] = 'Keine';
$string['preview_answer'] = 'Erwartete Antwort';
$string['preview_btn'] = 'Beispiel testen';
$string['preview_error'] = 'Beispiel konnte nicht ausgewertet werden.';
$string['preview_forces'] = 'Erwartete Kräfte';
$string['preview_params'] = 'Beispielwerte';
$string['privacy:metadata'] = 'Der Fragetyp PhysLab speichert über die Frage-Engine hinaus keine personenbezogenen Daten.';
$string['tableweight'] = 'Bewertung für die Messtabelle';
$string['tableweight_help'] = 'Anteil der Bewertung für die Messungen: der Anteil gültiger Zeilen, verringert, wenn weniger Zeilen als erforderlich vorliegen (z. B. 6 beim Ohmschen Gesetz). Der Rest der Bewertung entfällt auf das Ergebnis. Die Toleranz des Ergebnisses steht unter Antwort.';
$string['tolerance'] = 'Toleranz';
$string['tolerance_help'] = 'Wie weit die Antwort von der richtigen abweichen darf: eine Zahl in der Einheit der Frage (0.1) oder ein Prozentsatz der richtigen Antwort (2%). Leer bedeutet exakt bis auf Rundung.';
$string['unit'] = 'Einheit';
$string['unit_help'] = 'Die Einheit der richtigen Antwort mit SI-Symbolen und Präfixen: m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Für eine reine Zahl leer lassen.';
$string['unitfraction'] = 'Richtige Zahl, fehlende oder falsche Einheit';
$string['unitfraction_help'] = 'Teil der Bewertung für eine Antwort, deren Zahl in der Einheit der Frage stimmt, bei der aber die Einheit fehlt oder etwas anderes misst.';

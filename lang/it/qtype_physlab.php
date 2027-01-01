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
 * Strings for component 'qtype_physlab', language 'it'.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Suggerimenti Lab Tutor';
$string['aihints_desc'] = 'Consenti agli studenti di chiedere suggerimenti progressivi a Lab Tutor per questa domanda';
$string['aihints_help'] = 'Quando è attivo e il plugin facoltativo Lab Tutor (local_labtutor) è abilitato sul sito, gli studenti possono chiedere suggerimenti progressivi senza vedere la soluzione.';
$string['answer'] = 'Risposta corretta';
$string['answer_help'] = 'Il numero atteso nell\'unità indicata sotto, ad es. 20 o 1.6e-19, oppure una formula dei parametri, ad es. m*g*sin(alpha*pi()/180). Le formule usano il punto decimale e le funzioni sin, cos, tan (in radianti), sqrt, ln, log, exp, abs e pi().';
$string['answerwithunit'] = 'Risposta (numero e unità):';
$string['correctansweris'] = 'La risposta corretta è: {$a}';
$string['draw_aria'] = 'Area di disegno';
$string['draw_clear'] = 'Cancella';
$string['draw_correctis'] = 'Il grafico atteso:';
$string['draw_feedback'] = 'Il tuo grafico concorda con quello atteso in {$a->hit} punti su {$a->total}.';
$string['draw_hint'] = 'Fai clic nel grafico per inserire un punto, trascinalo per spostarlo, fai doppio clic per rimuoverlo. I punti sono uniti da segmenti rettilinei.';
$string['draw_summary'] = 'Un grafico di {$a} punti';
$string['draw_text'] = 'Il disegno come testo';
$string['draw_undo'] = 'Annulla';
$string['error_answer'] = 'Scrivi la risposta solo come numero (9.81 o 1.6e-19) o come formula dei parametri che dia un numero per tutti i loro valori; l\'unità va nel proprio campo.';
$string['error_draw_broken'] = 'Impossibile calcolare il grafico atteso di questa domanda.';
$string['error_draw_empty'] = 'Disegna il grafico: fai clic nel piano per inserire almeno due punti.';
$string['error_fbd_broken'] = 'Impossibile calcolare le forze attese di questa domanda.';
$string['error_fbd_empty'] = 'Disegna almeno una forza.';
$string['error_forces'] = 'Scrivi una forza per riga come "tipo; angolo" o "tipo; angolo; modulo" con tipo noto e formule valide per tutti i valori dei parametri; l\'angolo del piano inclinato deve essere tra 0 e 85.';
$string['error_graphpoints'] = 'Scrivi un punto per riga come "x; y" (numeri o formule dei parametri), almeno 2 e al massimo {$a} punti, senza che x torni indietro.';
$string['error_placeholder'] = 'Questi segnaposto non corrispondono ad alcun parametro: {$a}.';
$string['error_poechoices'] = 'Scrivi almeno due spiegazioni, una per riga, e contrassegna quelle corrette con *.';
$string['error_preset_lab'] = 'Scegli uno degli esercizi di laboratorio.';
$string['error_preset_poe'] = 'Scegli un esercizio con previsione.';
$string['error_tolerance'] = 'Scrivi la tolleranza come numero (nell\'unità della domanda) o come percentuale, ad es. 0.1 o 2%.';
$string['error_tolerance_offset'] = 'Per una temperatura in °C usa una tolleranza assoluta, ad es. 0.3.';
$string['error_unit'] = 'Questa unità non è riconosciuta. Usa simboli SI come m/s, m/s^2, kJ/(kg*K), °C o kWh.';
$string['fbd_body'] = 'corpo';
$string['fbd_correctis'] = 'Le forze attese: {$a}';
$string['fbd_feedback'] = 'Forze corrette: {$a->right} su {$a->total}; forze che non dovrebbero esserci: {$a->extra}.';
$string['fbd_hint'] = 'Scegli il tipo di forza, poi trascina dal centro del corpo nella direzione della forza. Una freccia più lunga rappresenta una forza maggiore.';
$string['fbd_kind'] = 'Tipo di forza';
$string['fbd_remove'] = 'Rimuovi';
$string['fbd_summary'] = 'Forze: {$a}';
$string['feedback_number'] = 'Il numero è corretto, ma l\'unità manca o è errata.';
$string['feedback_unit'] = 'Controlla l\'unità: la tua risposta misura un\'altra grandezza oppure l\'unità manca.';
$string['feedback_unparsed'] = 'Impossibile leggere la risposta. Scrivi un numero e un\'unità, ad es. 20 m/s o 1,6·10^-19 C.';
$string['force_applied'] = 'forza applicata';
$string['force_buoyancy'] = 'spinta di Archimede';
$string['force_drag'] = 'resistenza fluidodinamica';
$string['force_electric'] = 'forza elettrica';
$string['force_friction'] = 'attrito';
$string['force_magnetic'] = 'forza magnetica';
$string['force_normal'] = 'reazione normale';
$string['force_spring'] = 'forza elastica';
$string['force_tension'] = 'tensione';
$string['force_weight'] = 'peso';
$string['forces'] = 'Forze attese';
$string['forces_help'] = 'Una forza per riga come "tipo; angolo; dimensione". Il tipo è weight, normal, friction, applied, tension, buoyancy, drag, spring, electric o magnetic. L\'angolo è in gradi dall\'asse x in senso antiorario (0 destra, 90 su, 270 giù), numero o formula. La dimensione è facoltativa (numero o formula); se fornita, vengono confrontate le lunghezze delle frecce (la più lunga vale 1). Una riga "scene; flat" disegna il suolo, "scene; incline; alpha" un piano inclinato di angolo alpha in gradi (0 a 85). Esempio di un blocco su piano inclinato:

    scene; incline; alpha
    weight; 270; 1
    normal; 90 + alpha; cos(alpha*pi()/180)
    friction; alpha; sin(alpha*pi()/180)

Le direzioni sono verificate con margine di 15 gradi. Una forza in più costa mezzo punto di una forza.';
$string['graphheader'] = 'Grafico da leggere';
$string['graphpoints'] = 'Punti del grafico';
$string['graphpoints_help'] = 'Lascia vuoto per nessun grafico. Altrimenti un punto per riga come "x; y"; i punti sono collegati da segmenti rettilinei, ad esempio un grafico v-t:

    0; 0
    2; v
    6; v
    8; 0

x e y possono essere formule dei parametri. Il grafico è disegnato sul server con i valori del tentativo, sotto il testo della domanda.';
$string['graphxlabel'] = 'Etichetta dell\'asse x';
$string['graphxlabel_help'] = 'Nome e unità di ciascun asse, ad es. "t (s)" e "v (m/s)". Si possono usare segnaposto come {m}.';
$string['graphylabel'] = 'Etichetta dell\'asse y';
$string['lab_measurefirst'] = 'Misura prima: la tabella delle misure è vuota.';
$string['lab_result'] = 'Il risultato delle tue misure valide: {$a}.';
$string['lab_summary'] = '{$a->rows} misure; risultato: {$a->answer}';
$string['lab_table'] = 'L\'esercizio compila la tabella mentre misuri; puoi anche incollare una tabella copiata da esso.';
$string['lab_tablesummary'] = 'Tabella delle misure ({$a} righe)';
$string['lab_valid'] = 'Misure valide: {$a->valid} su {$a->total} (l\'esercizio ne richiede almeno {$a->min}).';
$string['labresult_lab-energy-pendulum'] = 'Il tuo risultato: media di Ek / Ep =';
$string['labresult_lab-g-pendulum'] = 'Il tuo risultato: g =';
$string['labresult_lab-laser-divergence'] = 'Il tuo risultato: divergenza θ =';
$string['labresult_lab-mixing-water'] = 'Il tuo risultato: media di Tmix − Tcalc =';
$string['labresult_lab-ohm'] = 'Il tuo risultato: R =';
$string['labresult_lab-reaction-time'] = 'Il tuo risultato: tempo di reazione medio =';
$string['labresult_lab-salt-freezing'] = 'Il tuo risultato: pendenza di T rispetto al sale, in °C·kg/g =';
$string['labresult_lab-tangent-galvanometer'] = 'Il tuo risultato: campo orizzontale terrestre Bh =';
$string['labresult_measure-ruler'] = 'Il tuo risultato: lunghezza media =';
$string['labresult_measure-stopwatch'] = 'Il tuo risultato: tempo medio di caduta =';
$string['mode'] = 'Tipo';
$string['mode_draw'] = 'Disegna un grafico';
$string['mode_fbd'] = 'Disegna le forze su un corpo';
$string['mode_help'] = 'Numero con unità: la risposta è un numero con unità, verificato sul server.

Esercizio di laboratorio: lo studente svolge uno degli esercizi di laboratorio di PhysLab nella domanda. Ogni riga della tabella delle misure è confrontata con i valori nascosti del tentativo (ad es. il resistore sconosciuto) e la precisione degli strumenti; il risultato deve concordare con le righe valide.

Prevedi, osserva, spiega: lo studente blocca una previsione nell\'esercizio, lo esegue e poi sceglie la spiegazione. Solo la spiegazione viene valutata; la previsione resta salvata con la risposta.';
$string['mode_lab'] = 'Esercizio di laboratorio';
$string['mode_numeric'] = 'Numero con unità';
$string['mode_poe'] = 'Prevedi, osserva, spiega';
$string['modeheader'] = 'Tipo di domanda';
$string['params'] = 'Parametri';
$string['params_formula'] = 'Riga {$a}: impossibile leggere la formula.';
$string['params_help'] = 'Ogni tentativo riceve i propri valori. Una definizione per riga:

* m = 2 .. 10 step 0.5: un valore da 2 a 10 con passo 0.5 (passo 1 se omesso);
* mu = {0.1, 0.2, 0.25}: uno dei valori elencati;
* a = 9.81*sin(alpha*pi()/180): una formula dei parametri sopra.

I nomi sono in minuscolo (una lettera, poi lettere, cifre o _). Nel testo della domanda, {m} mostra il valore e {a:2} lo mostra con 2 decimali. La risposta corretta può essere una formula dei parametri.';
$string['params_list'] = 'Riga {$a}: un elenco è formato da numeri tra parentesi graffe, ad es. {0.1, 0.2}.';
$string['params_range'] = 'Riga {$a}: un intervallo è crescente (da min a max) con passo positivo e al massimo 100000 valori.';
$string['params_syntax'] = 'Riga {$a}: scrivi nome = valore, ad es. m = 2 .. 10 step 0.5.';
$string['params_toomany'] = 'Al massimo 30 parametri.';
$string['params_twice'] = 'Riga {$a}: questo nome è già definito.';
$string['params_value'] = 'Una formula non produce un numero per alcuni valori (divisione per zero, radice quadrata di un numero negativo o nome non definito sopra).';
$string['paramsheader'] = 'Valori per studente';
$string['physlabheader'] = 'Risposta';
$string['pleaseenteranswer'] = 'Inserisci una risposta.';
$string['pluginname'] = 'PhysLab';
$string['pluginname_help'] = 'Una domanda di fisica verificata sul server. Numero con unità: qualsiasi unità dello stesso tipo viene accettata e convertita (72 km/h equivale a 20 m/s); ogni tentativo può avere valori propri e un grafico da leggere. Esercizio di laboratorio: lo studente misura in un esercizio PhysLab; misure e risultato vengono verificati. Prevedi, osserva, spiega: lo studente prevede, osserva e sceglie la spiegazione.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'Aggiunta di una domanda PhysLab';
$string['pluginnameediting'] = 'Modifica di una domanda PhysLab';
$string['pluginnamesummary'] = 'Una domanda di fisica verificata sul server: numero con unità (con valori propri per studente e grafico da leggere), esercizio di laboratorio con misure, oppure prevedi, osserva, spiega.';
$string['poe_choose'] = 'Scegli una spiegazione.';
$string['poe_correctis'] = 'La spiegazione corretta: {$a}';
$string['poe_explain'] = 'Spiega ciò che hai osservato: quale spiegazione è corretta?';
$string['poe_runfirst'] = 'Prima blocca la tua previsione nell\'esercizio e avvia l\'esperimento.';
$string['poe_summary'] = 'Previsione {$a->prediction}; spiegazione: {$a->choice}';
$string['poechoices'] = 'Spiegazioni';
$string['poechoices_help'] = 'Una spiegazione per riga; quelle corrette iniziano con *, ad esempio:

    *In cima solo il peso mantiene il carrello sulla circonferenza, quindi lì v² = g R.
    Il carrello deve solo raggiungere la cima del giro, quindi basta 2 R.

L\'esercizio non mostra la propria spiegazione nella domanda.';
$string['preset'] = 'Esercizio';
$string['preset_help'] = 'L\'esercizio PhysLab mostrato sotto il testo della domanda, con il seme del tentativo: ogni studente riceve valori nascosti e rumore di misura propri.';
$string['preset_none'] = 'Nessuno';
$string['preview_answer'] = 'Risposta attesa';
$string['preview_btn'] = 'Testa esempio';
$string['preview_error'] = 'Impossibile valutare l\'esempio.';
$string['preview_forces'] = 'Forze attese';
$string['preview_params'] = 'Valori di esempio';
$string['privacy:metadata'] = 'Il tipo di domanda PhysLab non memorizza alcun dato personale oltre al motore delle domande.';
$string['tableweight'] = 'Punteggio per la tabella delle misure';
$string['tableweight_help'] = 'Parte del punteggio per le misure: quota di righe valide, ridotta se ci sono meno righe del necessario (ad es. 6 per la legge di Ohm). Il resto del punteggio è per il risultato. La tolleranza del risultato è sotto Risposta.';
$string['tolerance'] = 'Tolleranza';
$string['tolerance_help'] = 'Quanto la risposta può discostarsi da quella corretta: un numero nell\'unità della domanda (0.1) o una percentuale della risposta corretta (2%). Vuoto significa esatto salvo arrotondamento.';
$string['unit'] = 'Unità';
$string['unit_help'] = 'L\'unità della risposta corretta, con simboli e prefissi SI: m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Lascia vuoto per un numero puro.';
$string['unitfraction'] = 'Numero corretto, unità mancante o errata';
$string['unitfraction_help'] = 'Parte del punteggio per una risposta il cui numero è corretto nell\'unità della domanda ma la cui unità manca o misura qualcos\'altro.';

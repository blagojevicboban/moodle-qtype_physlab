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
 * Strings for component 'qtype_physlab', language 'fr'.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Indices Lab Tutor';
$string['aihints_desc'] = 'Autoriser les étudiants à demander des indices progressifs à Lab Tutor sur cette question';
$string['aihints_help'] = 'Lorsque cette option est activée et que le plugin facultatif Lab Tutor (local_labtutor) est actif sur le site, les étudiants peuvent demander des indices progressifs sans voir la solution.';
$string['answer'] = 'Réponse correcte';
$string['answer_help'] = 'Le nombre attendu dans l\'unité ci-dessous, par ex. 20 ou 1.6e-19, ou une formule des paramètres, par ex. m*g*sin(alpha*pi()/180). Les formules utilisent le point décimal et les fonctions sin, cos, tan (en radians), sqrt, ln, log, exp, abs et pi().';
$string['answerwithunit'] = 'Réponse (nombre et unité) :';
$string['correctansweris'] = 'La réponse correcte est : {$a}';
$string['draw_aria'] = 'Zone de dessin';
$string['draw_clear'] = 'Effacer';
$string['draw_correctis'] = 'Le graphique attendu :';
$string['draw_feedback'] = 'Votre graphique correspond à celui attendu en {$a->hit} points sur {$a->total}.';
$string['draw_hint'] = 'Cliquez dans le graphique pour placer un point, faites-le glisser pour le déplacer, double-cliquez pour le supprimer. Les points sont reliés par des segments droits.';
$string['draw_summary'] = 'Un graphique de {$a} points';
$string['draw_text'] = 'Le dessin en texte';
$string['draw_undo'] = 'Annuler';
$string['error_answer'] = 'Écrivez la réponse uniquement sous forme de nombre (9.81 ou 1.6e-19) ou de formule des paramètres donnant un nombre pour toutes leurs valeurs ; l\'unité va dans son propre champ.';
$string['error_draw_broken'] = 'Le graphique attendu de cette question ne peut pas être calculé.';
$string['error_draw_empty'] = 'Tracez le graphique : cliquez dans le repère pour placer au moins deux points.';
$string['error_fbd_broken'] = 'Les forces attendues de cette question ne peuvent pas être calculées.';
$string['error_fbd_empty'] = 'Tracez au moins une force.';
$string['error_forces'] = 'Écrivez une force par ligne sous la forme "type; angle" ou "type; angle; taille" avec un type connu et des formules valides pour toutes les valeurs des paramètres ; l\'angle du plan incliné doit être entre 0 et 85.';
$string['error_graphpoints'] = 'Écrivez un point par ligne sous la forme "x; y" (nombres ou formules des paramètres), au moins 2 et au plus {$a} points, sans que x ne recule.';
$string['error_placeholder'] = 'Ces espaces réservés ne correspondent à aucun paramètre : {$a}.';
$string['error_poechoices'] = 'Écrivez au moins deux explications, une par ligne, et marquez les bonnes par *.';
$string['error_preset_lab'] = 'Choisissez un des exercices de laboratoire.';
$string['error_preset_poe'] = 'Choisissez un exercice avec prédiction.';
$string['error_tolerance'] = 'Écrivez la tolérance sous forme de nombre (dans l\'unité de la question) ou de pourcentage, par ex. 0.1 ou 2%.';
$string['error_tolerance_offset'] = 'Pour une température en °C, utilisez une tolérance absolue, par ex. 0.3.';
$string['error_unit'] = 'Cette unité est inconnue. Utilisez les symboles SI comme m/s, m/s^2, kJ/(kg*K), °C ou kWh.';
$string['fbd_body'] = 'corps';
$string['fbd_correctis'] = 'Les forces attendues : {$a}';
$string['fbd_feedback'] = 'Forces correctes : {$a->right} sur {$a->total} ; forces en trop : {$a->extra}.';
$string['fbd_hint'] = 'Choisissez le type de force, puis faites glisser depuis le centre du corps dans la direction de la force. Une flèche plus longue représente une force plus grande.';
$string['fbd_kind'] = 'Type de force';
$string['fbd_remove'] = 'Supprimer';
$string['fbd_summary'] = 'Forces : {$a}';
$string['feedback_number'] = 'Le nombre est correct, mais l\'unité manque ou est erronée.';
$string['feedback_unit'] = 'Vérifiez l\'unité : votre réponse mesure autre chose ou l\'unité est absente.';
$string['feedback_unparsed'] = 'La réponse n\'a pas pu être lue. Écrivez un nombre et une unité, par ex. 20 m/s ou 1,6·10^-19 C.';
$string['force_applied'] = 'force appliquée';
$string['force_buoyancy'] = 'poussée d\'Archimède';
$string['force_drag'] = 'traînée';
$string['force_electric'] = 'force électrique';
$string['force_friction'] = 'frottement';
$string['force_magnetic'] = 'force magnétique';
$string['force_normal'] = 'réaction normale';
$string['force_spring'] = 'force de rappel';
$string['force_tension'] = 'tension';
$string['force_weight'] = 'poids';
$string['forces'] = 'Forces attendues';
$string['forces_help'] = 'Une force par ligne sous la forme "type; angle; taille". Le type est weight, normal, friction, applied, tension, buoyancy, drag, spring, electric ou magnetic. L\'angle est en degrés depuis l\'axe x dans le sens trigonométrique (0 à droite, 90 vers le haut, 270 vers le bas), nombre ou formule. La taille est facultative (nombre ou formule) ; si elle est fournie, les longueurs des flèches sont comparées (la plus longue vaut 1). Une ligne "scene; flat" dessine le sol, "scene; incline; alpha" un plan incliné d\'angle alpha en degrés (0 à 85). Exemple d\'un bloc sur un plan incliné :

    scene; incline; alpha
    weight; 270; 1
    normal; 90 + alpha; cos(alpha*pi()/180)
    friction; alpha; sin(alpha*pi()/180)

Les directions sont vérifiées à 15 degrés près. Une force en trop coûte la moitié du point d\'une force.';
$string['graphheader'] = 'Graphique à lire';
$string['graphpoints'] = 'Points du graphique';
$string['graphpoints_help'] = 'Laissez vide pour aucun graphique. Sinon, un point par ligne sous la forme "x; y" ; les points sont reliés par des segments droits, par exemple un graphique v-t :

    0; 0
    2; v
    6; v
    8; 0

x et y peuvent être des formules des paramètres. Le graphique est tracé sur le serveur avec les valeurs de la tentative, sous le texte de la question.';
$string['graphxlabel'] = 'Libellé de l\'axe x';
$string['graphxlabel_help'] = 'Le nom et l\'unité de chaque axe, par ex. "t (s)" et "v (m/s)". Des espaces réservés comme {m} peuvent être utilisés.';
$string['graphylabel'] = 'Libellé de l\'axe y';
$string['lab_measurefirst'] = 'Mesurez d\'abord : le tableau de mesures est vide.';
$string['lab_result'] = 'Le résultat de vos mesures valides : {$a}.';
$string['lab_summary'] = '{$a->rows} mesures ; résultat : {$a->answer}';
$string['lab_table'] = 'L\'exercice remplit le tableau au fil des mesures ; vous pouvez aussi coller un tableau copié depuis l\'exercice.';
$string['lab_tablesummary'] = 'Tableau de mesures ({$a} lignes)';
$string['lab_valid'] = 'Mesures valides : {$a->valid} sur {$a->total} (l\'exercice nécessite au moins {$a->min}).';
$string['labresult_lab-energy-pendulum'] = 'Votre résultat : moyenne de Ek / Ep =';
$string['labresult_lab-g-pendulum'] = 'Votre résultat : g =';
$string['labresult_lab-laser-divergence'] = 'Votre résultat : divergence θ =';
$string['labresult_lab-mixing-water'] = 'Votre résultat : moyenne de Tmix − Tcalc =';
$string['labresult_lab-ohm'] = 'Votre résultat : R =';
$string['labresult_lab-reaction-time'] = 'Votre résultat : temps de réaction moyen =';
$string['labresult_lab-salt-freezing'] = 'Votre résultat : pente de T en fonction du sel, en °C·kg/g =';
$string['labresult_lab-tangent-galvanometer'] = 'Votre résultat : champ horizontal terrestre Bh =';
$string['labresult_measure-ruler'] = 'Votre résultat : longueur moyenne =';
$string['labresult_measure-stopwatch'] = 'Votre résultat : temps de chute moyen =';
$string['mode'] = 'Type';
$string['mode_draw'] = 'Tracer un graphique';
$string['mode_fbd'] = 'Tracer les forces sur un corps';
$string['mode_help'] = 'Nombre avec unité : la réponse est un nombre avec unité, vérifié sur le serveur.

Exercice de laboratoire : l\'étudiant réalise un des exercices de laboratoire de PhysLab dans la question. Chaque ligne du tableau de mesures est comparée aux valeurs cachées de la tentative (par ex. la résistance inconnue) et à la précision des instruments ; le résultat doit correspondre aux lignes valides.

Prédire, observer, expliquer : l\'étudiant verrouille une prédiction dans l\'exercice, le lance, puis choisit l\'explication. Seule l\'explication est notée ; la prédiction est conservée avec la réponse.';
$string['mode_lab'] = 'Exercice de laboratoire';
$string['mode_numeric'] = 'Nombre avec unité';
$string['mode_poe'] = 'Prédire, observer, expliquer';
$string['modeheader'] = 'Type de question';
$string['params'] = 'Paramètres';
$string['params_formula'] = 'Ligne {$a} : la formule ne peut pas être lue.';
$string['params_help'] = 'Chaque tentative reçoit ses propres valeurs. Une définition par ligne :

* m = 2 .. 10 step 0.5 : une valeur de 2 à 10 par pas de 0.5 (pas de 1 par défaut) ;
* mu = {0.1, 0.2, 0.25} : une des valeurs listées ;
* a = 9.81*sin(alpha*pi()/180) : une formule des paramètres ci-dessus.

Les noms sont en minuscules (une lettre, puis lettres, chiffres ou _). Dans le texte de la question, {m} affiche la valeur et {a:2} l\'affiche avec 2 décimales. La réponse correcte peut être une formule des paramètres.';
$string['params_list'] = 'Ligne {$a} : une liste est composée de nombres entre accolades, par ex. {0.1, 0.2}.';
$string['params_range'] = 'Ligne {$a} : un intervalle est croissant (de min à max) avec un pas positif et au plus 100000 valeurs.';
$string['params_syntax'] = 'Ligne {$a} : écrivez nom = valeur, par ex. m = 2 .. 10 step 0.5.';
$string['params_toomany'] = 'Au plus 30 paramètres.';
$string['params_twice'] = 'Ligne {$a} : ce nom est déjà défini.';
$string['params_value'] = 'Une formule ne donne pas de nombre pour certaines valeurs (division par zéro, racine carrée d\'un nombre négatif ou nom non défini ci-dessus).';
$string['paramsheader'] = 'Valeurs par étudiant';
$string['physlabheader'] = 'Réponse';
$string['pleaseenteranswer'] = 'Veuillez saisir une réponse.';
$string['pluginname'] = 'PhysLab';
$string['pluginname_help'] = 'Une question de physique vérifiée sur le serveur. Nombre avec unité : toute unité de même nature est acceptée et convertie (72 km/h équivaut à 20 m/s) ; chaque tentative peut avoir ses propres valeurs et un graphique à lire. Exercice de laboratoire : l\'étudiant mesure dans un exercice PhysLab ; mesures et résultat sont vérifiés. Prédire, observer, expliquer : l\'étudiant prédit, observe et choisit l\'explication.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'Ajout d\'une question PhysLab';
$string['pluginnameediting'] = 'Modification d\'une question PhysLab';
$string['pluginnamesummary'] = 'Une question de physique vérifiée sur le serveur : nombre avec unité (valeurs propres par étudiant et graphique à lire), exercice de laboratoire avec mesures, ou prédire, observer, expliquer.';
$string['poe_choose'] = 'Choisissez une explication.';
$string['poe_correctis'] = 'L\'explication correcte : {$a}';
$string['poe_explain'] = 'Expliquez ce que vous avez observé : quelle explication est correcte ?';
$string['poe_runfirst'] = 'Verrouillez d\'abord votre prédiction dans l\'exercice et lancez l\'expérience.';
$string['poe_summary'] = 'Prédiction {$a->prediction} ; explication : {$a->choice}';
$string['poechoices'] = 'Explications';
$string['poechoices_help'] = 'Une explication par ligne ; les bonnes commencent par *, par exemple :

    *Au sommet, le poids seul maintient le chariot sur le cercle, donc v² = g R en ce point.
    Le chariot doit seulement atteindre le sommet de la boucle, donc 2 R suffit.

L\'exercice n\'affiche pas sa propre explication dans la question.';
$string['preset'] = 'Exercice';
$string['preset_help'] = 'L\'exercice PhysLab affiché sous le texte de la question, avec la graine de la tentative : chaque étudiant obtient ses propres valeurs cachées et son propre bruit de mesure.';
$string['preset_none'] = 'Aucun';
$string['preview_answer'] = 'Réponse attendue';
$string['preview_btn'] = 'Tester un exemple';
$string['preview_error'] = 'Impossible d\'évaluer l\'exemple.';
$string['preview_forces'] = 'Forces attendues';
$string['preview_params'] = 'Valeurs d\'exemple';
$string['privacy:metadata'] = 'Le type de question PhysLab ne stocke aucune donnée personnelle au-delà du moteur de questions.';
$string['tableweight'] = 'Note pour le tableau de mesures';
$string['tableweight_help'] = 'Part de la note pour les mesures : proportion de lignes valides, réduite s\'il y a moins de lignes que demandé (par ex. 6 pour la loi d\'Ohm). Le reste de la note porte sur le résultat. La tolérance du résultat est définie sous Réponse.';
$string['tolerance'] = 'Tolérance';
$string['tolerance_help'] = 'Écart autorisé par rapport à la bonne réponse : un nombre dans l\'unité de la question (0.1) ou un pourcentage de la bonne réponse (2%). Vide signifie exact à l\'arrondi près.';
$string['unit'] = 'Unité';
$string['unit_help'] = 'L\'unité de la réponse correcte, avec symboles et préfixes SI : m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Laissez vide pour un nombre sans unité.';
$string['unitfraction'] = 'Nombre correct, unité manquante ou erronée';
$string['unitfraction_help'] = 'Part de la note pour une réponse dont le nombre est correct dans l\'unité de la question mais dont l\'unité manque ou mesure autre chose.';

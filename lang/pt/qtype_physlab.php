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
 * Strings for component 'qtype_physlab', language 'pt'.
 *
 * @package    qtype_physlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Dicas do Lab Tutor';
$string['aihints_desc'] = 'Permitir que os estudantes peçam dicas progressivas ao Lab Tutor nesta questão';
$string['aihints_help'] = 'Quando ativado e o plugin opcional Lab Tutor (local_labtutor) estiver ativo no site, os estudantes podem pedir dicas progressivas sem ver a solução.';
$string['answer'] = 'Resposta correta';
$string['answer_help'] = 'O número esperado na unidade abaixo, por exemplo 20 ou 1.6e-19, ou uma fórmula dos parâmetros, por exemplo m*g*sin(alpha*pi()/180). As fórmulas usam ponto decimal e as funções sin, cos, tan (em radianos), sqrt, ln, log, exp, abs e pi().';
$string['answerwithunit'] = 'Resposta (número e unidade):';
$string['correctansweris'] = 'A resposta correta é: {$a}';
$string['draw_aria'] = 'Área de desenho';
$string['draw_clear'] = 'Limpar';
$string['draw_correctis'] = 'O gráfico esperado:';
$string['draw_feedback'] = 'Seu gráfico concorda com o esperado em {$a->hit} de {$a->total} pontos.';
$string['draw_hint'] = 'Clique no gráfico para colocar um ponto, arraste para mover, clique duas vezes para remover. Os pontos são ligados por segmentos retos.';
$string['draw_summary'] = 'Um gráfico de {$a} pontos';
$string['draw_text'] = 'O desenho em texto';
$string['draw_undo'] = 'Desfazer';
$string['error_answer'] = 'Escreva a resposta apenas como número (9.81 ou 1.6e-19) ou como fórmula dos parâmetros que produza um número para todos os valores; a unidade vai em seu próprio campo.';
$string['error_draw_broken'] = 'Não foi possível calcular o gráfico esperado desta questão.';
$string['error_draw_empty'] = 'Desenhe o gráfico: clique no plano para colocar pelo menos dois pontos.';
$string['error_fbd_broken'] = 'Não foi possível calcular as forças esperadas desta questão.';
$string['error_fbd_empty'] = 'Desenhe pelo menos uma força.';
$string['error_forces'] = 'Escreva uma força por linha como "tipo; ângulo" ou "tipo; ângulo; tamanho" com tipo conhecido e fórmulas válidas para todos os valores dos parâmetros; o ângulo da rampa deve ficar entre 0 e 85.';
$string['error_graphpoints'] = 'Escreva um ponto por linha como "x; y" (números ou fórmulas dos parâmetros), pelo menos 2 e no máximo {$a} pontos, sem que x volte atrás.';
$string['error_placeholder'] = 'Estes marcadores não correspondem a nenhum parâmetro: {$a}.';
$string['error_poechoices'] = 'Escreva pelo menos duas explicações, uma por linha, e marque as corretas com *.';
$string['error_preset_lab'] = 'Escolha um dos exercícios de laboratório.';
$string['error_preset_poe'] = 'Escolha um exercício com previsão.';
$string['error_tolerance'] = 'Escreva a tolerância como número (na unidade da questão) ou porcentagem, por exemplo 0.1 ou 2%.';
$string['error_tolerance_offset'] = 'Para temperatura em °C, use uma tolerância absoluta, por exemplo 0.3.';
$string['error_unit'] = 'Esta unidade não é reconhecida. Use símbolos do SI como m/s, m/s^2, kJ/(kg*K), °C ou kWh.';
$string['fbd_body'] = 'corpo';
$string['fbd_correctis'] = 'As forças esperadas: {$a}';
$string['fbd_feedback'] = 'Forças corretas: {$a->right} de {$a->total}; forças que não deveriam estar: {$a->extra}.';
$string['fbd_hint'] = 'Escolha o tipo de força e arraste a partir do centro do corpo na direção da força. Uma seta mais longa indica uma força maior.';
$string['fbd_kind'] = 'Tipo de força';
$string['fbd_remove'] = 'Remover';
$string['fbd_summary'] = 'Forças: {$a}';
$string['feedback_number'] = 'O número está certo, mas a unidade está ausente ou errada.';
$string['feedback_unit'] = 'Verifique a unidade: sua resposta mede outra grandeza ou falta a unidade.';
$string['feedback_unparsed'] = 'Não foi possível ler a resposta. Escreva um número e uma unidade, por exemplo 20 m/s ou 1,6·10^-19 C.';
$string['force_applied'] = 'força aplicada';
$string['force_buoyancy'] = 'empuxo';
$string['force_drag'] = 'arrasto';
$string['force_electric'] = 'força elétrica';
$string['force_friction'] = 'atrito';
$string['force_magnetic'] = 'força magnética';
$string['force_normal'] = 'força normal';
$string['force_spring'] = 'força elástica';
$string['force_tension'] = 'tração';
$string['force_weight'] = 'peso';
$string['forces'] = 'Forças esperadas';
$string['forces_help'] = 'Uma força por linha como "tipo; ângulo; tamanho". O tipo é weight, normal, friction, applied, tension, buoyancy, drag, spring, electric ou magnetic. O ângulo é em graus a partir do eixo x no sentido anti-horário (0 direita, 90 cima, 270 baixo), número ou fórmula. O tamanho é opcional (número ou fórmula); se informado, os comprimentos das setas são comparados (a maior vale 1). Uma linha "scene; flat" desenha o solo, "scene; incline; alpha" um plano inclinado de ângulo alpha em graus (0 a 85). Exemplo de bloco em plano inclinado:

    scene; incline; alpha
    weight; 270; 1
    normal; 90 + alpha; cos(alpha*pi()/180)
    friction; alpha; sin(alpha*pi()/180)

As direções são verificadas com margem de 15 graus. Uma força extra desconta metade do ponto de uma força.';
$string['graphheader'] = 'Gráfico para leitura';
$string['graphpoints'] = 'Pontos do gráfico';
$string['graphpoints_help'] = 'Deixe vazio para não exibir gráfico. Caso contrário, um ponto por linha como "x; y"; os pontos são unidos por segmentos retos, por exemplo um gráfico v-t:

    0; 0
    2; v
    6; v
    8; 0

x e y podem ser fórmulas dos parâmetros. O gráfico é desenhado no servidor com os valores da tentativa, abaixo do texto da questão.';
$string['graphxlabel'] = 'Rótulo do eixo x';
$string['graphxlabel_help'] = 'O nome e a unidade de cada eixo, por exemplo "t (s)" e "v (m/s)". Marcadores como {m} podem ser usados.';
$string['graphylabel'] = 'Rótulo do eixo y';
$string['lab_measurefirst'] = 'Meça primeiro: a tabela de medições está vazia.';
$string['lab_result'] = 'O resultado das suas medições válidas: {$a}.';
$string['lab_summary'] = '{$a->rows} medições; resultado: {$a->answer}';
$string['lab_table'] = 'O exercício preenche a tabela conforme você mede; você também pode colar uma tabela copiada dele.';
$string['lab_tablesummary'] = 'Tabela de medições ({$a} linhas)';
$string['lab_valid'] = 'Medições válidas: {$a->valid} de {$a->total} (o exercício precisa de pelo menos {$a->min}).';
$string['labresult_lab-energy-pendulum'] = 'Seu resultado: média de Ek / Ep =';
$string['labresult_lab-g-pendulum'] = 'Seu resultado: g =';
$string['labresult_lab-laser-divergence'] = 'Seu resultado: divergência θ =';
$string['labresult_lab-mixing-water'] = 'Seu resultado: média de Tmix − Tcalc =';
$string['labresult_lab-ohm'] = 'Seu resultado: R =';
$string['labresult_lab-reaction-time'] = 'Seu resultado: tempo médio de reação =';
$string['labresult_lab-salt-freezing'] = 'Seu resultado: inclinação de T em relação ao sal, em °C·kg/g =';
$string['labresult_lab-tangent-galvanometer'] = 'Seu resultado: campo horizontal terrestre Bh =';
$string['labresult_measure-ruler'] = 'Seu resultado: comprimento médio =';
$string['labresult_measure-stopwatch'] = 'Seu resultado: tempo médio de queda =';
$string['mode'] = 'Tipo';
$string['mode_draw'] = 'Desenhar um gráfico';
$string['mode_fbd'] = 'Desenhar as forças em um corpo';
$string['mode_help'] = 'Número com unidade: a resposta é um número com unidade verificado no servidor.

Exercício de laboratório: o estudante realiza um dos exercícios de laboratório do PhysLab na questão. Cada linha da tabela de medições é verificada contra os valores ocultos da tentativa (por exemplo o resistor desconhecido) e a precisão dos instrumentos; o resultado deve concordar com as linhas válidas.

Prever, observar, explicar: o estudante fixa uma previsão no exercício, executa-o e escolhe a explicação. Apenas a explicação é avaliada; a previsão fica registrada na resposta.';
$string['mode_lab'] = 'Exercício de laboratório';
$string['mode_numeric'] = 'Número com unidade';
$string['mode_poe'] = 'Prever, observar, explicar';
$string['modeheader'] = 'Tipo de questão';
$string['params'] = 'Parâmetros';
$string['params_formula'] = 'Linha {$a}: a fórmula não pode ser lida.';
$string['params_help'] = 'Cada tentativa recebe seus próprios valores. Uma definição por linha:

* m = 2 .. 10 step 0.5: um valor de 2 a 10 com passo 0.5 (passo 1 se omitido);
* mu = {0.1, 0.2, 0.25}: um dos valores listados;
* a = 9.81*sin(alpha*pi()/180): uma fórmula dos parâmetros acima.

Os nomes são em minúsculas (uma letra, depois letras, dígitos ou _). No texto da questão, {m} mostra o valor e {a:2} mostra com 2 casas decimais. A resposta correta pode ser uma fórmula dos parâmetros.';
$string['params_list'] = 'Linha {$a}: uma lista consiste em números entre chaves, por exemplo {0.1, 0.2}.';
$string['params_range'] = 'Linha {$a}: um intervalo cresce (de min até max) com passo positivo e no máximo 100000 valores.';
$string['params_syntax'] = 'Linha {$a}: escreva nome = valor, por exemplo m = 2 .. 10 step 0.5.';
$string['params_toomany'] = 'No máximo 30 parâmetros.';
$string['params_twice'] = 'Linha {$a}: este nome já está definido.';
$string['params_value'] = 'Uma fórmula não produz número para alguns valores (divisão por zero, raiz quadrada de número negativo ou nome não definido acima).';
$string['paramsheader'] = 'Valores por estudante';
$string['physlabheader'] = 'Resposta';
$string['pleaseenteranswer'] = 'Por favor, informe uma resposta.';
$string['pluginname'] = 'PhysLab';
$string['pluginname_help'] = 'Uma questão de física verificada no servidor. Número com unidade: qualquer unidade do mesmo tipo é aceita e convertida (72 km/h equivale a 20 m/s); cada tentativa pode ter seus próprios valores e um gráfico para leitura. Exercício de laboratório: o estudante mede em um exercício PhysLab; medições e resultado são verificados. Prever, observar, explicar: o estudante prevê, observa e escolhe a explicação.';
$string['pluginname_link'] = 'question/type/physlab';
$string['pluginnameadding'] = 'Adicionando uma questão PhysLab';
$string['pluginnameediting'] = 'Editando uma questão PhysLab';
$string['pluginnamesummary'] = 'Uma questão de física verificada no servidor: número com unidade (com valores próprios por estudante e gráfico para leitura), exercício de laboratório com medições, ou prever, observar, explicar.';
$string['poe_choose'] = 'Escolha uma explicação.';
$string['poe_correctis'] = 'A explicação correta: {$a}';
$string['poe_explain'] = 'Explique o que você observou: qual explicação está correta?';
$string['poe_runfirst'] = 'Primeiro fixe sua previsão no exercício e execute o experimento.';
$string['poe_summary'] = 'Previsão {$a->prediction}; explicação: {$a->choice}';
$string['poechoices'] = 'Explicações';
$string['poechoices_help'] = 'Uma explicação por linha; as corretas começam com *, por exemplo:

    *No topo apenas o peso mantém o carrinho no círculo, logo v² = g R ali.
    O carrinho só precisa chegar ao topo do loop, então 2 R é suficiente.

O exercício não exibe sua própria explicação na questão.';
$string['preset'] = 'Exercício';
$string['preset_help'] = 'O exercício PhysLab exibido abaixo do texto da questão, com a semente da tentativa: cada estudante recebe seus próprios valores ocultos e ruído de medição.';
$string['preset_none'] = 'Nenhum';
$string['preview_answer'] = 'Resposta esperada';
$string['preview_btn'] = 'Testar amostra';
$string['preview_error'] = 'Não foi possível avaliar a amostra.';
$string['preview_forces'] = 'Forças esperadas';
$string['preview_params'] = 'Valores de amostra';
$string['privacy:metadata'] = 'O tipo de questão PhysLab não armazena nenhum dado pessoal além do mecanismo de questões.';
$string['tableweight'] = 'Nota para a tabela de medições';
$string['tableweight_help'] = 'Parte da nota correspondente às medições: a proporção de linhas válidas, reduzida quando há menos linhas do que o exercício exige (por exemplo 6 para a lei de Ohm). O restante da nota é para o resultado. A tolerância do resultado fica em Resposta.';
$string['tolerance'] = 'Tolerância';
$string['tolerance_help'] = 'Quanto a resposta pode variar da correta: um número na unidade da questão (0.1) ou uma porcentagem da resposta correta (2%). Vazio significa exato até o arredondamento.';
$string['unit'] = 'Unidade';
$string['unit_help'] = 'A unidade da resposta correta, com símbolos e prefixos do SI: m/s, m/s^2, N, kJ/(kg*K), °C, kWh, eV. Deixe vazio para um número puro.';
$string['unitfraction'] = 'Número correto, unidade ausente ou errada';
$string['unitfraction_help'] = 'Parte da nota para uma resposta cujo número está certo na unidade da questão, mas cuja unidade falta ou mede outra coisa.';

<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Language strings.
 *
 * @package    smarturlplayer_bunny
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['autoplay'] = 'Reproduzir automaticamente';
$string['autoplay_desc'] = 'Normalmente os navegadores só o permitem quando o vídeo começa sem som.';
$string['bodycode'] = 'Código no fim do body';
$string['bodycode_desc'] = 'HTML adicionado imediatamente antes do fim do body da página que contém o reprodutor, depois do reprodutor, por exemplo um script.';
$string['cachedef_pullzones'] = 'Pull zones encontradas para as bibliotecas de vídeo';
$string['captions'] = 'Legendas ativadas no início';
$string['captions_desc'] = 'As legendas que o reprodutor ativa quando o vídeo começa, se o vídeo as tiver nesse idioma.';
$string['captionsauto'] = 'Usar as legendas automáticas';
$string['captionsauto_desc'] = 'Ativa as legendas que o Bunny gera automaticamente nesse idioma em vez das que foram carregadas com o vídeo.';
$string['captionsheading'] = 'Legendas';
$string['captionsheading_desc'] = 'As legendas que o reprodutor escolhe quando um vídeo as tem.';
$string['captionsnone'] = 'Nenhuma';
$string['chromecast'] = 'Chromecast';
$string['chromecast_desc'] = 'Mostra o botão para reproduzir o vídeo num Chromecast.';
$string['compactcontrols'] = 'Controlos compactos';
$string['compactcontrols_desc'] = 'Mostra controlos mais pequenos, para reprodutores pequenos.';
$string['disableairplay'] = 'Ocultar o AirPlay';
$string['disableairplay_desc'] = 'Oculta o botão que envia o vídeo para uma Apple TV ou outro dispositivo AirPlay.';
$string['disableiosplayer'] = 'Manter o reprodutor no iPhone';
$string['disableiosplayer_desc'] = 'Num iPhone o vídeo é reproduzido neste reprodutor em vez do reprodutor do iOS, também em ecrã inteiro.';
$string['discoverpullzones'] = 'Encontrar as pull zones';
$string['discoverpullzones_desc'] = 'Para uma biblioteca que não esteja na lista abaixo, o site pergunta uma vez ao reprodutor do Bunny Stream de um dos seus vídeos pela pull zone da biblioteca e guarda-a, para que os seus vídeos mostrem a miniatura. Desative-o se o site não conseguir chegar ao Bunny.';
$string['headcode'] = 'Código no fim do head';
$string['headcode_desc'] = 'HTML adicionado imediatamente antes do fim do head da página que contém o reprodutor, por exemplo estilos ou um script.';
$string['interfacelanguage'] = 'Idioma do reprodutor';
$string['interfacelanguage_desc'] = 'O idioma dos menus e botões do reprodutor.';
$string['languageviewer'] = 'O idioma da pessoa que vê';
$string['levelcap'] = 'Limitar a qualidade ao tamanho do reprodutor';
$string['levelcap_desc'] = 'O reprodutor não carrega uma qualidade maior do que o espaço que tem na página, o que poupa dados.';
$string['libraries'] = 'Bibliotecas de vídeo';
$string['libraries_desc'] = 'Como são reproduzidas as ligações de cada biblioteca de vídeo e como são assinados os seus endereços.';
$string['librarydefault'] = 'Conforme a biblioteca de vídeo';
$string['loop'] = 'Reproduzir em ciclo';
$string['loop_desc'] = 'Volta a iniciar o vídeo quando termina.';
$string['muted'] = 'Começar sem som';
$string['muted_desc'] = 'O vídeo começa sem som; a pessoa pode ativá-lo.';
$string['nativehls'] = 'Reprodução nativa';
$string['nativehls_desc'] = 'Se o navegador reproduz o vídeo por si mesmo em vez do reprodutor do Bunny: nunca, quando o navegador puder ou apenas no Safari.';
$string['nativehlsauto'] = 'Quando o navegador puder';
$string['nativehlsoff'] = 'Nunca';
$string['nativehlssafari'] = 'Apenas no Safari';
$string['off'] = 'Não';
$string['on'] = 'Sim';
$string['playback'] = 'Reprodução';
$string['playback_desc'] = 'Cada opção fica conforme as definições do reprodutor da biblioteca de vídeo no Bunny, a menos que seja definida aqui.';
$string['player'] = 'Reprodutor';
$string['player_desc'] = 'De onde vem o reprodutor.';
$string['playerhost'] = 'Endereço do reprodutor';
$string['playerhost_desc'] = 'player.mediadelivery.net é o reprodutor atual do Bunny Stream; iframe.mediadelivery.net é o anterior, que o Bunny ainda serve.';
$string['playerpage'] = 'Página do reprodutor';
$string['playerpage_desc'] = 'O reprodutor do Bunny Stream vem de outro site, por isso nenhum código deste site pode entrar nele. Com código num destes campos, o reprodutor é mostrado dentro de uma página deste site que contém esse código, e a partir daí o código pode comunicar com o reprodutor. Com ambos vazios, o reprodutor é incorporado diretamente.';
$string['playsinline'] = 'Reproduzir dentro da página em dispositivos móveis';
$string['playsinline_desc'] = 'Em iOS o vídeo é reproduzido dentro da página em vez de abrir em ecrã inteiro.';
$string['pluginname'] = 'Reprodutor do Bunny Stream';
$string['preload'] = 'Pré-carregar';
$string['preload_desc'] = 'O reprodutor começa logo a descarregar o vídeo, para que comece mais depressa ao ser reproduzido.';
$string['privacy:metadata'] = 'Esta extensão não armazena dados pessoais. O reprodutor é servido pelo Bunny Stream.';
$string['pullzones'] = 'Zonas de distribuição das bibliotecas';
$string['pullzones_desc'] = 'Uma linha por biblioteca de vídeo, <code>host = id da biblioteca</code>, por exemplo <code>vz-0a1b2c3d-4e5.b-cdn.net = 100001</code>. Necessária para que as ligações para os ficheiros de um vídeo nesse host (playlist.m3u8, play_720p.mp4) sejam reproduzidas no reprodutor do Bunny Stream; também dá as miniaturas de uma biblioteca cuja pull zone não pode ser encontrada, por exemplo uma com autenticação por token. Uma biblioteca desta lista não é procurada.';
$string['pullzonesfound'] = 'Encontradas pelo site e guardadas na sua cache, que é esvaziada quando as caches são limpas. Copie uma linha para o campo para a manter:';
$string['pullzonesinvalid'] = 'A linha {$a->line} não indica uma pull zone e a sua biblioteca como <code>host = id da biblioteca</code>: {$a->text}';
$string['rememberposition'] = 'Lembrar a posição';
$string['rememberposition_desc'] = 'O vídeo continua onde a pessoa o deixou.';
$string['remembersettings'] = 'Lembrar as definições da pessoa';
$string['remembersettings_desc'] = 'O reprodutor mantém o volume, a velocidade e as legendas que a pessoa escolheu para o vídeo seguinte.';
$string['showheatmap'] = 'Mapa de calor';
$string['showheatmap_desc'] = 'Mostra sobre a barra de progresso as partes do vídeo mais vistas. Não é mostrado com os controlos compactos.';
$string['showspeed'] = 'Controlo da velocidade de reprodução';
$string['showspeed_desc'] = 'Mostra o controlo para mudar a velocidade de reprodução.';
$string['tokenkey'] = 'Chave de autenticação por token';
$string['tokenkey_desc'] = 'A chave da autenticação por token da vista incorporada da biblioteca de vídeo (Bunny: Stream > a biblioteca > Security). Quando está definida, cada endereço do reprodutor é assinado e expira; deixe-a vazia quando a biblioteca não usa autenticação por token.';
$string['tokenlifetime'] = 'Validade de um endereço assinado';
$string['tokenlifetime_desc'] = 'Durante quanto tempo um endereço assinado do reprodutor pode ser aberto depois de a página ser mostrada.';

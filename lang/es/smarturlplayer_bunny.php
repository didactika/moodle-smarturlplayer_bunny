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

$string['autoplay'] = 'Reproducir automáticamente';
$string['autoplay_desc'] = 'Los navegadores normalmente solo lo permiten si el vídeo empieza sin sonido.';
$string['bodycode'] = 'Código al final del body';
$string['bodycode_desc'] = 'HTML que se añade justo antes del final del body de la página que contiene el reproductor, después del reproductor, por ejemplo un script.';
$string['cachedef_pullzones'] = 'Pull zones encontradas para las bibliotecas de vídeo';
$string['captions'] = 'Subtítulos activados al empezar';
$string['captions_desc'] = 'Los subtítulos que el reproductor activa al empezar el vídeo, cuando el vídeo los tiene en ese idioma.';
$string['captionsauto'] = 'Usar los subtítulos automáticos';
$string['captionsauto_desc'] = 'Activa los subtítulos que Bunny genera automáticamente en ese idioma en lugar de los que se subieron con el vídeo.';
$string['captionsheading'] = 'Subtítulos';
$string['captionsheading_desc'] = 'Los subtítulos que elige el reproductor cuando el vídeo los tiene.';
$string['captionsnone'] = 'Ninguno';
$string['chromecast'] = 'Chromecast';
$string['chromecast_desc'] = 'Muestra el botón para reproducir el vídeo en un Chromecast.';
$string['compactcontrols'] = 'Controles compactos';
$string['compactcontrols_desc'] = 'Muestra controles más pequeños, para reproductores pequeños.';
$string['disableairplay'] = 'Ocultar AirPlay';
$string['disableairplay_desc'] = 'Oculta el botón que envía el vídeo a un Apple TV u otro dispositivo AirPlay.';
$string['disableiosplayer'] = 'Mantener el reproductor en iPhone';
$string['disableiosplayer_desc'] = 'En un iPhone el vídeo se reproduce en este reproductor en lugar del de iOS, también a pantalla completa.';
$string['discoverpullzones'] = 'Encontrar las pull zones';
$string['discoverpullzones_desc'] = 'Para una biblioteca que no esté en la lista de abajo, el sitio pregunta una vez al reproductor de Bunny Stream de uno de sus vídeos por la pull zone de la biblioteca y la guarda, para que sus vídeos muestren su miniatura. Desactívalo si el sitio no puede llegar a Bunny.';
$string['headcode'] = 'Código al final del head';
$string['headcode_desc'] = 'HTML que se añade justo antes del final del head de la página que contiene el reproductor, por ejemplo estilos o un script.';
$string['interfacelanguage'] = 'Idioma del reproductor';
$string['interfacelanguage_desc'] = 'El idioma de los menús y botones del reproductor.';
$string['languageviewer'] = 'El idioma de la persona que lo ve';
$string['levelcap'] = 'Limitar la calidad al tamaño del reproductor';
$string['levelcap_desc'] = 'El reproductor no carga una calidad mayor que el espacio que tiene en la página, lo que ahorra datos.';
$string['libraries'] = 'Bibliotecas de vídeo';
$string['libraries_desc'] = 'Cómo se reproducen los enlaces de cada biblioteca de vídeo y cómo se firman sus direcciones.';
$string['librarydefault'] = 'Lo que diga la biblioteca de vídeo';
$string['loop'] = 'Reproducir en bucle';
$string['loop_desc'] = 'Vuelve a empezar el vídeo cuando termina.';
$string['muted'] = 'Empezar sin sonido';
$string['muted_desc'] = 'El vídeo empieza sin sonido; la persona puede activarlo.';
$string['nativehls'] = 'Reproducción nativa';
$string['nativehls_desc'] = 'Si el navegador reproduce el vídeo por sí mismo en lugar del reproductor de Bunny: nunca, cuando el navegador pueda o solo en Safari.';
$string['nativehlsauto'] = 'Cuando el navegador pueda';
$string['nativehlsoff'] = 'Nunca';
$string['nativehlssafari'] = 'Solo en Safari';
$string['off'] = 'No';
$string['on'] = 'Sí';
$string['playback'] = 'Reproducción';
$string['playback_desc'] = 'Cada opción queda como diga la configuración del reproductor de la biblioteca en Bunny, salvo que se fije aquí.';
$string['player'] = 'Reproductor';
$string['player_desc'] = 'De dónde viene el reproductor.';
$string['playerhost'] = 'Dirección del reproductor';
$string['playerhost_desc'] = 'player.mediadelivery.net es el reproductor actual de Bunny Stream; iframe.mediadelivery.net es el anterior, que Bunny sigue sirviendo.';
$string['playerpage'] = 'Página del reproductor';
$string['playerpage_desc'] = 'El reproductor de Bunny Stream viene de otro sitio, así que ningún código de este sitio puede ir dentro de él. Con código en alguno de estos campos, el reproductor se muestra dentro de una página de este sitio que lleva ese código, y desde ahí el código puede comunicarse con el reproductor. Con los dos vacíos, el reproductor se incrusta directamente.';
$string['playsinline'] = 'Reproducir dentro de la página en dispositivos móviles';
$string['playsinline_desc'] = 'En iOS el vídeo se reproduce dentro de la página en lugar de abrirse a pantalla completa.';
$string['pluginname'] = 'Reproductor de Bunny Stream';
$string['preload'] = 'Precargar';
$string['preload_desc'] = 'El reproductor empieza a descargar el vídeo enseguida, para que arranque antes al reproducirlo.';
$string['privacy:metadata'] = 'Esta extensión no almacena datos personales. El reproductor lo sirve Bunny Stream.';
$string['pullzones'] = 'Zonas de distribución de las bibliotecas';
$string['pullzones_desc'] = 'Una línea por biblioteca de vídeo, <code>host = id de la biblioteca</code>, por ejemplo <code>vz-0a1b2c3d-4e5.b-cdn.net = 100001</code>. Es necesaria para que los enlaces a los ficheros de un vídeo de ese host (playlist.m3u8, play_720p.mp4) se reproduzcan en el reproductor de Bunny Stream; también da las miniaturas de una biblioteca cuya pull zone no se puede encontrar, por ejemplo una con autenticación por token. Una biblioteca de esta lista no se busca.';
$string['pullzonesfound'] = 'Encontradas por el sitio y guardadas en su caché, que se vacía al purgar las cachés. Copia una línea al campo para conservarla:';
$string['pullzonesinvalid'] = 'La línea {$a->line} no indica una pull zone y su biblioteca como <code>host = id de la biblioteca</code>: {$a->text}';
$string['rememberposition'] = 'Recordar la posición';
$string['rememberposition_desc'] = 'El vídeo continúa donde la persona lo dejó.';
$string['remembersettings'] = 'Recordar los ajustes de la persona';
$string['remembersettings_desc'] = 'El reproductor conserva el volumen, la velocidad y los subtítulos que eligió la persona para el siguiente vídeo.';
$string['showheatmap'] = 'Mapa de calor';
$string['showheatmap_desc'] = 'Muestra sobre la barra de progreso qué partes del vídeo se ven más. No se muestra con los controles compactos.';
$string['showspeed'] = 'Control de velocidad';
$string['showspeed_desc'] = 'Muestra el control para cambiar la velocidad de reproducción.';
$string['tokenkey'] = 'Clave de autenticación por token';
$string['tokenkey_desc'] = 'La clave de la autenticación por token de la vista embebida de la biblioteca de vídeo (en Bunny: Stream > la biblioteca > Security). Si se indica, cada dirección del reproductor va firmada y caduca; déjela vacía si la biblioteca no usa autenticación por token.';
$string['tokenlifetime'] = 'Validez de una dirección firmada';
$string['tokenlifetime_desc'] = 'Cuánto tiempo se puede abrir una dirección firmada del reproductor después de mostrar la página.';

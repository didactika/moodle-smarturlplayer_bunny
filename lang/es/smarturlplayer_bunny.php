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

$string['apikey'] = 'Clave de API de la cuenta';
$string['apikey_desc'] = 'La clave de API de la cuenta de bunny.net (Account settings > API key), necesaria para cambiar los ajustes del reproductor de una biblioteca de vídeo. Solo se envía a api.bunny.net.';
$string['autoplay'] = 'Reproducir automáticamente';
$string['autoplay_desc'] = 'Los navegadores normalmente solo lo permiten si el vídeo empieza sin sonido.';
$string['captions'] = 'Subtítulos por defecto';
$string['captions_desc'] = 'El idioma de los subtítulos que el reproductor selecciona, cuando el vídeo tiene subtítulos en él.';
$string['captionsauto'] = 'Activar los subtítulos al empezar el vídeo';
$string['captionsauto_desc'] = 'Si no, los subtítulos anteriores quedan seleccionados pero apagados hasta que la persona los active.';
$string['captionsheading'] = 'Subtítulos';
$string['captionsheading_desc'] = 'Los subtítulos que elige el reproductor cuando el vídeo los tiene.';
$string['captionsnone'] = 'Ninguno';
$string['chromecast'] = 'Chromecast';
$string['chromecast_desc'] = 'Muestra el botón para reproducir el vídeo en un Chromecast.';
$string['colourlibraries'] = 'Más bibliotecas de vídeo';
$string['colourlibraries_desc'] = 'Los identificadores de otras bibliotecas de vídeo que toman el color, separados por comas. Las bibliotecas de las zonas de distribución de abajo siempre lo toman.';
$string['colours'] = 'Colores del reproductor';
$string['colours_desc'] = 'Bunny no acepta un color en la dirección de un vídeo: el color principal del reproductor (botones, barra de progreso y menús) es un ajuste de cada biblioteca de vídeo. Cuando el reproductor toma los colores del sitio, Moodle envía ese color a cada biblioteca de vídeo de abajo con la clave de API de la cuenta, al guardar estos ajustes y otra vez cuando cambia el tema. Todos los reproductores de esas bibliotecas lo muestran, también fuera de Moodle.';
$string['colours_disabled'] = 'El reproductor mantiene los colores de las bibliotecas en Bunny.';
$string['colours_done'] = 'Se envió el color {$a} a todas las bibliotecas.';
$string['colours_failed'] = 'No se pudo enviar el color {$a} a todas las bibliotecas:';
$string['colours_nokey'] = 'No se envió el color {$a}: falta la clave de API de la cuenta.';
$string['colours_nolibraries'] = 'No se envió el color {$a}: no hay ninguna biblioteca de vídeo configurada.';
$string['colours_unchanged'] = 'Las bibliotecas ya tienen el color {$a}.';
$string['coloursapply'] = 'Enviar el color ahora';
$string['colourslast'] = 'Último envío el {$a->time}: {$a->state}';
$string['compactcontrols'] = 'Controles compactos';
$string['compactcontrols_desc'] = 'Muestra controles más pequeños, para reproductores pequeños.';
$string['keycolour'] = 'Color';
$string['keycolour_desc'] = 'Déjelo vacío para tomar el color de marca del tema del sitio; ahora es {$a}.';
$string['languageviewer'] = 'El idioma de la persona que lo ve';
$string['libraries'] = 'Bibliotecas de vídeo';
$string['libraries_desc'] = 'Cómo se reproducen los enlaces de cada biblioteca de vídeo y cómo se firman sus direcciones.';
$string['librarydefault'] = 'Lo que diga la biblioteca de vídeo';
$string['loop'] = 'Reproducir en bucle';
$string['loop_desc'] = 'Vuelve a empezar el vídeo cuando termina.';
$string['muted'] = 'Empezar sin sonido';
$string['muted_desc'] = 'El vídeo empieza sin sonido; la persona puede activarlo.';
$string['off'] = 'No';
$string['on'] = 'Sí';
$string['playback'] = 'Reproducción';
$string['playback_desc'] = 'Cada opción queda como diga la configuración del reproductor de la biblioteca en Bunny, salvo que se fije aquí.';
$string['player'] = 'Reproductor';
$string['player_desc'] = 'De dónde viene el reproductor.';
$string['playerhost'] = 'Dirección del reproductor';
$string['playerhost_desc'] = 'player.mediadelivery.net es el reproductor actual de Bunny Stream; iframe.mediadelivery.net es el anterior, que Bunny sigue sirviendo.';
$string['playsinline'] = 'Reproducir dentro de la página en dispositivos móviles';
$string['playsinline_desc'] = 'En iOS el vídeo se reproduce dentro de la página en lugar de abrirse a pantalla completa.';
$string['pluginname'] = 'Reproductor de Bunny Stream';
$string['preload'] = 'Precargar';
$string['preload_desc'] = 'El reproductor empieza a descargar el vídeo enseguida, para que arranque antes al reproducirlo.';
$string['privacy:metadata'] = 'Esta extensión no almacena datos personales. El reproductor lo sirve Bunny Stream.';
$string['pullzones'] = 'Zonas de distribución de las bibliotecas';
$string['pullzones_desc'] = 'Una línea por biblioteca de vídeo, <code>host = id de la biblioteca</code>, por ejemplo <code>vz-84c630ac-1e6.b-cdn.net = 415697</code>. Así los enlaces a los ficheros de un vídeo de ese host (playlist.m3u8, play_720p.mp4) se reproducen en el reproductor de Bunny Stream, y todos los vídeos de la biblioteca muestran su miniatura.';
$string['rememberposition'] = 'Recordar la posición';
$string['rememberposition_desc'] = 'El vídeo continúa donde la persona lo dejó.';
$string['responsive'] = 'Ocupar el espacio de la página';
$string['responsive_desc'] = 'El reproductor ocupa todo el ancho de su sitio en la página.';
$string['showspeed'] = 'Control de velocidad';
$string['showspeed_desc'] = 'Muestra el control para cambiar la velocidad de reproducción.';
$string['taskapplycolours'] = 'Enviar los colores del sitio al reproductor de Bunny Stream';
$string['themecolours'] = 'Usar los colores del sitio';
$string['themecolours_desc'] = 'Envía el color principal a las bibliotecas de Bunny para que el reproductor combine con el sitio.';
$string['tokenkey'] = 'Clave de autenticación por token';
$string['tokenkey_desc'] = 'La clave de la autenticación por token de la vista embebida de la biblioteca de vídeo (en Bunny: Stream > la biblioteca > Security). Si se indica, cada dirección del reproductor va firmada y caduca; déjela vacía si la biblioteca no usa autenticación por token.';
$string['tokenlifetime'] = 'Validez de una dirección firmada';
$string['tokenlifetime_desc'] = 'Cuánto tiempo se puede abrir una dirección firmada del reproductor después de mostrar la página.';

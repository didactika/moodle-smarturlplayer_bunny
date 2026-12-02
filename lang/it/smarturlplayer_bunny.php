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

$string['autoplay'] = 'Avvia la riproduzione automaticamente';
$string['autoplay_desc'] = 'Di solito i browser lo consentono solo quando il video parte senza audio.';
$string['bodycode'] = 'Codice alla fine del body';
$string['bodycode_desc'] = 'HTML aggiunto subito prima della fine del body della pagina che contiene il lettore, dopo il lettore, per esempio uno script.';
$string['cachedef_pullzones'] = 'Pull zone trovate per le librerie video';
$string['captions'] = 'Sottotitoli attivati all\'inizio';
$string['captions_desc'] = 'I sottotitoli che il lettore attiva quando il video inizia, se il video li ha in quella lingua.';
$string['captionsauto'] = 'Usa i sottotitoli automatici';
$string['captionsauto_desc'] = 'Attiva i sottotitoli che Bunny genera automaticamente in quella lingua invece di quelli caricati con il video.';
$string['captionsheading'] = 'Sottotitoli';
$string['captionsheading_desc'] = 'I sottotitoli che il lettore sceglie quando un video li ha.';
$string['captionsnone'] = 'Nessuno';
$string['chromecast'] = 'Chromecast';
$string['chromecast_desc'] = 'Mostra il pulsante per riprodurre il video su un Chromecast.';
$string['compactcontrols'] = 'Controlli compatti';
$string['compactcontrols_desc'] = 'Mostra controlli più piccoli, per lettori piccoli.';
$string['disableairplay'] = 'Nascondi AirPlay';
$string['disableairplay_desc'] = 'Nasconde il pulsante che invia il video a una Apple TV o a un altro dispositivo AirPlay.';
$string['disableiosplayer'] = 'Mantieni il lettore su iPhone';
$string['disableiosplayer_desc'] = 'Su un iPhone il video viene riprodotto in questo lettore invece che nel lettore di iOS, anche a schermo intero.';
$string['discoverpullzones'] = 'Trova le pull zone';
$string['discoverpullzones_desc'] = 'Per una libreria non elencata qui sotto, il sito chiede una volta al lettore Bunny Stream di uno dei suoi video la pull zone della libreria e la conserva, così i suoi video mostrano la miniatura. Disattivalo se il sito non può raggiungere Bunny.';
$string['headcode'] = 'Codice alla fine dell\'head';
$string['headcode_desc'] = 'HTML aggiunto subito prima della fine dell\'head della pagina che contiene il lettore, per esempio stili o uno script.';
$string['interfacelanguage'] = 'Lingua del lettore';
$string['interfacelanguage_desc'] = 'La lingua dei menu e dei pulsanti del lettore.';
$string['languageviewer'] = 'La lingua della persona che guarda';
$string['levelcap'] = 'Limita la qualità alle dimensioni del lettore';
$string['levelcap_desc'] = 'Il lettore non carica una qualità superiore allo spazio che ha nella pagina, risparmiando dati.';
$string['libraries'] = 'Librerie video';
$string['libraries_desc'] = 'Come vengono riprodotti i collegamenti di ogni libreria video e come vengono firmati i loro indirizzi.';
$string['librarydefault'] = 'Come indica la libreria video';
$string['loop'] = 'Riproduci in loop';
$string['loop_desc'] = 'Riavvia il video quando termina.';
$string['muted'] = 'Avvia senza audio';
$string['muted_desc'] = 'Il video parte senza audio; la persona può attivarlo.';
$string['nativehls'] = 'Riproduzione nativa';
$string['nativehls_desc'] = 'Se il browser riproduce il video da solo invece del lettore di Bunny: mai, quando il browser può o solo in Safari.';
$string['nativehlsauto'] = 'Quando il browser può';
$string['nativehlsoff'] = 'Mai';
$string['nativehlssafari'] = 'Solo in Safari';
$string['off'] = 'No';
$string['on'] = 'Sì';
$string['playback'] = 'Riproduzione';
$string['playback_desc'] = 'Ogni opzione resta come indicato dalle impostazioni del lettore della libreria video in Bunny, a meno che non sia impostata qui.';
$string['player'] = 'Lettore';
$string['player_desc'] = 'Da dove proviene il lettore.';
$string['playerhost'] = 'Indirizzo del lettore';
$string['playerhost_desc'] = 'player.mediadelivery.net è il lettore attuale di Bunny Stream; iframe.mediadelivery.net è quello precedente, che Bunny continua a servire.';
$string['playerpage'] = 'Pagina del lettore';
$string['playerpage_desc'] = 'Il lettore di Bunny Stream proviene da un altro sito, quindi nessun codice di questo sito può entrare al suo interno. Con del codice in uno di questi campi, il lettore viene mostrato all\'interno di una pagina di questo sito che contiene quel codice, e da lì il codice può comunicare con il lettore. Con entrambi vuoti, il lettore viene incorporato direttamente.';
$string['playsinline'] = 'Riproduci all\'interno della pagina sui dispositivi mobili';
$string['playsinline_desc'] = 'Su iOS il video viene riprodotto all\'interno della pagina invece di aprirsi a schermo intero.';
$string['pluginname'] = 'Lettore Bunny Stream';
$string['preload'] = 'Precarica';
$string['preload_desc'] = 'Il lettore inizia subito a scaricare il video, così parte prima quando viene riprodotto.';
$string['privacy:metadata'] = 'Questa estensione non memorizza dati personali. Il lettore è fornito da Bunny Stream.';
$string['pullzones'] = 'Zone di distribuzione delle librerie';
$string['pullzones_desc'] = 'Una riga per libreria video, <code>host = id della libreria</code>, per esempio <code>vz-0a1b2c3d-4e5.b-cdn.net = 100001</code>. Necessaria perché i collegamenti ai file di un video su quell\'host (playlist.m3u8, play_720p.mp4) vengano riprodotti nel lettore Bunny Stream; fornisce anche le miniature di una libreria la cui pull zone non si può trovare, per esempio una con autenticazione tramite token. Una libreria di questo elenco non viene cercata.';
$string['pullzonesfound'] = 'Trovate dal sito e conservate nella sua cache, che si svuota quando le cache vengono svuotate. Copia una riga nel campo per mantenerla:';
$string['pullzonesinvalid'] = 'La riga {$a->line} non indica una pull zone e la sua libreria come <code>host = id della libreria</code>: {$a->text}';
$string['rememberposition'] = 'Ricorda la posizione';
$string['rememberposition_desc'] = 'Il video riprende da dove la persona lo ha lasciato.';
$string['remembersettings'] = 'Ricorda le impostazioni della persona';
$string['remembersettings_desc'] = 'Il lettore conserva il volume, la velocità e i sottotitoli scelti dalla persona per il video successivo.';
$string['showheatmap'] = 'Mappa di calore';
$string['showheatmap_desc'] = 'Mostra sulla barra di avanzamento quali parti del video sono più viste. Non viene mostrata con i controlli compatti.';
$string['showspeed'] = 'Controllo della velocità di riproduzione';
$string['showspeed_desc'] = 'Mostra il controllo per cambiare la velocità di riproduzione.';
$string['tokenkey'] = 'Chiave di autenticazione con token';
$string['tokenkey_desc'] = 'La chiave dell\'autenticazione con token della vista incorporata della libreria video (Bunny: Stream > la libreria > Security). Quando è impostata, ogni indirizzo del lettore viene firmato e scade; lasciarla vuota quando la libreria non usa l\'autenticazione con token.';
$string['tokenlifetime'] = 'Validità di un indirizzo firmato';
$string['tokenlifetime_desc'] = 'Per quanto tempo un indirizzo firmato del lettore può essere aperto dopo che la pagina è stata mostrata.';

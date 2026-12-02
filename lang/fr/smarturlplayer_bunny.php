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

$string['autoplay'] = 'Lancer la lecture automatiquement';
$string['autoplay_desc'] = 'Les navigateurs ne l\'autorisent généralement que si la vidéo démarre sans le son.';
$string['bodycode'] = 'Code à la fin du body';
$string['bodycode_desc'] = 'HTML ajouté juste avant la fin du body de la page qui contient le lecteur, après le lecteur, par exemple un script.';
$string['cachedef_pullzones'] = 'Pull zones trouvées pour les bibliothèques vidéo';
$string['captions'] = 'Sous-titres activés au démarrage';
$string['captions_desc'] = 'Les sous-titres que le lecteur active au démarrage de la vidéo, si la vidéo en a dans cette langue.';
$string['captionsauto'] = 'Utiliser les sous-titres automatiques';
$string['captionsauto_desc'] = 'Active les sous-titres que Bunny génère automatiquement dans cette langue au lieu de ceux téléversés avec la vidéo.';
$string['captionsheading'] = 'Sous-titres';
$string['captionsheading_desc'] = 'Les sous-titres que le lecteur choisit lorsqu\'une vidéo en a.';
$string['captionsnone'] = 'Aucun';
$string['chromecast'] = 'Chromecast';
$string['chromecast_desc'] = 'Affiche le bouton pour lire la vidéo sur un Chromecast.';
$string['compactcontrols'] = 'Commandes compactes';
$string['compactcontrols_desc'] = 'Affiche des commandes plus petites, pour les petits lecteurs.';
$string['disableairplay'] = 'Masquer AirPlay';
$string['disableairplay_desc'] = 'Masque le bouton qui envoie la vidéo vers une Apple TV ou un autre appareil AirPlay.';
$string['disableiosplayer'] = 'Garder le lecteur sur iPhone';
$string['disableiosplayer_desc'] = 'Sur un iPhone, la vidéo est lue dans ce lecteur plutôt que dans celui d\'iOS, même en plein écran.';
$string['discoverpullzones'] = 'Trouver les pull zones';
$string['discoverpullzones_desc'] = 'Pour une bibliothèque absente de la liste ci-dessous, le site demande une fois au lecteur Bunny Stream de l\'une de ses vidéos la pull zone de la bibliothèque et la conserve, pour que ses vidéos affichent leur miniature. Désactivez-le si le site ne peut pas joindre Bunny.';
$string['headcode'] = 'Code à la fin du head';
$string['headcode_desc'] = 'HTML ajouté juste avant la fin du head de la page qui contient le lecteur, par exemple des styles ou un script.';
$string['interfacelanguage'] = 'Langue du lecteur';
$string['interfacelanguage_desc'] = 'La langue des menus et des boutons du lecteur.';
$string['languageviewer'] = 'La langue de la personne qui regarde';
$string['levelcap'] = 'Limiter la qualité à la taille du lecteur';
$string['levelcap_desc'] = 'Le lecteur ne charge pas une qualité supérieure à l\'espace dont il dispose sur la page, ce qui économise des données.';
$string['libraries'] = 'Bibliothèques vidéo';
$string['libraries_desc'] = 'Comment les liens de chaque bibliothèque vidéo sont lus et comment leurs adresses sont signées.';
$string['librarydefault'] = 'Selon la bibliothèque vidéo';
$string['loop'] = 'Lire en boucle';
$string['loop_desc'] = 'Relance la vidéo lorsqu\'elle se termine.';
$string['muted'] = 'Démarrer sans le son';
$string['muted_desc'] = 'La vidéo démarre sans le son ; la personne peut l\'activer.';
$string['nativehls'] = 'Lecture native';
$string['nativehls_desc'] = 'Si le navigateur lit la vidéo lui-même au lieu du lecteur de Bunny : jamais, quand le navigateur le peut ou seulement dans Safari.';
$string['nativehlsauto'] = 'Quand le navigateur le peut';
$string['nativehlsoff'] = 'Jamais';
$string['nativehlssafari'] = 'Seulement dans Safari';
$string['off'] = 'Non';
$string['on'] = 'Oui';
$string['playback'] = 'Lecture';
$string['playback_desc'] = 'Chaque option reste telle que la définissent les réglages du lecteur de la bibliothèque vidéo dans Bunny, sauf si elle est définie ici.';
$string['player'] = 'Lecteur';
$string['player_desc'] = 'D\'où vient le lecteur.';
$string['playerhost'] = 'Adresse du lecteur';
$string['playerhost_desc'] = 'player.mediadelivery.net est le lecteur actuel de Bunny Stream ; iframe.mediadelivery.net est le précédent, que Bunny sert toujours.';
$string['playerpage'] = 'Page du lecteur';
$string['playerpage_desc'] = 'Le lecteur de Bunny Stream provient d\'un autre site : aucun code de ce site ne peut donc y être placé. Avec du code dans l\'un de ces champs, le lecteur est affiché dans une page de ce site qui contient ce code, et le code peut alors communiquer avec le lecteur. Si les deux sont vides, le lecteur est intégré directement.';
$string['playsinline'] = 'Lire dans la page sur les appareils mobiles';
$string['playsinline_desc'] = 'Sur iOS, la vidéo est lue dans la page au lieu de s\'ouvrir en plein écran.';
$string['pluginname'] = 'Lecteur Bunny Stream';
$string['preload'] = 'Précharger';
$string['preload_desc'] = 'Le lecteur commence aussitôt à télécharger la vidéo, pour qu\'elle démarre plus vite à la lecture.';
$string['privacy:metadata'] = 'Cette extension ne stocke aucune donnée personnelle. Le lecteur est fourni par Bunny Stream.';
$string['pullzones'] = 'Zones de distribution des bibliothèques';
$string['pullzones_desc'] = 'Une ligne par bibliothèque vidéo, <code>hôte = id de la bibliothèque</code>, par exemple <code>vz-0a1b2c3d-4e5.b-cdn.net = 100001</code>. Nécessaire pour que les liens vers les fichiers d\'une vidéo sur cet hôte (playlist.m3u8, play_720p.mp4) soient lus dans le lecteur Bunny Stream ; donne aussi les miniatures d\'une bibliothèque dont la pull zone ne peut pas être trouvée, par exemple une avec authentification par jeton. Une bibliothèque de cette liste n\'est pas recherchée.';
$string['pullzonesfound'] = 'Trouvées par le site et conservées dans son cache, qui est vidé lorsque les caches sont purgés. Copiez une ligne dans le champ pour la garder :';
$string['pullzonesinvalid'] = 'La ligne {$a->line} n\'indique pas une pull zone et sa bibliothèque sous la forme <code>hôte = id de la bibliothèque</code> : {$a->text}';
$string['rememberposition'] = 'Mémoriser la position';
$string['rememberposition_desc'] = 'La vidéo reprend là où la personne l\'a laissée.';
$string['remembersettings'] = 'Mémoriser les réglages de la personne';
$string['remembersettings_desc'] = 'Le lecteur conserve le volume, la vitesse et les sous-titres choisis par la personne pour la vidéo suivante.';
$string['showheatmap'] = 'Carte de chaleur';
$string['showheatmap_desc'] = 'Affiche sur la barre de progression les parties de la vidéo les plus regardées. Elle n\'est pas affichée avec les commandes compactes.';
$string['showspeed'] = 'Réglage de la vitesse de lecture';
$string['showspeed_desc'] = 'Affiche la commande pour changer la vitesse de lecture.';
$string['tokenkey'] = 'Clé d\'authentification par jeton';
$string['tokenkey_desc'] = 'La clé de l\'authentification par jeton de la vue intégrée de la bibliothèque vidéo (Bunny : Stream > la bibliothèque > Security). Lorsqu\'elle est définie, chaque adresse du lecteur est signée et expire ; laissez-la vide lorsque la bibliothèque n\'utilise pas l\'authentification par jeton.';
$string['tokenlifetime'] = 'Validité d\'une adresse signée';
$string['tokenlifetime_desc'] = 'Combien de temps une adresse signée du lecteur peut être ouverte après l\'affichage de la page.';

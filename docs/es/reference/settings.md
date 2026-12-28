---
title: "Ajustes"
summary: "Todos los ajustes del reproductor, su valor por defecto y el parámetro del reproductor de Bunny Stream que fija cada uno."
order: 10
---

Los ajustes están en **Administración del sitio > Extensiones > Módulos de Actividad > Smart URL > Extensiones**, en el botón de ajustes de **Reproductor de Bunny Stream** (`/admin/settings.php?section=modsmarturl_smarturlplayer_bunny`). La extensión no tiene tareas programadas. Se guardan en el componente `smarturlplayer_bunny`.

## Reproductor

| Ajuste | Nombre | Valores | Por defecto |
|---|---|---|---|
| **Dirección del reproductor** | `playerhost` | `player.mediadelivery.net`, `iframe.mediadelivery.net` | `player.mediadelivery.net` |

## Reproducción

Cada uno de estos ajustes admite **Lo que diga la biblioteca de vídeo** (por defecto, que no añade nada a la dirección), **Sí** (`true`) o **No** (`false`).

| Ajuste | Nombre | En la dirección del reproductor |
|---|---|---|
| **Reproducir automáticamente** | `autoplay` | `autoplay` |
| **Empezar sin sonido** | `muted` | `muted` |
| **Reproducir en bucle** | `loop` | `loop` |
| **Precargar** | `preload` | `preload` |
| **Reproducir dentro de la página en dispositivos móviles** | `playsinline` | `playsinline` |
| **Chromecast** | `chromecast` | `chromecast` |
| **Control de velocidad** | `showspeed` | `showSpeed` |
| **Recordar la posición** | `rememberposition` | `rememberPosition` |
| **Controles compactos** | `compactcontrols` | `compactControls` |
| **Mapa de calor** | `showheatmap` | `showHeatmap` |
| **Recordar los ajustes de la persona** | `remembersettings` | `rememberSettings` |
| **Limitar la calidad al tamaño del reproductor** | `levelcap` | `levelCap` |
| **Ocultar AirPlay** | `disableairplay` | `disableAirPlay` |
| **Mantener el reproductor en iPhone** | `disableiosplayer` | `disableIosPlayer` |

## Subtítulos

| Ajuste | Nombre | Valores | Por defecto | En la dirección del reproductor |
|---|---|---|---|---|
| **Subtítulos activados al empezar** | `captions` | **Ninguno**, **El idioma de la persona que lo ve** o un idioma | Ninguno | `captions` |
| **Usar los subtítulos automáticos** | `captionsauto` | Sí, no | No | `-auto` tras el idioma de `captions` |
| **Idioma del reproductor** | `interfacelanguage` | **Lo que diga la biblioteca de vídeo**, **El idioma de la persona que lo ve** o un idioma | Lo que diga la biblioteca de vídeo | `lang` |
| **Reproducción nativa** | `nativehls` | **Lo que diga la biblioteca de vídeo**, **Nunca**, **Cuando el navegador pueda**, **Solo en Safari** | Lo que diga la biblioteca de vídeo | `nativeHls` |

Con **El idioma de la persona que lo ve**, el reproductor toma el idioma de Moodle de cada persona, sin su variante: `es_mx` se envía como `es`.

## Bibliotecas de vídeo

| Ajuste | Nombre | Valores | Por defecto |
|---|---|---|---|
| **Encontrar las pull zones** | `discoverpullzones` | Sí, no | Sí |
| **Zonas de distribución de las bibliotecas** | `pullzones` | Una línea `<pull zone> = <id de la biblioteca>` | Vacío |
| **Clave de autenticación por token** | `tokenkey` | La clave de la biblioteca de vídeo | Vacío |
| **Validez de una dirección firmada** | `tokenlifetime` | Una duración, un minuto como mínimo | 1 hora |

Con **Encontrar las pull zones** activado, el sitio pregunta por la pull zone al reproductor del primer vídeo de una biblioteca que muestra, con un límite de tres segundos, y guarda la respuesta en la caché de Moodle. Una biblioteca cuya pull zone no se encuentra se vuelve a buscar un día después. Una biblioteca de la lista no se busca nunca.

Con una clave, la dirección del reproductor lleva `expires`, la hora Unix en que deja de funcionar, y `token`, el SHA-256 de la clave, el id del vídeo y `expires`.

## Página del reproductor

| Ajuste | Nombre | Valores | Por defecto |
|---|---|---|---|
| **Código al final del head** | `headcode` | HTML | Vacío |
| **Código al final del body** | `bodycode` | HTML | Vacío |

Vea [Añadir código junto al reproductor](page:guides/developers/add-code-next-to-the-player).

## Siempre en la dirección

La dirección es `https://<dirección del reproductor>/embed/<library>/<video>`, y conserva el momento de inicio del enlace como `t`. Lo que hace cada parámetro lo define Bunny en la [documentación de Bunny Stream](https://docs.bunny.net/docs/stream).

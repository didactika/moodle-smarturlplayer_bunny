---
title: "Añadir un vídeo de Bunny Stream"
summary: "Pegue el enlace de un vídeo en un Smart URL para que se reproduzca dentro del curso."
order: 10
---

**Quién:** un docente que puede añadir un Smart URL al curso. **Antes de empezar:** un administrador ha instalado la extensión. Tenga a mano el enlace del vídeo.

## Añadir el vídeo

1. Abra el curso, active el **Modo de edición**, pulse **Añadir contenido** en una sección y después **Actividad o recurso**.
2. Elija **Smart URL** y pulse **Añadir**.
3. Escriba el **Título** (1) de la actividad.
4. Pegue la dirección del vídeo en **Enlace** (2).

![La sección General de un Smart URL nuevo, con el Título (1) y el Enlace a un vídeo de Bunny Stream (2)](asset:es/add-video.png)

5. En **Apariencia**, deje **Vista del visor** (1) en **Automático** y **Origen de la portada** (2) en **Automática**.

![La sección Apariencia con la Vista del visor (1) en Automático y el Origen de la portada (2) en Automática](asset:es/appearance.png)

6. Pulse **Guardar cambios y volver al curso**.

## Resultado

Al entrar en la actividad se abre su página, donde el vídeo se reproduce con las opciones que ha fijado el sitio.

![La página de la actividad con el reproductor de Bunny Stream incrustado bajo el título Studio meeting](asset:es/video-page.png)

## La portada del vídeo

Cuando el sitio conoce la pull zone de la biblioteca de vídeo, Smart URL toma como portada el fichero `thumbnail.jpg` del vídeo en esa pull zone. Para verla en la página del curso, ponga **Vista en el curso** en **Tarjeta**.

> [!NOTE]
> Bunny puede guardar la miniatura de un vídeo con otro nombre, por ejemplo `thumbnail_a5dcb377.jpg`. La portada de un vídeo así se ve como una imagen rota. Ponga **Origen de la portada** en **Imagen subida** o **URL de imagen** y dé a la actividad su propia portada.

## Enlaces que se reproducen en el reproductor

| Enlace | Ejemplo |
|---|---|
| Enlace de inserción | `https://player.mediadelivery.net/embed/<library>/<video>` |
| Enlace de inserción del reproductor anterior | `https://iframe.mediadelivery.net/embed/<library>/<video>` |
| Enlace de reproducción | `https://player.mediadelivery.net/play/<library>/<video>`, `https://video.bunnycdn.com/play/<library>/<video>` |
| Un fichero del vídeo en su pull zone | `https://<pull zone>/<video>/play_720p.mp4`, cuando un administrador ha [indicado la pull zone](page:guides/administrators/set-up-the-player#reproducir-los-enlaces-de-una-pull-zone) |

Lo único que se toma del enlace, además del vídeo, es dónde empezar: `t=90`, `t=1m30s` o `t=00:01:30`. Todo lo demás de la dirección se descarta. Un enlace que no sea de un vídeo de Bunny Stream se trata como cualquier otro enlace de Smart URL.

## Dónde se muestra el reproductor

| Elección en la actividad | Qué ocurre |
|---|---|
| **Vista del visor**: Automático o Incrustado | El vídeo está en la página de la actividad |
| **Vista del visor**: Portada con botón | Se muestra la portada, y el reproductor se carga al seleccionarla |
| **Vista del visor**: Ventana de diálogo | El reproductor se abre en una ventana de diálogo |
| **Vista del visor**: Enlace externo | Solo un botón que abre el enlace |
| **Abrir en**: En el curso | El reproductor está en la página del curso |
| **Abrir en**: Sitio externo, Pestaña externa o Ventana externa | El enlace se abre en Bunny, sin los ajustes del sitio |

El resto del formulario se describe en [Añadir o cambiar un Smart URL](https://docs.didactika.org/es/plugins/mod-smarturl/guides/add-a-smart-url/).

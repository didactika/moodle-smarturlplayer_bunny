---
title: "Configurar el reproductor"
summary: "Elija cómo se comporta el reproductor de Bunny Stream en todos los vídeos del sitio, o deje de usarlo."
order: 10
---

**Quién:** quien administra el sitio. **Antes de empezar:** la extensión está [instalada](page:getting-started/installation).

## Abrir los ajustes

1. Vaya a **Administración del sitio > Extensiones > Módulos de Actividad > Smart URL > Extensiones**.
2. Compruebe que el interruptor (1) de **Reproductor de Bunny Stream** está activado.
3. Pulse su botón de ajustes (2).

![La página de extensiones de Smart URL con el interruptor de Reproductor de Bunny Stream (1) y su botón de ajustes (2)](asset:es/extensions.png)

La página de ajustes no aparece en el menú de la Administración del sitio: se llega a ella desde la página **Extensiones**.

## Hacer que los vídeos empiecen solos

Cada opción de reproducción empieza como **Lo que diga la biblioteca de vídeo**, que la deja a la configuración del reproductor de la biblioteca en Bunny. Los navegadores suelen bloquear un vídeo que empieza a reproducirse con sonido, así que fije las dos opciones siguientes.

1. En **Reproducción**, ponga **Reproducir automáticamente** (1) en **Sí**.
2. Ponga **Empezar sin sonido** (2) en **Sí**.
3. Pulse **Guardar cambios** al final de la página.

![Los ajustes de Reproducción con Reproducir automáticamente (1) y Empezar sin sonido (2) en Sí](asset:es/playback-settings.png)

Resultado esperado: al abrir un vídeo, empieza a reproducirse sin sonido, si el navegador lo permite.

## Reproducir los enlaces de una pull zone

Los enlaces de inserción y de reproducción indican la biblioteca de vídeo. Un enlace a un fichero de un vídeo en el CDN de su biblioteca solo indica la pull zone, así que hay que decir al sitio de qué biblioteca es.

1. En **Bibliotecas de vídeo**, deje activado **Encontrar las pull zones** (1), para que el sitio encuentre la pull zone de cada biblioteca para las portadas.
2. En **Zonas de distribución de las bibliotecas** (2), escriba una línea por biblioteca: `<pull zone> = <id de la biblioteca>`. La pull zone y el id de la biblioteca están en Bunny, en **Stream > la biblioteca > API**.
3. Pulse **Guardar cambios**.

![Los ajustes de bibliotecas con la búsqueda de pull zones (1), su campo (2) y la clave de autenticación por token (3)](asset:es/library-settings.png)

Resultado esperado: los enlaces de esas pull zones se reproducen en el reproductor. Debajo del campo, la página enumera las pull zones que el sitio ha encontrado por sí mismo; copie una línea al campo para conservarla cuando se purguen las cachés.

## Firmar las direcciones

Cuando una biblioteca tiene activada la **Embed view token authentication** (**Stream > la biblioteca > Security** en Bunny), pegue su clave en **Clave de autenticación por token** (3) y guarde. La clave se queda en el servidor y cada dirección del reproductor va firmada y caduca pasada la **Validez de una dirección firmada**, una hora por defecto.

> [!IMPORTANT]
> La clave es una para todo el sitio, y Bunny da a cada biblioteca la suya. La autenticación por token funciona para la biblioteca cuya clave se ha puesto.

## Otras opciones

Los ajustes están en cinco grupos: **Reproductor**, **Reproducción**, **Subtítulos**, **Bibliotecas de vídeo** y **Página del reproductor**. Cada uno se describe en [Ajustes](page:reference/settings). Un cambio guardado se aplica a todos los Smart URL con un enlace de Bunny Stream, antiguos y nuevos, la siguiente vez que se carga su página. El profesorado no puede cambiar estas opciones para una actividad.

## Dejar de usar el reproductor

1. Vaya a **Administración del sitio > Extensiones > Módulos de Actividad > Smart URL > Extensiones**.
2. Desactive el interruptor de **Reproductor de Bunny Stream**.

Resultado esperado: Smart URL trata los enlaces de Bunny Stream como enlaces corrientes, así que al abrir una actividad se va a la página del vídeo en Bunny. Los ajustes de la extensión se guardan para cuando vuelva a activarla.

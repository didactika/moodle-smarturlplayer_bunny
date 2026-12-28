---
title: "Añadir código junto al reproductor"
summary: "Muestre el reproductor dentro de una página del sitio que ejecute su código, y hable con él con player.js."
order: 10
---

**Quién:** quien administra el sitio junto con un desarrollador, ya que solo los administradores pueden escribir el código. **Antes de empezar:** la extensión está [instalada](page:getting-started/installation).

El reproductor de Bunny Stream viene del sitio de Bunny, así que ningún código de Moodle puede ir dentro de él. Cuando **Código al final del head** o **Código al final del body** tienen algo, la actividad muestra el reproductor dentro de `/mod/smarturl/media/player/bunny/embed.php`, una página del sitio que lleva ese código.

## Conectarse al reproductor

1. Abra los [ajustes](page:reference/settings) de la extensión y vaya a **Página del reproductor**.
2. Ponga los estilos o scripts para la cabecera en **Código al final del head** (1).
3. Ponga el código que se ejecuta después del reproductor en **Código al final del body** (2). Para el ejemplo siguiente, péguelo aquí.
4. Pulse **Guardar cambios**.

![Los ajustes de Página del reproductor con el código para el head (1) y el código para el body (2)](asset:es/page-code.png)

```html
<script src="https://assets.mediadelivery.net/playerjs/playerjs-latest.min.js"></script>
<script>
    window.sitePlayer = new playerjs.Player(document.querySelector('iframe'));
    sitePlayer.on('ready', () => {
        sitePlayer.on('play', () => console.log('Video playing'));
        sitePlayer.on('pause', () => console.log('Video paused'));
        sitePlayer.on('ended', () => console.log('Video ended'));
    });
</script>
```

5. Abra un Smart URL con un enlace de Bunny Stream.
6. En la consola del navegador, elija el marco de `embed.php` y ejecute `sitePlayer.mute(); sitePlayer.play()`.

Resultado esperado: el vídeo se reproduce y la consola muestra `Video playing`. `sitePlayer.pause()` muestra `Video paused`, y `sitePlayer.getCurrentTime(console.log)` da el segundo en que está el vídeo.

## Límites

- La página exige que la persona haya iniciado sesión, y su dirección lleva su clave de sesión: solo se abre desde una página del sitio que se le haya mostrado.
- Solo contiene la dirección de inserción de un vídeo de Bunny Stream, firmada cuando hay una clave de autenticación por token.
- El código sale tal como está escrito y se ejecuta en las páginas del sitio, como el HTML adicional de Moodle. Pegue solo código en el que confíe.
- Con los dos campos vacíos, el reproductor se incrusta directamente y la página no se usa.
- El script del ejemplo es de Bunny, y lo carga el navegador de quien ve el vídeo.

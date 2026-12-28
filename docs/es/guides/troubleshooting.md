---
title: "Solución de problemas"
summary: "Los problemas habituales con el reproductor, sus causas y sus soluciones."
order: 90
---

| Síntoma | Causa | Solución |
|---|---|---|
| Los ajustes del reproductor no tienen efecto | La extensión está desactivada | Active su interruptor en **Administración del sitio > Extensiones > Módulos de Actividad > Smart URL > Extensiones** |
| La página de ajustes no está en el menú de la Administración del sitio | Se llega a ella desde la lista de extensiones | Abra **Extensiones** y pulse el botón de ajustes de **Reproductor de Bunny Stream** |
| Un enlace de Bunny Stream se muestra como un enlace corriente | El enlace no es de una de las formas reconocidas, la extensión está desactivada o su pull zone no está indicada | Use un [enlace reconocido](page:guides/teachers/add-a-bunny-video#enlaces-que-se-reproducen-en-el-reproductor), o [indique la pull zone](page:guides/administrators/set-up-the-player#reproducir-los-enlaces-de-una-pull-zone) |
| El reproductor responde 403 | La biblioteca usa autenticación por token y la clave falta o es incorrecta, o la dirección firmada ha caducado | Revise la **Clave de autenticación por token** y recargue la actividad |
| La portada es una imagen rota | Bunny guarda la miniatura del vídeo con un nombre distinto de `thumbnail.jpg` | Ponga **Origen de la portada** en **Imagen subida** o **URL de imagen** |
| No hay portada | No se ha podido encontrar la pull zone de la biblioteca | [Indique la pull zone](page:guides/administrators/set-up-the-player#reproducir-los-enlaces-de-una-pull-zone) |
| La portada responde 403 al abrirla sola | Bunny puede rechazar los ficheros que no se piden desde una página | Dentro de Moodle se carga. Si la biblioteca solo permite algunos dominios, añada el de Moodle |
| El vídeo no empieza solo | El navegador ha bloqueado la reproducción automática con sonido | Ponga **Empezar sin sonido** en **Sí** junto con **Reproducir automáticamente** |
| Los subtítulos no se activan | El vídeo no tiene subtítulos en ese idioma, o **Usar los subtítulos automáticos** está activado y Bunny no los ha generado | Revise los subtítulos del vídeo en Bunny |
| La página del reproductor muestra un error sobre la sesión | La sesión de la persona ha terminado o ha cambiado | Recargue la actividad |
| El código de la página no se ejecuta | Los dos campos de código están vacíos, o el código tiene un error | Rellene un campo y mire la consola del navegador en el marco del reproductor |
| La extensión vuelve después de desinstalarla | Su carpeta no se borró | Borre la carpeta y desinstálela otra vez |

Para informar de un error, abra una [incidencia](https://github.com/didactika/moodle-smarturlplayer_bunny/issues) con las versiones de Moodle, PHP y Smart URL, el enlace del vídeo (los id de biblioteca y de vídeo se pueden cambiar) y lo que esperaba que ocurriera.

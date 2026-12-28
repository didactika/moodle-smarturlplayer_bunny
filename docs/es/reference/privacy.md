---
title: "Privacidad"
summary: "Lo que la extensión guarda sobre las personas y lo que sale del sitio cuando se muestra un vídeo."
order: 30
---

## Qué se guarda

Nada sobre las personas. La extensión no tiene tablas, preferencias de usuario ni tareas programadas. Guarda los ajustes del sitio, conserva en la caché de Moodle las pull zones que encuentra e implementa la API de privacidad de Moodle como una extensión que no almacena datos personales. No hay nada que exportar ni borrar de una persona.

## Qué sale del sitio

El vídeo lo sirve Bunny. Lo pide el navegador de quien lo ve, y el servidor de Moodle solo pide a Bunny la pull zone de una biblioteca.

| Petición | La envía | Cuándo | Qué lleva |
|---|---|---|---|
| El reproductor | El navegador, a la dirección del reproductor | Cuando se muestra un reproductor | El vídeo, los [ajustes](page:reference/settings) como parámetros y, con una clave, la firma |
| El idioma | Con el reproductor | Cuando un ajuste de idioma es **El idioma de la persona que lo ve** | El código de idioma de la persona |
| La portada | El navegador, a la pull zone (`b-cdn.net`) | Cuando Smart URL muestra la miniatura del vídeo como portada | El vídeo |
| La pull zone | El servidor de Moodle, a la dirección del reproductor | Una vez por biblioteca, con **Encontrar las pull zones** activado | La biblioteca y un vídeo de ella |

Como cualquier petición de un navegador, las del navegador entregan además a Bunny la dirección IP y los datos del navegador. Lo que Bunny hace con las peticiones lo determina su propia política de privacidad.

El [código de la página del reproductor](page:guides/developers/add-code-next-to-the-player) puede cargar más código y enviar datos a otros sitios: depende de lo que el sitio añada.

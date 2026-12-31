# Teraxis — theme hijo de DSS Theme Core

- Centro de fisioterapia en La Puebla de Cazalla (Sevilla).
- Local: `http://localhost:10014/` (Local by Flywheel, sitio `teraxis`) · WP-CLI: no.
- Diseño de partida: la web anterior con Salient + WPBakery. No se usa ningún módulo de Salient.
- Plugins: contact-form-7; Elementor cuando se vaya a maquetar (sin él, las páginas se pintan con las secciones de este theme).
- Prefijo propio: funciones `teraxis_`, clases CSS `.tx-` (el core usa `dss_` / `.dss-`).

El backend lo pone `dss-theme-core` (ver su `CLAUDE.md`). **No se edita el core desde aquí.**

## Estructura

```
functions.php              dss_config, datos de la clínica por defecto, limpieza de shortcodes de WPBakery en entradas y legales
inc/sections.php           secciones (dss_home_parts): campos y textos por defecto
inc/pages.php              qué secciones lleva cada página, menús, páginas requeridas y ajustes al activar
inc/services.php           textos y fotos de los 11 servicios, por slug de página
template-parts/home/*.php  una plantilla por sección; reutilizan los bloques del core
template-parts/footer.php  footer del core + lema y dirección
templates/sections.php     página interior por secciones
assets/css/theme.css       tokens --dss-* y estilos .tx-*
assets/js/theme.js         submenú plegable del menú móvil
```

- Servicio nuevo: página con su slug + entrada en `inc/services.php` + tarjeta en la sección `specialties`.
- Las fotos por defecto son IDs de la biblioteca de medios: el theme depende de esa base de datos.
- `page_hero` y `service` con campos vacíos toman los datos de la página en la que están (`teraxis_page_data()`).
- Portada y cabeceras usan fotos sin tinte; el titular va fuera de la foto (`.tx-hero`). Tipografía única: Figtree.
- Animaciones de entrada: mu-plugin `cdt-block-reveal.php` (fuera del theme, hay que subirlo aparte); selectores propios en `functions.php`.
- Los textos de servicios, portada y "Sobre nosotros" salen del theme, no del editor; al maquetar una página con Elementor manda Elementor.

## Convenciones

- Escapar toda salida. Comentarios en español. Colores por tokens.
- Breakpoints: móvil base, `min-width: 768px`, `1024px`.
- Al cambiar CSS/JS, subir `Version` en `style.css`.

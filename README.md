# Home principal — Universidad Laica Eloy Alfaro de Manabí (ULEAM)

Reestructuración de [www.uleam.edu.ec](https://www.uleam.edu.ec/) en WordPress con tema propio `home-uleam`.

- [1. Estado y arranque](#1-estado-y-arranque)
- [2. La web actual](#2-la-web-actual)
- [3. Diseño del nuevo Home](#3-diseño-del-nuevo-home)
- [4. Contenido](#4-contenido)
- [5. Fases](#5-fases)
- [6. Librerías y movimiento](#6-librerías-y-movimiento)
- [7. Pendientes](#7-pendientes)
- [Identidad visual](#identidad-visual)

## 1. Estado y arranque

| | |
|---|---|
| Local | `./arrancar.sh` / `./detener.sh` → http://localhost:8003 (MariaDB 3311, contenedor `home-mariadb`) |
| Accesos | `credenciales.txt` (no se lee ni se sube) |
| Código propio | solo `wordpress-7.1.3/wp-content/themes/home-uleam/` |
| Publicación | `despliegue/DESPLIEGUE.md` (sin ensayar, dominio por confirmar) |
| Contenido copiado | `../respaldos/home/` (fuera de git) |

El Home es el único sitio de la Uleam con **portada y menú propios**; el administrador sigue el estándar de las
direcciones. Estilo inspirado en los patrones de [ecotec.edu.ec](https://ecotec.edu.ec/), sin copiar marca, textos ni código.

## 2. La web actual

WordPress con tema `Principal` y Elementor. 255 páginas, 6.251 noticias, 23.124 archivos.

**⚠ Seguridad:** `comunicados-judiciales` tiene texto oculto sobre casinos y un enlace a un sitio de apuestas
(`<div>` de 1 px de alto). Indica que la web en producción fue comprometida: hay que avisar a quien la administra.
Ese texto no se carga en el sitio nuevo.

| Problema | Detalle |
|---|---|
| Navegación | El menú está oculto en un botón flotante |
| Peso | Los 12 banners suman unos 48 MB |
| Móvil | El banner queda diminuto e ilegible; 25 iconos en una columna |
| Accesibilidad | Iconos sin teclado, textos alternativos genéricos ("banner") |
| Contenido viejo | Eventos y agenda de 2019, "Oferta 2022", copyright 2020, página `prueba-2` en el menú |
| Enlaces | Radio con 404, `agenda2035.ec` no resuelve, dos opciones de Bienestar en `#`, una de Revistas lleva a una noticia ajena |
| SEO | Sin meta descripción ni Open Graph |

## 3. Diseño del nuevo Home

### Primera pantalla
```
┌──────────────────────────────────────────────────────────────────────────────┐
│ Sedes                       Aulas virtuales · Estudiantes y servidores ▾ · redes │  barra azul noche
├──────────────────────────────────────────────────────────────────────────────┤
│ LOGO   Estudia ▾  Vida universitaria ▾  Investigación ▾  La Uleam ▾  Transparencia ▾   🔍  (Admisión) │
├──────────────────────────────────────────────────────────────────────────────┤
│  ETIQUETA                                                                      │
│  TITULAR GRANDE                                      personas recortadas       │  fondo azul
│  Párrafo corto                                                                 │  con luz animada
│  ( Botón blanco )                                                              │
│  ▬ ▫ ▫  ⏸                                                              ‹  ›    │
├──────────────────────────────────────────────────────────────────────────────┤
│  Destacados: los banners vigentes en carrusel                                  │
└──────────────────────────────────────────────────────────────────────────────┘
```
- **Hero:** tipo "Slide" de wp-admin (etiqueta, título, texto, botón, imagen de frente, lado). Sin imagen destacada, el
  fondo es el azul animado; con imagen destacada, la foto.
- Titular en Montserrat 800 (única excepción a los pesos 400 y 600).
- Fotos de personas: `../FotosUleam` (autorizadas para la portada, confirmado el 8-12-2026), en WebP transparente.
- Móvil: texto arriba, foto debajo; menú en panel plegable.

### Cómo se edita (wp-admin)
| Qué | Dónde |
|---|---|
| Slides del hero (textos, botón, persona, foto de fondo, orden) | Slides del hero |
| Mega-menú (opciones, descripción e icono) | Apariencia → Menús → «Principal». La descripción se activa en «Opciones de pantalla» |
| Sedes y accesos de la barra superior | Apariencia → Menús → «Sedes» y «Barra superior» |
| Botón «Admisión», logo blanco, redes | Personalizar → Configuración del sitio → Contacto y redes |
| Destacados | Páginas → «Contenido de la portada» (galería; cada imagen con su enlace) |

La cabecera usa el emblema blanco oficial de la web actual y el nombre en texto, porque no hay un logo horizontal blanco
publicado. Si la Uleam entrega uno, se sube en «Logo blanco para la cabecera azul».

**Enlaces provisionales:** las páginas aún no migradas apuntan a `www.uleam.edu.ec` (fase 7).

### Sección "Nuestra visión" (bajo el hero)
10 fotos de noticias que salen del centro, flotan, siguen al puntero y suben a distinta velocidad con el scroll; frase de
la Visión por palabras; 8 accesos con iconos grandes de Lucide que se dibujan, giran y reaccionan al puntero. Botón de
pausa; con "reducir movimiento" o sin JavaScript es una rejilla quieta. Se edita en «Contenido de la portada» (frase y
galería) y en Apariencia → Menús → «Accesos rápidos» (iconos y enlaces).

### Resto de la portada
| # | Bloque | Contenido |
|---|---|---|
| 1 | Accesos rápidos | Los 25 actuales: 8 destacados y el resto en pestañas (Académico, Sistemas, Servicios) |
| 2 | Oferta académica | Pregrado, Admisión, Carreras técnicas, Postgrados |
| 3 | Noticias | Una destacada y lista (entradas normales de WordPress) |
| 4 | Convocatorias, concursos y eventos | |
| 5 | Educación continua y videos | |
| 6 | Ubicación | El mapa carga al pulsar |
| 7 | Pie | Columnas, Transparencia, contacto y redes |

Un bloque sin contenido se oculta o dice "Contenido pendiente". No se inventan cifras ni textos.

## 4. Contenido

### Mega-menú
| Entrada | Opción | Destino actual |
|---|---|---|
| **Estudia** | Pregrado | `/oferta-academica-2022/` |
| | Admisión | `admision.uleam.edu.ec` |
| | Carreras técnicas | `carreras.uleam.edu.ec/uaftt/` |
| | Postgrados | `postcri.uleam.edu.ec` |
| | Vicerrectorado Académico | `viceacademico.uleam.edu.ec` |
| **Vida universitaria** | Bienestar universitario | ver "Ventanas" |
| | Aulas virtuales | ver "Ventanas" |
| | Bibliotecas | ver "Ventanas" |
| | Sustentaciones de postgrado | `/cronograma-de-sustentaciones-de-postgrado/` |
| | Servicios en línea | `/servicios-en-linea/` |
| **Investigación y Vinculación** | Investigación | `departamentos.uleam.edu.ec/investigacion/` |
| | Vinculación | `departamentos.uleam.edu.ec/vinculacion-colectividad/` |
| | Revistas y editorial | ver "Ventanas" |
| | Instituto de Neurociencias | `/instituto-de-neurociencias/` |
| | Laboratorio CESECCA | `departamentos.uleam.edu.ec/cesecca/` |
| | Simposios y esculturas | `/simposios-internacionales/`, `/esculturas/` |
| **La Uleam** | Misión y Visión | `/mision-y-vision-uleam/` |
| | Autoridades | `/autoridades-periodo-2021-2026/`, `/autoridades-academicas/` |
| | Estructura orgánica | `/estructura-organica-interna-2026/` |
| | PEDI 2026-2030 | `/plan-estrategico-institucional-2026-2030/` |
| | Himno, Bandera, Escudo, Logos | `/himno-institucional/`, `/bandera/`, `/escudo-institucional/`, `/logos-uleam/` |
| | Direcciones institucionales | `/direcciones-institucionales/` |
| **Transparencia** | Ley de Transparencia | `departamentos.uleam.edu.ec/leydetransparenciapublica/` |
| | Reglamentos, Políticas, Archivo histórico, CES, CEAACES | `/normativa-legal/` y subpáginas |
| | Procesos electorales | `/procesos-electorales-uleam/` |
| | Concursos de méritos y oposición | `/concurso-de-merito-y-oposicion/` |
| | Comunicados judiciales | `/comunicados-judiciales/` (limpiar spam) |
| | Código de ética | `/codigo-de-etica-uleam/` |

Las rutas con `/` son de `www.uleam.edu.ec`. Los sistemas y subdominios quedan como enlaces externos.

### Accesos rápidos de la portada actual (25)
| Acceso | Destino |
|---|---|
| Procesos electorales | `/procesos-electorales-uleam/` |
| Concurso de mérito y oposición | `/concurso-de-merito-y-oposicion/` |
| Vinculación | `departamentos.uleam.edu.ec/vinculacion-colectividad/` |
| Bienestar universitario | ventana |
| Aulas virtuales | ventana |
| Bibliotecas | ventana |
| Revistas académicas | ventana |
| Agenda de eventos | ventana |
| Editorial universitaria | ventana |
| Investigación | `departamentos.uleam.edu.ec/investigacion/` |
| Correo institucional | `office.com` |
| Graduados | `departamentos.uleam.edu.ec/seguimiento-graduados/` |
| Sistema de talento humano | `apptalentohumano.uleam.edu.ec` |
| Sistema de gestión académica | `sga.uleam.edu.ec` |
| Comunicados judiciales | `/comunicados-judiciales/` |
| Laboratorio CESECCA | `departamentos.uleam.edu.ec/cesecca/` |
| Revista digital informativa | `/revista-digital-informativa-uleam/` |
| Manuales de procedimientos | `dgacweb.uleam.edu.ec/gestion-de-procesos/` |
| Aseguramiento de la calidad | `departamentos.uleam.edu.ec/gestion-aseguramiento-calidad/` |
| Servicios (CIINFOTUR, Consultorio, CESECCA) | `/servicios-2/` |
| SIOT, Observatorio Territorial | `siot.uleam.edu.ec` |
| Simposio de escultores | `/esculturas/` |
| Simposios internacionales | `/simposios-internacionales/` |
| Consultorio jurídico gratuito | `departamentos.uleam.edu.ec/consultoriojuridico/contactos/` |
| Oferta académica | ventana |

### Ventanas de la portada actual
| Ventana | Enlaces |
|---|---|
| Aulas virtuales | Pregrado `aulavirtual.uleam.edu.ec` · DANU `danuvirtual.uleam.edu.ec` · Postgrado `moodlepostgrado.uleam.edu.ec` · Idiomas `moodleidiomas.uleam.edu.ec` |
| Bibliotecas | [ProQuest](https://www.proquest.com/?accountid=151317) · [Scopus](https://www.scopus.com/home.uri) · [Dialnet](https://dialnet.unirioja.es/revistas/editor/27946) · [vLex](https://login.vlex.com/session/auth/active-directory) · [eLibro](https://elibro.net/es/lc/uleam/inicio) |
| Revistas | `/suplementos-cica/` · `refcale.uleam.edu.ec` · `revistas.uleam.edu.ec/index.php/business_science` · `revistas.uleam.edu.ec/index.php/uleam_bahia_magazine` |
| Editorial | `libros.uleam.edu.ec` · `publicacionescd.uleam.edu.ec` |
| Agenda | Agenda 2019 · Sustentaciones de postgrado · Agenda 2035 (roto) |
| Oferta | Pregrado · Admisión · Carreras técnicas · Postgrado |
| Bienestar | Admisión y nivelación · Salud preventiva · Desarrollo humano · Manuales y normativas · Uleam Club · Bienestar al Día (en `departamentos.uleam.edu.ec/bienestar/`) · Servicios universitarios y Deporte (sin enlace) |

### Banners actuales (pasan a "Destacados")
Encuesta de calidad, Código de ética, PEDI 2026-2030, Convocatoria de revista de economía, Revista Uleam 360°,
Concurso nacional IoT, Oferta de pregrado, Sexualidad sin misterios, Autoridades académicas, Instituto de
Neurociencias, Mapa de ubicaciones, Vinculación y emprendimiento.

### Direcciones institucionales
Órgano Colegiado Superior; Secretaría General, Procuraduría, Bienestar Admisión y Nivelación, Comunicación,
Administrativa, Financiera, Talento Humano, Informática, Planeamiento, Infraestructura (técnico), Planificación y Gestión
Académica, Aseguramiento de la Calidad, Investigación, Vinculación, Postgrados y Cooperación, Observatorio Territorial,
EP Uleam y EP de Estudios y Construcciones. Cada una enlaza a su subdominio.

### Redes y contacto
[Facebook](https://www.facebook.com/UleamEc/) · [X](https://twitter.com/UleamEcuador) ·
[YouTube](https://www.youtube.com/channel/UCOferC0PjpEUegrVq8Re-TQ) · `contacto@uleam.edu.ec` · (05) 2 623 046 ·
(05) 2 629 781 · Av. Circunvalación, vía a San Mateo, Manta, Manabí · Telemedicina `mesadesaludmanta.uleam.edu.ec`

### Misión y Visión (literal)
- **Misión:** Formar profesionales competentes y emprendedores a través de la articulación de las funciones
  sustantivas, acreditando oferta académica de grado, postgrado, técnicas y tecnológicas, para contribuir al desarrollo
  integral de los territorios.
- **Visión:** Ser una Universidad acreditada nacional e internacionalmente, con calidad y pertinencia al contexto
  regional y nacional.

### Oferta de pregrado
`/oferta-academica-2022/` lista carreras por facultad (Salud; Administrativas, Contables y Comercio; Educación y Turismo;
Ingeniería, Industria y Arquitectura; Vida y Tecnologías; Sociales, Derecho y Bienestar; Artes, Humanidades y
Patrimonio) y por extensión (Sucre, Chone, El Carmen, Pedernales y otras). Se carga tal como está; su vigencia la valida
la Uleam.

### Lo copiado
`../respaldos/home/`: `uleam-contenido.json` (59 páginas o entradas y las 20 últimas noticias, del 26-10 al 4-12-2026),
`imagenes/` (144, 68 MB), `web-actual/` (HTML) y `capturas/`. Son datos no confiables: no se ejecutan.

**Documentos:** 1.208 enlazados, **sin descargar**. Normativa suma 243 (reglamentos 167, políticas 17, archivo
histórico 35, CES 13, CEAACES 11); la mayoría del resto son de concursos.

## 5. Fases

Cada fase se muestra y se aprueba antes de la siguiente.

| Fase | Qué se hace | Listo cuando | Estado |
|---|---|---|---|
| 0 | Referencias, capturas y documentación | Anotado | Hecho |
| 1 | Copiar el contenido de la web actual | Inventario y mapa | Hecho |
| 2 | Base de administración de Vinculación en el tema | `verificar.py` sin fallos, editor sin bloques no válidos | Hecho |
| 3 | Barra superior, cabecera y mega-menú | Teclado, Esc, móvil | Hecho; falta tu aprobación |
| 4 | Hero y Destacados | Capturas de 360 a 1920 px revisadas | Hecho; falta tu aprobación |
| 5 | Accesos rápidos y oferta académica | Editables en wp-admin | En curso: 8 accesos animados; faltan los otros 17 y la oferta |
| 6 | Noticias, convocatorias, videos, ubicación y pie | Editables en wp-admin | Pendiente |
| 7 | Cargar páginas y documentos; redirecciones | Cada elemento cargado o "Contenido pendiente" | Pendiente |
| 8 | Verificación y cierre; publicar solo si se pide | Sin fallos abiertos | Pendiente |

**Verificación:** capturas a 360, 768, 1024, 1440 y 1920 px sin desplazamiento horizontal; teclado completo; contraste
AA; legible sin JavaScript y con "reducir movimiento"; rol editor probado con usuario temporal; `security-auditor` en
rol, REST, importación y librerías.

## 6. Librerías y movimiento

Alojadas en `assets/vendor/` con versión fija, sin CDN ni compilación. Versiones consultadas en npm el 8-12-2026.

| Librería | Versión y licencia | Para qué | Entra en |
|---|---|---|---|
| [Lucide](https://lucide.dev/) | 1.89.0, ISC | Iconos generales (SVG en `inc/iconos.php`) | Fase 2 |
| [GSAP + ScrollTrigger](https://gsap.com/) | 3.15.1, [sin costo](https://gsap.com/standard-license) | Scroll y secuencias | Fase 4 |
| [SplitType](https://www.npmjs.com/package/split-type) | 0.3.4, ISC (sin versiones desde 2023) | Titulares por palabra | Fase 4 |
| [Lenis](https://lenis.darkroom.engineering/) | 1.3.30, MIT | Scroll suave en escritorio | Fase 4 |
| [Lordicon](https://lordicon.com/) | 3.0.2; iconos gratis con [atribución](https://lordicon.com/docs/license/free) | Iconos animados de accesos | Fase 5 |
| lottie-web | 5.13.0, MIT | Reproductor para Lordicon y LottieFiles | Fase 5 |
| [LottieFiles](https://lottiefiles.com/) | Licencia por animación | Ilustraciones | Fase 5 |
| [Anime.js](https://animejs.com/) | 4.5.0, MIT | Trazo de los iconos | En uso |
| CSS nativo y Montserrat | — | Transiciones, fondo animado, tipografía | Todo |

Reglas: GSAP para scroll y Anime.js para microinteracciones, nunca sobre el mismo elemento; contenido visible aunque
falle el JavaScript; `prefers-reduced-motion` desactiva todo; titulares divididos por palabra, no por letra; quien edita
elige iconos de un catálogo y no sube JSON.

## 7. Pendientes

- Avisar del spam a quien administra la web actual.
- Decidir qué documentos se traen (recomendado: solo los 243 de normativa).
- Confirmar que las fotos de noticias de la sección «Nuestra visión» (personas identificables) pueden usarse en portada.
- **Seguridad en otros sitios:** Vinculación, Talento Humano y Secretaría tienen el mismo código por el que el rol editor
  podía inyectar scripts (`seguridad-contenido.php`, `horario.js`, `chatbot.js`). En el Home ya está corregido.
- Leer los términos vigentes de Lordicon antes de la fase 5 (si no encajan, se animan los SVG de Lucide).
- Responsable que valida y dominio; confirmar que el correo del sitio es `contacto@uleam.edu.ec` (el de la web actual).
- Texto del slide «Postgrados» (hoy sin párrafo).
- El bloque `[accesos]` provisional salió de la portada; vuelve rehecho en la fase 5.

## Identidad visual

Según la guía *Aplicación de nueva gráfica institucional* de la ULEAM. El tema `home-uleam` define los colores una sola vez, como variables CSS en `wordpress-7.1.3/wp-content/themes/home-uleam/assets/css/01-base.css`; el resto del CSS solo usa las variables.

### Tipografía

Familia oficial: [Montserrat](https://fonts.google.com/specimen/Montserrat), solo dos pesos (se carga desde Google Fonts en `inc/recursos.php`).

| Peso | Uso |
|------|-----|
| Regular (`400`) | Cuerpo de texto, párrafos, descripciones |
| SemiBold (`600`) | Títulos, subtítulos, énfasis, botones, menús |

### Azules institucionales (80 % de predominancia)

| Vista | Variable | Hex | RGB | CMYK | Rol |
|-------|----------|-----|-----|------|-----|
| ![](https://placehold.co/48x24/005689/005689) | `--azul` | `#005689` | `0, 86, 137` | `95, 63, 22, 7` | Principal: barra superior, botones, títulos, fondos |
| ![](https://placehold.co/48x24/004499/004499) | `--azul-osc` | `#004499` | `0, 68, 153` | `100, 77, 3, 0` | Azul profundo: hover, pie, tipografía fuerte |
| ![](https://placehold.co/48x24/0059A8/0059A8) | `--azul-medio` | `#0059A8` | `0, 89, 168` | `94, 64, 0, 0` | Azul medio: enlaces |
| ![](https://placehold.co/48x24/46A4FF/46A4FF) | `--azul-claro` | `#46A4FF` | `70, 164, 255` | `65, 29, 0, 0` | Azul claro: acentos web, foco de teclado |

`--azul-cl` (`#E6F0F8`) es un tinte claro derivado del azul principal, solo para fondos de tarjetas y secciones; no forma parte de la guía.

`--azul-noche` (`#07235C`) y `--azul-rey` (`#0B3D9E`) son tonos profundos derivados de los azules institucionales, usados juntos como degradado `--grad-azul` en las bandas oscuras: barra superior, banner de las páginas internas, tarjeta del horario, perfil destacado y pie. No forman parte de la guía.

### Colores de apoyo (20 % cromática secundaria)

Úsalos con moderación (máx. ~20 % de la composición).

| Vista | Variable | Hex | RGB | CMYK | Uso permitido |
|-------|----------|-----|-----|------|---------------|
| ![](https://placehold.co/48x24/DB1D1F/DB1D1F) | `--rojo` | `#DB1D1F` | `219, 29, 31` | `5, 97, 93, 0` | Apoyo 3: iconos, bordes, indicador de página activa, texto (4.99:1 sobre blanco) |
| ![](https://placehold.co/48x24/B11719/B11719) | `--rojo-osc` | `#B11719` | `177, 23, 25` | `20, 100, 97, 13` | Apoyo 2: antetítulos y etiquetas pequeñas, fondos con texto blanco (6.99:1) |
| ![](https://placehold.co/48x24/FF0000/FF0000) | `--rojo-claro` | `#FF0000` | `255, 0, 0` | `0, 95, 91, 0` | Apoyo 1: **solo decorativo** (líneas, franjas); 4.00:1, no para texto pequeño |

> Nunca combinar rojo y azul institucional como texto/fondo: el contraste no supera 2.3:1.

| Elemento | Color |
|----------|-------|
| Cabecera, menú, botones, enlaces, títulos, fondos | Azules (80 %) |
| Antetítulos de sección (`.kicker`) | `--rojo-osc` |
| Indicador de la página activa en el menú, iconos de título | `--rojo` |
| Línea bajo los títulos (`.titulo::after`) | Degradado `--rojo` → `--rojo-claro` |

```css
:root {
  --azul:#005689; --azul-osc:#004499; --azul-medio:#0059A8; --azul-claro:#46A4FF;
  --rojo:#DB1D1F; --rojo-osc:#B11719; --rojo-claro:#FF0000;
  --font-uleam:"Montserrat",system-ui,sans-serif;
}
```

### Colores por facultad (complementarios)

Solo para piezas propias de cada facultad; no se usan en el sitio. Los hex se extrajeron de la guía visual: si la institución publica valores oficiales distintos, actualizar.

| Vista | Hex | Facultad |
|-------|-----|----------|
| ![](https://placehold.co/48x24/E84E2F/E84E2F) | `#E84E2F` | Educación y Turismo |
| ![](https://placehold.co/48x24/39BBD8/39BBD8) | `#39BBD8` | Ciencias de la Salud |
| ![](https://placehold.co/48x24/309947/309947) | `#309947` | Ciencias de la Vida y Tecnología de la Información |
| ![](https://placehold.co/48x24/633252/633252) | `#633252` | Artes, Humanidades y Patrimonio |
| ![](https://placehold.co/48x24/035685/035685) | `#035685` | Ciencias Administrativas, Contables y Comercio |
| ![](https://placehold.co/48x24/A73145/A73145) | `#A73145` | Ciencias Sociales |
| ![](https://placehold.co/48x24/3C4A93/3C4A93) | `#3C4A93` | Ingeniería, Industria y Construcción |

Fuente: manual de aplicación de nueva gráfica institucional (ULEAM).

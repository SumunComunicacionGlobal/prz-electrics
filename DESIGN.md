# DESIGN.md

Sistema de diseño de PRZ Electric y su equivalencia entre Figma y WordPress. Fuente de verdad del diseño: archivo de Figma «PZR» (páginas 🌈 Style Guide & Brand Identity, ❖ Components y ❖ Parts). Este documento dice qué variable de Figma corresponde a qué preset de `theme.json` y a qué variable CSS. [AGENTS.md](AGENTS.md) explica cómo trabajar con los archivos del theme.

Regla general: si un valor existe como variable en Figma, en WordPress se usa su preset o token. Nunca se escriben hex, px o tamaños sueltos en plantillas, patrones o CSS. Si falta un valor, se añade primero en Figma y después aquí y en `theme.json`.

## Cómo se nombra

- Una variable de Figma `Grupo/nombre` pasa a slug en minúsculas y con guiones: `Primary/80` → `primary-80`, `Feedback/Warning` → `feedback-warning`.
- Las comas de Figma pasan a guion: `border/radius-1,5` → `1-5`.
- Los colores y tamaños elegibles en el editor son **presets** (`settings.color.palette`, `settings.typography.fontSizes`, `settings.shadow.presets`). Generan `--wp--preset--<tipo>--<slug>`.
- Los tokens semánticos y de componente que no se eligen en el editor van en **`settings.custom`**. Generan `--wp--custom--<grupo>--<nombre>`.
- En atributos de bloque se usa la forma corta: `var:preset|color|primary-80`.
- Espaciados, retícula y layout (`settings.spacing`, `custom.layout`) son los del starter theme y no se documentan aquí.

## Colecciones de Figma

| Colección Figma | Modos | Dónde va en WordPress |
| --- | --- | --- |
| `0. Primitives` | Desktop, UX | Radios → `custom.border-radius` |
| `1. Colors` | Light | `color.palette` |
| `2. Typography` | Desktop, Mobile | `fontFamilies`, `fontSizes` (fluidos entre Mobile y Desktop) y pesos en `styles` |
| `4. Tokens` | Desktop | Colores semánticos en `palette`; tokens de componente en `custom` |
| Estilos de texto | — | `styles.elements` (h1–h6, button, caption, link) y estilos de bloque |
| Estilos de efecto | — | `shadow.presets` |
| Estilos de color (degradados) | — | `color.gradients` |

## Color

### Paleta (`1. Colors`)

| Figma | Valor | Slug `theme.json` | CSS |
| --- | --- | --- | --- |
| `Primary/10` | `#8DFFC1` | `primary-10` | `--wp--preset--color--primary-10` |
| `Primary/30` | `#05DD96` | `primary-30` | `--wp--preset--color--primary-30` |
| `Primary/primary` | `#00645A` | `primary` | `--wp--preset--color--primary` |
| `Primary/80` | `#0F3B36` | `primary-80` | `--wp--preset--color--primary-80` |
| `Primary/100` | `#042622` | `primary-100` | `--wp--preset--color--primary-100` |
| `Neutral/White` | `#FFFFFF` | `neutral-white` | `--wp--preset--color--neutral-white` |
| `Neutral/10` | `#F8F9FA` | `neutral-10` | `--wp--preset--color--neutral-10` |
| `Neutral/20` | `#E9ECEF` | `neutral-20` | `--wp--preset--color--neutral-20` |
| `Neutral/30` | `#DEE2E6` | `neutral-30` | `--wp--preset--color--neutral-30` |
| `Neutral/40` | `#CED4DA` | `neutral-40` | `--wp--preset--color--neutral-40` |
| `Neutral/50` | `#ADB5BD` | `neutral-50` | `--wp--preset--color--neutral-50` |
| `Neutral/60` | `#6C757D` | `neutral-60` | `--wp--preset--color--neutral-60` |
| `Neutral/70` | `#495057` | `neutral-70` | `--wp--preset--color--neutral-70` |
| `Neutral/80` | `#343A40` | `neutral-80` | `--wp--preset--color--neutral-80` |
| `Neutral/90` | `#212529` | `neutral-90` | `--wp--preset--color--neutral-90` |
| `Neutral/100` | `#1A1A1A` | `neutral-100` | `--wp--preset--color--neutral-100` |
| `Neutral/Black` | `#000000` | `neutral-black` | `--wp--preset--color--neutral-black` |
| `Feedback/Warning` | `#FFD11C` | `feedback-warning` | `--wp--preset--color--feedback-warning` |
| `Feedback/Error` | `#FF0000` | `feedback-error` | `--wp--preset--color--feedback-error` |
| `Feedback/Info` | `#3CB4FA` | `feedback-info` | `--wp--preset--color--feedback-info` |
| `Feedback/Success` | `#2DAB66` | `feedback-success` | `--wp--preset--color--feedback-success` |

### Colores semánticos (`4. Tokens` → `Color/*`)

Van también en la paleta, al principio, para que el editor ofrezca primero el rol y no el tono. Su valor es la variable del primitivo, no el hex.

| Figma | Alias de | Slug | Uso |
| --- | --- | --- | --- |
| `Color/background` | `Neutral/10` | `background` | Fondo de página (no es blanco puro) |
| `Color/foreground` | `Neutral/100` | `foreground` | Texto principal y títulos |
| `Color/foreground-medium` | `Neutral/60` | `foreground-medium` | Texto secundario, metadatos |
| `Color/foreground-invert` | `Neutral/White` | `foreground-invert` | Texto sobre fondos oscuros o de marca |
| `Color/link` | `Primary/primary` | `custom.color.link` | Enlaces (`--wp--custom--color--link`) |
| `Color/link-hover` | `Primary/80` | `custom.color.link-hover` | Enlaces en hover |

### Degradados (estilos de color)

| Figma | Paradas | Slug |
| --- | --- | --- |
| `Gradients/Linear` | `primary-10` 0% → `primary-30` 30% → `primary` 75% → `primary-80` 100% | `linear` |
| `Gradients/Card-color` | `primary` 40% → `primary-80` 100% | `card-color` |
| `Gradients/Radial` | `primary-10` 0% → `primary-30` 28% → `primary` 52% → `primary-80` 76% → `primary-100` 100% | `radial` |

Ángulos tomados del Figma: Linear 90deg (izquierda a derecha), Card-color unos 123deg (revisar visualmente), Radial elíptico centrado. Las paradas usan las variables de color, no hex.

## Tipografía

### Familias

| Figma | Valor | Slug | CSS |
| --- | --- | --- | --- |
| `font-family/main` | NewBlack Typeface | `main` | `--wp--preset--font-family--main` |
| `font-family/heading` | → `main` | (no se crea; títulos usan `main`) | — |
| `font-family/quote` | → `main` | (no se crea; citas usan `main`) | — |

Archivos en `assets/fonts/` (woff2 declarados en `fontFace`; los `.ttf` son el original): UltraLight 200, Light 300, Regular 400, Medium 500 y Bold 700, pesos leídos de las propias fuentes. No hay archivo Light Italic: la cita (`Body/Quote`) usa la cursiva sintética del navegador hasta que se añada.

### Tamaños (`2. Typography`)

Los que cambian entre Mobile y Desktop son fluidos con `clamp()`, interpolando entre 360px (Mobile) y 1512px (Desktop) de ancho de pantalla.

| Figma | Mobile | Desktop | Slug | Valor `theme.json` |
| --- | --- | --- | --- | --- |
| `font-size/display` | 56 | 80 | `display` | `clamp(3.5rem, 3.0313rem + 2.0833vw, 5rem)` |
| `font-size/heading-1` | 48 | 64 | `heading-1` | `clamp(3rem, 2.6875rem + 1.3889vw, 4rem)` |
| `font-size/heading-2` | 40 | 48 | `heading-2` | `clamp(2.5rem, 2.3438rem + 0.6944vw, 3rem)` |
| `font-size/heading-3` | 32 | 32 | `heading-3` | `2rem` |
| `font-size/heading-4` | 24 | 24 | `heading-4` | `1.5rem` |
| `font-size/heading-5` | 20 | 20 | `heading-5` | `1.25rem` |
| `font-size/heading-6` | 18 | 18 | `heading-6` | `1.125rem` |
| `font-size/big` | 20 | 20 | `big` | `1.25rem` |
| `font-size/quote` | 24 | 24 | `quote` | `1.5rem` |
| `font-size/body` | 16 | 16 | `body` | `1rem` |
| `font-size/small` | 14 | 14 | `small` | `0.875rem` |
| `font-size/caption` | 12 | 12 | `caption` | `0.75rem` |

`fluid` de WordPress queda desactivado: los `clamp()` se escriben a mano para que coincidan exactamente con Figma.

### Estilos de texto → elementos y bloques

| Estilo Figma | Tamaño | Peso | Interlineado | Otros | Destino en `theme.json` |
| --- | --- | --- | --- | --- | --- |
| `Display/1` | `display` | UltraLight 200 (Mobile: Light) | 1 | — | Estilo de bloque `is-style-display` en `core/heading` |
| `Heading/H1` | `heading-1` | Light | 1 | — | `styles.elements.h1` |
| `Heading/H2` | `heading-2` | Medium | 1 | — | `styles.elements.h2` |
| `Heading/H3` | `heading-3` | Bold | 1 | — | `styles.elements.h3` |
| `Heading/H4` | `heading-4` | Medium | 1 | — | `styles.elements.h4` |
| `Heading/H5` | `heading-5` | Medium | 1.2 | — | `styles.elements.h5` |
| `Heading/H6` | `heading-6` | Bold | 1.2 | — | `styles.elements.h6` |
| `Body/Big` | `big` | Medium | 1.2 | — | Estilo de bloque `is-style-big` en `core/paragraph` |
| `Body/Quote` | `quote` | Light Italic | 1.2 | — | `styles.blocks.core/quote` |
| `Body/Body` | `body` | Regular | 1.5 | — | `styles.typography` (raíz) |
| `Body/Link` | `body` | Regular | 1.5 | color `link` / `link-hover` | `styles.elements.link` |
| `Body/Small` | `small` | Regular | 1.5 | — | Tamaño `small` |
| `Body/Caption` | `caption` | Regular | 1 | MAYÚSCULAS | `styles.elements.caption` |
| `Button/LG` | `body` | Regular | 24px (1.5) | — | `styles.elements.button` |
| `Button/SM` | `small` | Regular | 16px | — | Clase `prz-btn--sm` en el bloque Botón |

Botones (componente `Button/Solid` de Figma): LG es el estilo por defecto (fondo `primary-80`, texto `primary-10`); MD es la clase `prz-btn--md` y SM la clase `prz-btn--sm` (clases y no estilos de bloque, para poder combinarlas con «Contorno»). La variante «Color=White» de Button/Outline es `is-style-outline` + `prz-btn--white`. `Button/Outline` es el estilo `outline` del bloque Botón: borde de 1px y texto `primary-80`, sin fondo. Display y Body/Big viven en `styles/blocks/display.json` y `styles/blocks/big.json`.

Interlineados como tokens: `custom.line-height.tiny` = 1, `custom.line-height.headings` = 1.2, `custom.line-height.normal` = 1.5. Interletraje 0 en todos.


## Radios (`0. Primitives` → `border/*`)

| Figma | px | `custom.border-radius` | CSS |
| --- | --- | --- | --- |
| `border/radius-0` | 0 | `0` | `--wp--custom--border-radius--0` |
| `border/radius-025` | 4 | `025` | `--wp--custom--border-radius--025` |
| `border/radius-05` | 8 | `05` | `--wp--custom--border-radius--05` |
| `border/radius-1` | 16 | `1` | `--wp--custom--border-radius--1` |
| `border/radius-1,5` | 24 | `1-5` | `--wp--custom--border-radius--1-5` |
| `border/radius-2` | 32 | `2` | `--wp--custom--border-radius--2` |
| `border/radius-rounded` | 999 | `rounded` | `--wp--custom--border-radius--rounded` |

## Sombras (estilos de efecto)

| Figma | Valor | Slug | CSS |
| --- | --- | --- | --- |
| `Shadow/SM` | `0 2px 4px rgba(0,0,0,.08)` | `sm` | `--wp--preset--shadow--sm` |
| `Shadow/MD` | `0 8px 16px rgba(0,0,0,.15)` | `md` | `--wp--preset--shadow--md` |
| `Shadow/LG` | `0 16px 48px rgba(0,0,0,.17)` | `lg` | `--wp--preset--shadow--lg` |

## Tokens de componente (`4. Tokens`)

| Figma | Alias de | `theme.json` | CSS |
| --- | --- | --- | --- |
| `Button/background-color-button` | `Primary/80` | `custom.button.background` | `--wp--custom--button--background` |
| (texto de `Button/Solid` en Figma) | `Primary/10` | `custom.button.text` | `--wp--custom--button--text` |
| `Button/border-radius-button` | `border/radius-05` | `custom.button.radius` | `--wp--custom--button--radius` |
| `Card/background-color-card` | `Primary/primary` | `custom.card.background` | `--wp--custom--card--background` |
| `Card/border-radius-card` | `border/radius-1,5` | `custom.card.radius` | `--wp--custom--card--radius` |
| `Card/overlay-card-image` | `Neutral/Black` al 40% | `custom.card.overlay` | `--wp--custom--card--overlay` |
| `Tag/background-color-tag` | `Primary/10` | `custom.tag.background` | `--wp--custom--tag--background` |
| `Tag/border-radius-tag` | `border/radius-rounded` | `custom.tag.radius` | `--wp--custom--tag--radius` |
| `Form/border-radius-input` | `border/radius-05` | `custom.form.radius-input` | `--wp--custom--form--radius-input` |
| `Form/border-radius-checkbox` | `border/radius-0` | `custom.form.radius-checkbox` | `--wp--custom--form--radius-checkbox` |
| `project-name` | «PRZ» | Nombre del theme | — |

Los tokens de componente apuntan a la variable del primitivo (`var(--wp--preset--color--primary-80)`), nunca al hex, para que un cambio de paleta se propague igual que en Figma.

## Mantener la equivalencia

1. Un cambio de valor se hace primero en Figma.
2. Se actualiza la tabla de este documento.
3. Se actualiza `theme.json` con el mismo slug.
4. Si se añade o renombra un slug, se buscan sus usos en `templates/`, `parts/`, `patterns/` y `sass/`.

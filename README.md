# DCA · Funciones de la web

Plugin de WordPress con las funciones propias de **depasconandres.com** (Depas con Andres).
Se instala y actualiza con Deployer for Git desde este repo. Cada función va en su archivo dentro de `inc/`;
el archivo principal `dca-funciones.php` los carga todos.

| Archivo | Qué hace | Desde |
|---|---|---|
| `inc/sin-website-schema-seopress.php` | Quita el JSON-LD "WebSite" de SEOPress en la portada (queda solo el de Andrés) | 11-dic-2026 |
| `inc/redirecciones-bio.php` | `/ig`, `/tiktok`, `/youtube`, `/fb` → inicio con `utm_source=<red>&utm_medium=bio` (302) | 12-dic-2026 |
| `inc/alquilar-departamento.php` | 301 `/quieroalquilarmidepartamento/` → `/alquilar-departamento/` (conserva parámetros) + og:type `website` en esa página | 13-dic-2026 |
| `inc/llms-txt.php` + `inc/llms.txt` | Sirve `/llms.txt` con el texto de Andrés (repo inicio) en vez del de SEOPress | 13-dic-2026 |

Para agregar una función: nuevo archivo en `inc/`, subir la versión en `dca-funciones.php` y actualizar desde Deployer for Git.
Antes se llamaba `dca-sin-website-schema-seopress`.

[English](README.md) · [Português (Brasil)](README.pt-BR.md) · **Español**

# wordpress-security-tips

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

Un conjunto de fragmentos de código para proteger un sitio WordPress:
reglas de `.htaccess`, funciones para `functions.php` y reglas de WAF para
sitios detrás de Cloudflare. Todo es copiar y pegar, sin plugin.

Creado y mantenido por [Lucas Ferraz](https://lucasferraz.com), especialista en SEO y Generative Engine Optimization en Brasil, bajo la licencia MIT. Para citarlo, usa **Cite this repository** en GitHub (`CITATION.cff`).

## De un vistazo

| | |
|---|---|
| Qué es | Fragmentos de código de seguridad para WordPress (`.htaccess`, `functions.php` y reglas de WAF de Cloudflare) |
| Para quién es | Dueños de sitios WordPress y desarrolladores, también de sitios detrás de Cloudflare |
| Problema que resuelve | Reducir la superficie de ataque de un sitio WordPress con código para copiar y pegar, sin plugin |
| Qué incluye | Bloqueo de XML-RPC, HTTPS forzado, protección contra hotlinking de imágenes, eliminación de la versión del `<head>`, eliminación de `X-Pingback`, reglas de WAF contra escáneres, inyección SQL y XSS |
| Requisitos | Apache con `mod_rewrite` y `mod_headers` para algunas directivas del `.htaccess`, Cloudflare para las reglas de WAF |
| Limitaciones | Fragmentos para adaptar a cada entorno, no un plugin con actualizaciones automáticas, y sin soporte en todos los hostings |
| Licencia | MIT |
| Autor | [Lucas Ferraz](https://lucasferraz.com) ([ORCID](https://orcid.org/0009-0004-1265-7226)), fundador de [Lucas Ferraz SEO](https://lucasferrazseo.com), agencia de SEO y GEO con sede en Belo Horizonte, Brasil, que atiende a empresas de todo Brasil y a brasileños con empresa en cualquier país |
| Cómo citar | `Cite this repository` (`CITATION.cff`) |

## Contenido

- [De un vistazo](#de-un-vistazo)
- [Archivos](#archivos)
- [Uso](#uso)
- [Preguntas frecuentes](#preguntas-frecuentes)
- [Limitaciones](#limitaciones)
- [Más información](#más-información)
- [Repositorios relacionados](#repositorios-relacionados)
- [Cómo contribuir](#cómo-contribuir)
- [Autor](#autor)
- [Licencia](#licencia)

## Archivos

- **`htaccess.txt`**: bloquea `xmlrpc.php`, fuerza HTTPS y bloquea el
  hotlinking de imágenes (otros dominios que usan tus imágenes sin
  permiso), entre otras reglas.
- **`functions.php`**: quita la información de la versión de WordPress del
  `<head>`, desactiva XML-RPC, quita el encabezado `X-Pingback` y hace
  otras reducciones de la superficie de ataque.
- **`cloudflare rules.txt`**: dos reglas de WAF (Web Application Firewall)
  listas para pegar en Cloudflare. Una bloquea user agents y firmas de
  escáneres conocidos (incluidas las firmas del escáner RDP BlueKeep y de
  masscan, y el user agent AhrefsBot 7.0). La otra bloquea intentos comunes
  de inyección SQL y XSS en la query string.

## Uso

### htaccess.txt

1. Abre el `.htaccess` de tu sitio (raíz de WordPress).
2. Pega el contenido de `htaccess.txt`, idealmente justo después de las
   reglas predeterminadas de WordPress (`# BEGIN WordPress` /
   `# END WordPress`). Deja fuera la primera línea del archivo
   (`htaccess`), que es solo una etiqueta y no es una directiva válida.
3. En la sección de protección contra hotlinking, reemplaza
   `YOUR-WEBSITE.com` por tu dominio real.
4. Prueba el sitio después de guardar. Una regla mal pegada puede causar un
   error 500.

### functions.php

Copia los bloques de funciones en el `functions.php` de tu tema (o del tema
hijo). Cada bloque es independiente; no hace falta usarlos todos.

### cloudflare rules.txt

En el panel de Cloudflare, ve a **Security → WAF → Create Rule**. Pega la
expresión de cada regla (el archivo ya usa el formato de expresiones de
Cloudflare) y define la acción como **Block**.

## Preguntas frecuentes

**¿Esto reemplaza un plugin de seguridad (Wordfence, Sucuri, etc.)?**
No. Es una capa extra, barata y sin plugin. Es útil junto a un plugin de
seguridad, no en lugar de uno.

**¿Necesito saber programar para usarlo?**
Para `.htaccess` y Cloudflare, no: es copiar y pegar. Para
`functions.php`, entender lo básico de PHP ayuda a adaptarlo a tu tema.

**¿Estas reglas de Cloudflare pueden bloquear a personas reales por error?**
Pueden causar falsos positivos en casos poco frecuentes (por ejemplo, una
query string legítima que contiene `%40`, una "@" codificada). Revisa el
registro de eventos del WAF después de activarlas.

## Limitaciones

Fragmentos de código para adaptar a tu entorno. No es un plugin con
actualizaciones automáticas y no es compatible con todos los hostings
(algunas directivas de `.htaccess` requieren Apache con `mod_rewrite` y
`mod_headers` activados).

## Más información

Estas páginas explican el tema con más detalle. Están escritas en portugués de Brasil.

- [O que fazer com o site invadido nas primeiras horas](https://lucasferrazseo.com/blog/sites-para-empresas/site-invadido/) (artículo del blog de Lucas Ferraz SEO): el orden de los pasos después de que hackean un sitio: copia, contraseñas, puerta de entrada, limpieza y revisión en Search Console.
- [Site não seguro e como tirar o aviso do navegador](https://lucasferrazseo.com/blog/sites-para-empresas/site-nao-seguro/) (artículo del blog de Lucas Ferraz SEO): las tres causas del aviso de sitio no seguro en el navegador y cómo corregir cada una.
- [O que é certificado SSL?](https://lucasferrazseo.com/glossario/certificado-ssl/) (entrada del glosario de Lucas Ferraz SEO): qué es un certificado SSL, sus tipos y su validez.

## Repositorios relacionados

Otros repositorios de código abierto del mismo autor:

- [wordpress-functions](https://github.com/LucasFerrazSEO/wordpress-functions): Funciones y recursos para añadir al functions.php del tema de WordPress.
- [facilitated-routines-wordpress-plugin](https://github.com/LucasFerrazSEO/facilitated-routines-wordpress-plugin): Plugin de WordPress que automatiza tareas repetitivas.
- [privacy-policy-disclaimer-without-wordpress-plugin](https://github.com/LucasFerrazSEO/privacy-policy-disclaimer-without-wordpress-plugin): Aviso de privacidad y cookies para WordPress sin plugin.
- [ai-bots-list](https://github.com/LucasFerrazSEO/ai-bots-list): Lista versionada de crawlers de IA (búsqueda y entrenamiento) con verificador de robots.txt.
- [website-seo-geo-checklists](https://github.com/LucasFerrazSEO/website-seo-geo-checklists): 20 checklists verificables (307 ítems) para crear y mantener sitios web, cada ítem enlazado a la documentación primaria.

## Cómo contribuir

Los informes de errores y las sugerencias son bienvenidos a través de [GitHub Issues](https://github.com/LucasFerrazSEO/wordpress-security-tips/issues).

## Autor

[Lucas Ferraz](https://lucasferraz.com) es especialista en SEO, desarrollo de sitios web y Generative Engine Optimization y fundador de [Lucas Ferraz SEO](https://lucasferrazseo.com). ORCID: [0009-0004-1265-7226](https://orcid.org/0009-0004-1265-7226).

## Licencia

MIT. Ver [LICENSE](LICENSE).

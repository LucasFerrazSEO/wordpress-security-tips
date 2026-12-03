[English](README.md) · [Português (Brasil)](README.pt-BR.md) · **Español**

# wordpress-security-tips

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

Un conjunto de fragmentos de código para proteger un sitio WordPress
(reglas de `.htaccess`, funciones para `functions.php` y reglas de WAF para
sitios detrás de Cloudflare) y una
[línea base de seguridad para 2026](SECURITY-BASELINE.es.md) con TLS
poscuántico, encabezados de seguridad, 2FA y passkeys, actualizaciones,
copias de seguridad y los pasos equivalentes para Joomla y Drupal. Cada
recomendación cita una fuente primaria con su año. Todo es copiar y pegar,
sin plugin.

Creado y mantenido por [Lucas Ferraz](https://lucasferraz.com), especialista en SEO y Generative Engine Optimization en Brasil, bajo la licencia MIT. Para citarlo, usa **Cite this repository** en GitHub (`CITATION.cff`).

## De un vistazo

| | |
|---|---|
| Qué es | Fragmentos de código de seguridad para WordPress (`.htaccess`, `functions.php` y reglas de WAF de Cloudflare) y una línea base de seguridad con fuentes para WordPress y otros CMS |
| Para quién es | Dueños de sitios WordPress y desarrolladores, quienes administran sitios en Joomla o Drupal, sitios detrás de Cloudflare |
| Problema que resuelve | Reducir la superficie de ataque de un sitio WordPress con código para copiar y pegar, sin plugin |
| Qué incluye | Intercambio de claves poscuántico en TLS (X25519MLKEM768), encabezados de seguridad de OWASP, 2FA y passkeys, bloqueo de XML-RPC y de la enumeración de usuarios, sin PHP en las subidas, WAF y limitación de tasa, copias de seguridad |
| Requisitos | Apache 2.4 con `mod_rewrite` y `mod_headers` para los archivos `.htaccess`, Cloudflare para las reglas de WAF, PHP para las pruebas |
| Limitaciones | Reduce la superficie de ataque, pero no puede hacer que un sitio sea inmune a los ataques, y cada fragmento debe probarse en una copia de staging |
| Licencia | MIT |
| Versión | 1.0.0 (2026-12-03) |
| Autor | [Lucas Ferraz](https://lucasferraz.com) ([ORCID](https://orcid.org/0009-0004-1265-7226)), fundador de [Lucas Ferraz SEO](https://lucasferrazseo.com), agencia de SEO y GEO con sede en Belo Horizonte, Brasil, que atiende a empresas de todo Brasil y a brasileños con empresa en cualquier país |
| Cómo citar | `Cite this repository` (`CITATION.cff`) |

## Contenido

- [De un vistazo](#de-un-vistazo)
- [Línea base de seguridad (2026)](#línea-base-de-seguridad-2026)
- [Archivos](#archivos)
- [Uso](#uso)
- [Preguntas frecuentes](#preguntas-frecuentes)
- [Limitaciones](#limitaciones)
- [Más información](#más-información)
- [Repositorios relacionados](#repositorios-relacionados)
- [Cómo contribuir](#cómo-contribuir)
- [Autor](#autor)
- [Licencia](#licencia)

## Línea base de seguridad (2026)

[SECURITY-BASELINE.es.md](SECURITY-BASELINE.es.md) es una lista de
verificación de 13 controles, cada uno con dónde vive (CDN, servidor, CMS
o hosting), qué hacer y una fuente primaria con su año: intercambio de
claves poscuántico en TLS, HTTPS y HSTS, encabezados de seguridad,
actualizaciones, PHP con soporte, 2FA y passkeys, mínimo privilegio,
permisos de archivos y subidas, secretos, copias de seguridad, WAF y
limitación de tasa, XML-RPC y enumeración de usuarios. Termina con una
comparación entre WordPress, Joomla y Drupal.

Se revisó después de la declaración conjunta del 2 de diciembre de 2026
en la que Amazon, Anthropic, Apple, Cloudflare, Google, Microsoft, OpenAI
y Oracle apoyaron la orientación del gobierno de los Estados Unidos de
migrar a los estándares de criptografía poscuántica del NIST.

## Archivos

- **`SECURITY-BASELINE.md`**: la lista de verificación con fuentes descrita
  arriba, también en portugués y español.
- **`htaccess.txt`**: reglas para Apache 2.4 que bloquean `xmlrpc.php` y
  archivos sensibles, bloquean el acceso directo a archivos de WordPress
  que solo deben incluirse, fuerzan HTTPS, envían los encabezados de
  seguridad de OWASP y bloquean el hotlinking de imágenes (otros dominios
  que usan tus imágenes sin permiso).
- **`uploads-htaccess.txt`**: bloquea la ejecución de PHP en
  `wp-content/uploads/`.
- **`functions.php`**: quita la versión de WordPress del `<head>` y de las
  URL de los recursos del núcleo, desactiva XML-RPC y los pingbacks, usa un
  único mensaje de error de inicio de sesión, oculta a los visitantes los
  endpoints de usuarios de la REST API y los escaneos con `?author=N`, y
  quita el encabezado `X-Pingback`.
- **`tests/test-functions.php`**: comprueba la lógica de `functions.php`
  con las funciones de WordPress simuladas (`php tests/test-functions.php`).
- **`CHANGELOG.md`**: qué cambió en cada versión.
- **`cloudflare rules.txt`**: dos reglas de WAF (Web Application Firewall)
  listas para pegar en Cloudflare. Una bloquea user agents y firmas de
  escáneres conocidos (incluidas las firmas del escáner RDP BlueKeep y de
  masscan, y el user agent AhrefsBot 7.0). La otra bloquea intentos comunes
  de inyección SQL y XSS en la query string.

## Uso

### htaccess.txt

1. Abre el `.htaccess` de tu sitio (raíz de WordPress).
2. Pega el contenido de `htaccess.txt` encima de la línea
   `# BEGIN WordPress`. Las reglas de reescritura pegadas después del
   bloque de WordPress no se ejecutan para entradas y páginas.
3. La sección de protección contra hotlinking viene comentada. Para
   usarla, reemplaza `YOUR-WEBSITE\.com` por tu dominio real y borra el
   `#` al inicio de cada línea.
4. Prueba el sitio después de guardar. Una regla mal pegada puede causar un
   error 500.
5. Si tu CDN o un plugin ya envía encabezados de seguridad, conserva solo
   una fuente.

### uploads-htaccess.txt

Guárdalo como `wp-content/uploads/.htaccess`. Las imágenes y los demás
archivos multimedia siguen funcionando; los archivos PHP de esa carpeta
dejan de ejecutarse.

### functions.php

Copia los bloques de funciones en el `functions.php` de tu tema hijo, o
guarda el archivo como `wp-content/mu-plugins/security-tips.php` para que
siga funcionando después de un cambio de tema. Cada bloque es
independiente; no hace falta usarlos todos. El bloque de XML-RPC rompe
Jetpack y la aplicación móvil de WordPress.

### cloudflare rules.txt

En el panel de Cloudflare, ve a **Security → WAF → Create Rule**. Activa
primero el Free Managed Ruleset y una regla de limitación de tasa para
`/wp-login.php`. Luego pega la expresión de cada regla (el archivo ya usa
el formato de expresiones de Cloudflare), empieza con la acción **Log** o
**Managed Challenge** y cambia a **Block** después de leer los eventos del
WAF.

## Preguntas frecuentes

**¿Qué debe hacer el dueño de un sitio con respecto a la criptografía poscuántica?**
Comprobar que TLS 1.3 con el sitio pueda usar el intercambio de claves
híbrido X25519MLKEM768. Detrás de Cloudflare ya está activado para los
navegadores que lo admiten; en tu propio servidor viene con OpenSSL 3.5 o
posterior. Nada cambia en el CMS. El punto 1 de la
[línea base de seguridad](SECURITY-BASELINE.es.md) tiene las fuentes y un
comando de prueba.

**¿Esto hace que mi sitio sea seguro?**
Ninguna lista de verificación hace que un sitio sea inmune a los ataques.
Estos controles reducen la superficie de ataque y el daño de un incidente;
las actualizaciones, la 2FA y las copias de seguridad probadas importan más
que cualquier fragmento por sí solo.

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
actualizaciones automáticas y no es compatible con todos los hostings (los
archivos `.htaccess` requieren Apache 2.4 con `mod_rewrite` y
`mod_headers`; nginx necesita reglas equivalentes). Las pruebas comprueban
la lógica de los fragmentos con funciones simuladas, no el comportamiento
dentro de una instalación real de WordPress. La línea base refleja las
fuentes leídas el 3 de diciembre de 2026; las versiones y las fechas
cambian, así que revisa la fuente enlazada antes de actuar. Ningún
conjunto de controles hace que un sitio sea inmune a los ataques.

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

[English](SECURITY-BASELINE.md) · [Português (Brasil)](SECURITY-BASELINE.pt-BR.md) · **Español**

# Línea base de seguridad para WordPress y CMS (2026)

Una lista de verificación de prácticas de seguridad actuales para quienes administran un sitio WordPress, con los pasos equivalentes para Joomla y Drupal. Cada punto indica dónde vive el control (CDN, servidor, CMS o hosting), qué hacer y qué fuente primaria lo respalda, con el año.

Revisado el 3 de diciembre de 2026 por [Lucas Ferraz](https://lucasferraz.com) ([ORCID](https://orcid.org/0009-0004-1265-7226)).

Ninguna lista de verificación, plugin o servicio hace que un sitio sea inmune a los ataques. Estos controles reducen la superficie de ataque y el daño de un incidente. Prueba cada cambio primero en una copia de staging y conserva una copia de seguridad que ya hayas restaurado al menos una vez.

## Por qué se revisó en diciembre de 2026

El 2 de diciembre de 2026, Amazon, Anthropic, Apple, Cloudflare, Google, Microsoft, OpenAI y Oracle publicaron una declaración conjunta en apoyo a la orientación del gobierno de los Estados Unidos de migrar cuanto antes a los estándares de criptografía poscuántica (PQC) del NIST ([declaración conjunta, 2026](https://openai.com/index/joint-statement-post-quantum-cryptography/); [declaración de CISA, ONCD y NSA, 2026](https://www.cisa.gov/news-events/news/joint-statement-recent-advances-cryptographic-and-cybersecurity-capabilities)). Para el dueño de un sitio, la parte práctica es el intercambio de claves TLS entre los visitantes y el sitio, que se trata en el punto 1. Los demás puntos son la línea base que todavía decide la mayoría de los incidentes.

## Contenido

- [La línea base de un vistazo](#la-línea-base-de-un-vistazo)
- [1. Intercambio de claves poscuántico en TLS](#1-intercambio-de-claves-poscuántico-en-tls)
- [2. HTTPS en todo el sitio y HSTS](#2-https-en-todo-el-sitio-y-hsts)
- [3. Encabezados de seguridad](#3-encabezados-de-seguridad)
- [4. Actualizaciones y código sin uso](#4-actualizaciones-y-código-sin-uso)
- [5. Una versión de PHP con soporte](#5-una-versión-de-php-con-soporte)
- [6. Autenticación de dos factores y passkeys](#6-autenticación-de-dos-factores-y-passkeys)
- [7. Cuentas y mínimo privilegio](#7-cuentas-y-mínimo-privilegio)
- [8. Permisos de archivos, edición de archivos y subidas](#8-permisos-de-archivos-edición-de-archivos-y-subidas)
- [9. Secretos y configuración](#9-secretos-y-configuración)
- [10. Copias de seguridad que ya restauraste](#10-copias-de-seguridad-que-ya-restauraste)
- [11. WAF y limitación de tasa](#11-waf-y-limitación-de-tasa)
- [12. XML-RPC](#12-xml-rpc)
- [13. REST API y enumeración de usuarios](#13-rest-api-y-enumeración-de-usuarios)
- [Joomla y Drupal lado a lado](#joomla-y-drupal-lado-a-lado)
- [Fuentes](#fuentes)

## La línea base de un vistazo

| # | Control | Dónde vive | Archivo del repositorio |
|---|---|---|---|
| 1 | Intercambio de claves poscuántico híbrido (X25519MLKEM768) en TLS 1.3 | CDN o servidor web | ninguno (configuración del servidor) |
| 2 | Redirección a HTTPS y HSTS | CDN o servidor web | `htaccess.txt` |
| 3 | Encabezados de seguridad | CDN o servidor web | `htaccess.txt` |
| 4 | Actualización del núcleo, plugins y temas, código sin uso eliminado | CMS | ninguno |
| 5 | Rama de PHP con soporte | Hosting | ninguno |
| 6 | Autenticación de dos factores, passkeys donde estén disponibles | CMS | ninguno |
| 7 | Cuentas con el mínimo privilegio necesario | CMS | ninguno |
| 8 | Permisos de archivos, sin editor de archivos, sin PHP en las subidas | Servidor y CMS | `uploads-htaccess.txt` |
| 9 | Secretos fuera del código y de los repositorios, rotados después de incidentes | Configuración del CMS | ninguno |
| 10 | Copias de seguridad offline, cifradas y probadas | Hosting o servicio de copias de seguridad | ninguno |
| 11 | Reglas administradas de WAF y limitación de tasa en el inicio de sesión | CDN o WAF | `cloudflare rules.txt` |
| 12 | XML-RPC desactivado cuando ningún cliente lo usa | Servidor, WAF o CMS | `htaccess.txt`, `functions.php` |
| 13 | Menos enumeración de usuarios para los visitantes | CMS | `functions.php` |

## 1. Intercambio de claves poscuántico en TLS

**Qué hacer:** asegúrate de que la conexión TLS 1.3 con tu sitio pueda usar el intercambio de claves híbrido X25519MLKEM768, que combina el X25519 clásico con ML-KEM, el estándar poscuántico de encapsulamiento de claves.

- El NIST publicó los tres estándares poscuánticos el 13 de agosto de 2024. FIPS 203 es ML-KEM (establecimiento de claves), FIPS 204 es ML-DSA y FIPS 205 es SLH-DSA (ambos de firma digital) ([NIST, 2024](https://csrc.nist.gov/pubs/fips/203/final));
- el NIST IR 8547, definitivo desde octubre de 2026, marca el establecimiento de claves y las firmas con RSA y curvas elípticas como obsoletos después de 2030 y no permitidos después de 2035 ([NIST, 2026](https://csrc.nist.gov/pubs/ir/8547/final));
- la Executive Order 14412 fija el plazo federal de los Estados Unidos para el establecimiento de claves poscuántico en sistemas de alto valor en el 31 de diciembre de 2030, un año antes del plazo para las firmas ([Casa Blanca, 2026](https://www.whitehouse.gov/presidential-actions/2026/06/securing-the-nation-against-advanced-cryptographic-attacks/)).

**Detrás de Cloudflare:** los sitios y las API servidos por TLS 1.3 admiten el acuerdo de claves poscuántico híbrido desde octubre de 2022, y la conexión solo es poscuántica cuando el navegador del visitante también lo admite. Entre Cloudflare y tu servidor, la opción "Automatic key exchange" viene activada por defecto y prefiere el poscuántico cuando el origen lo admite. El modo estricto "Post-quantum hybrid" devuelve el error 525 si el origen no lo admite, así que actívalo solo después de probar el origen ([documentación de Cloudflare, 2026](https://developers.cloudflare.com/ssl/post-quantum-cryptography/); [del borde al origen, 2026](https://developers.cloudflare.com/ssl/post-quantum-cryptography/pqc-to-origin/)). Otras CDN documentan esto en su propia configuración de TLS.

**En tu propio servidor:** OpenSSL 3.5.0 (abril de 2025) cambió los key shares predeterminados de TLS para ofrecer X25519MLKEM768 y X25519 ([OpenSSL, 2025](https://openssl-library.org/news/openssl-3.5-notes)). Nginx con el valor predeterminado `ssl_ecdh_curve auto;` usa la lista integrada de OpenSSL ([documentación de nginx](https://nginx.org/en/docs/http/ngx_http_ssl_module.html#ssl_ecdh_curve)). Si tu configuración define una lista explícita de grupos (`ssl_ecdh_curve` en nginx, `SSLOpenSSLConfCmd Groups` en Apache), pon X25519MLKEM768 primero y conserva X25519 como respaldo; luego prueba en staging. En un hosting compartido, pregunta al proveedor si su terminador TLS usa OpenSSL 3.5 o posterior, u otra biblioteca con X25519MLKEM768.

**Cómo probarlo:** con OpenSSL 3.5 o posterior en tu computadora, ejecuta `openssl s_client -connect example.com:443 -groups X25519MLKEM768` y comprueba que el handshake se complete. Cloudflare sugiere `bssl client -connect <origin>:443 -curves X25519MLKEM768` para el origen. La compatibilidad de clientes que lista Cloudflare incluye Chrome 131+, Firefox 132+ en escritorio y Safari 26+ ([tabla de compatibilidad de Cloudflare, 2026](https://developers.cloudflare.com/ssl/post-quantum-cryptography/pqc-support/)).

**Certificados:** por ahora no hay nada que cambiar en un sitio típico. Cloudflare trata las firmas ML-DSA como opcionales, con configuración manual en OpenSSL 3.5.0 o posterior y TLS 1.3 ([Cloudflare, 2026](https://developers.cloudflare.com/ssl/post-quantum-cryptography/pqc-to-origin/)).

Este punto es igual para WordPress, Joomla, Drupal o cualquier otro CMS, porque TLS termina en la CDN o en el servidor web, antes de que se ejecute el CMS.

## 2. HTTPS en todo el sitio y HSTS

**Qué hacer:** redirige toda solicitud HTTP a HTTPS y envía `Strict-Transport-Security`.

- OWASP recomienda HSTS y advierte que, con una duración larga, un certificado vencido o revocado deja fuera a los usuarios legítimos hasta que termine el max-age ([OWASP HTTP Headers Cheat Sheet, consultado en 2026](https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html));
- empieza con un max-age corto (300 segundos), auméntalo paso a paso hasta un año (31536000) y agrega `includeSubDomains` solo cuando todos los subdominios sirvan HTTPS ([hstspreload.org, consultado en 2026](https://hstspreload.org/));
- deja `preload` fuera, salvo que tengas un motivo para usarlo. hstspreload.org dice que no se recomienda la precarga y que la eliminación de la lista puede tardar meses en llegar a los usuarios ([hstspreload.org, consultado en 2026](https://hstspreload.org/)).

WordPress también recomienda HTTPS en sus requisitos ([requisitos de WordPress, consultado en 2026](https://wordpress.org/about/requirements/)). El archivo `htaccess.txt` de este repositorio incluye la redirección y un encabezado HSTS sin `preload`.

## 3. Encabezados de seguridad

**Qué hacer:** envía estos encabezados de respuesta desde un solo lugar (CDN, servidor o plugin), siguiendo el OWASP HTTP Headers Cheat Sheet ([OWASP, consultado en 2026](https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html)).

- **`X-Content-Type-Options`:** `nosniff`;
- **`X-XSS-Protection`:** `0`, o no lo envíes. El encabezado está obsoleto y puede crear problemas de XSS en sitios que de otro modo serían seguros ([MDN, consultado en 2026](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/X-XSS-Protection));
- **clickjacking:** `Content-Security-Policy: frame-ancestors 'self'`, más `X-Frame-Options: SAMEORIGIN` para navegadores antiguos;
- **`Referrer-Policy`:** `strict-origin-when-cross-origin`;
- **`Permissions-Policy`:** desactiva las funciones que el sitio no usa, por ejemplo `camera=(), microphone=(), geolocation=()`;
- **`Cross-Origin-Opener-Policy`:** `same-origin`, después de comprobar que las ventanas emergentes de inicio de sesión y de pago siguen funcionando;
- **`Server` y `X-Powered-By`:** elimínalos o haz que no revelen información;
- **Content-Security-Policy completa:** depende de los scripts de cada sitio. Empieza con `Content-Security-Policy-Report-Only` y aplícala solo después de leer los informes ([OWASP Secure Headers Project, consultado en 2026](https://secure-headers-project.owasp.org/response-headers/)).

Las versiones anteriores de este repositorio enviaban `X-XSS-Protection: 1; mode=block`. La versión 1.0.0 envía `0`, como recomienda OWASP.

## 4. Actualizaciones y código sin uso

**Qué hacer:** actualiza el núcleo del CMS, los plugins, los temas y las extensiones en cuanto salga una versión de seguridad, y elimina lo que no se usa. Las fallas en la cadena de suministro de software son la categoría A03 del OWASP Top 10:2025 ([OWASP, 2025](https://top10.owasp.org/2025)).

- **WordPress:** las versiones menores del núcleo, que incluyen correcciones de mantenimiento y de seguridad, se actualizan automáticamente por defecto ([Upgrading WordPress, consultado en 2026](https://developer.wordpress.org/advanced-administration/upgrade/upgrading/)). Desde WordPress 5.5, los administradores pueden activar las actualizaciones automáticas plugin por plugin y tema por tema ([documentación de WordPress, 2020](https://wordpress.org/documentation/article/plugins-themes-auto-updates/)). La guía de hardening pide la versión más reciente, descargada solo de wordpress.org ([hardening de WordPress, 2026](https://developer.wordpress.org/advanced-administration/security/hardening/));
- **Joomla:** las versiones 6.2.2 y 5.4.12 salieron el 1 de diciembre de 2026 como versiones de seguridad, con la instrucción de actualizar de inmediato ([noticias de versiones de Joomla, 2026](https://www.joomla.org/announcements/release-news.html));
- **Drupal:** Drupal 10 llega al fin de su vida útil el 9 de diciembre de 2026, así que los sitios que siguen en esa versión deben pasar a Drupal 11 ([calendario de versiones de Drupal, 2026](https://www.drupal.org/about/core/policies/core-release-cycles/schedule)). Los avisos del núcleo de noviembre de 2026 incluyeron una falla altamente crítica reportada como explotada activamente ([avisos de seguridad de Drupal, 2026](https://www.drupal.org/security)).

## 5. Una versión de PHP con soporte

**Qué hacer:** usa una rama de PHP que todavía reciba correcciones de seguridad.

- PHP 8.2 recibe correcciones de seguridad hasta el 31 de diciembre de 2026. PHP 8.3 tiene cobertura hasta el 31 de diciembre de 2027, 8.4 hasta el 31 de diciembre de 2028 y 8.5 hasta el 31 de diciembre de 2029 ([versiones con soporte en php.net, 2026](https://www.php.net/supported-versions.php));
- WordPress recomienda PHP 8.3 o posterior y dice que PHP 7.4 todavía funciona, pero llegó al fin de su vida útil ([requisitos de WordPress, consultado en 2026](https://wordpress.org/about/requirements/)). La tabla de compatibilidad del núcleo lista de PHP 8.1 a 8.5 como compatibles con WordPress 7.1 ([compatibilidad de PHP de WordPress, 2026](https://make.wordpress.org/core/handbook/references/php-compatibility-and-wordpress-versions/));
- en Joomla y Drupal, revisa la página de requisitos de la versión que usas antes de cambiar de PHP.

## 6. Autenticación de dos factores y passkeys

**Qué hacer:** exige un segundo factor en toda cuenta que pueda publicar o cambiar la configuración, y prefiere las passkeys (WebAuthn) donde el CMS las admita.

- OWASP dice que la autenticación multifactor es, con diferencia, la mejor defensa contra la mayoría de los ataques relacionados con contraseñas, y que las passkeys pueden ofrecer MFA resistente al phishing, mientras que los códigos de un solo uso (TOTP) todavía pueden robarse mediante phishing ([OWASP Authentication Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html); [OWASP MFA Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Multifactor_Authentication_Cheat_Sheet.html), consultado en 2026);
- NIST SP 800-63B-4 exige que los verificadores en AAL2 ofrezcan al menos una opción resistente al phishing y agrega requisitos para los autenticadores sincronizables, como las passkeys sincronizadas ([NIST, 2025](https://pages.nist.gov/800-63-4/sp800-63b.html));
- CISA publicó una guía sobre MFA resistente al phishing que nombra FIDO/WebAuthn y PKI como las implementaciones ([CISA, 2022](https://www.cisa.gov/news-events/alerts/2022/10/31/cisa-releases-guidance-phishing-resistant-and-numbers-matching)).

**WordPress:** el núcleo no trae un segundo factor integrado. El plugin Two Factor agrega TOTP, códigos por correo electrónico y códigos de respaldo, y sus preguntas frecuentes remiten al plugin aparte "Two-Factor Provider: WebAuthn" para las passkeys ([Two Factor](https://wordpress.org/plugins/two-factor/); [Two-Factor Provider: WebAuthn](https://wordpress.org/plugins/two-factor-provider-webauthn/), ambos actualizados en 2026).

**Joomla:** Joomla documenta la autenticación multifactor integrada y el inicio de sesión sin contraseña con WebAuthn, que requiere HTTPS ([documentación de MFA de Joomla](https://docs.joomla.org/J4.x:Multi-factor_Authentication); [documentación de WebAuthn](https://docs.joomla.org/WebAuthn_Passwordless_Login)).

**Drupal:** el módulo TFA agrega TOTP y HOTP para Drupal 10 y 11 y está cubierto por la política de avisos de seguridad de Drupal ([módulo TFA, 2026](https://www.drupal.org/project/tfa)).

## 7. Cuentas y mínimo privilegio

**Qué hacer:** da a cada persona su propia cuenta con el rol más bajo que le permita hacer su trabajo, elimina las cuentas que nadie usa y evita nombres de usuario predecibles como "admin" ([hardening de WordPress, 2026](https://developer.wordpress.org/advanced-administration/security/hardening/)).

- **Application Passwords de WordPress:** disponibles desde WordPress 5.6, por defecto solo sobre HTTPS. Si ninguna integración las usa, el filtro `wp_is_application_passwords_available` las desactiva ([guía de Application Passwords, 2020](https://make.wordpress.org/core/2020/11/05/application-passwords-integration-guide/)). La línea está en `functions.php`, comentada;
- **Drupal:** protege la cuenta de superusuario y sigue los avisos de seguridad ([Security in Drupal, consultado en 2026](https://www.drupal.org/docs/administering-a-drupal-site/security-in-drupal)).

## 8. Permisos de archivos, edición de archivos y subidas

**Qué hacer:** el servidor web debe escribir solo donde lo necesita, y nada de lo que pueda escribir debe ejecutarse como código.

- **Permisos en WordPress:** directorios 755, archivos 644, `wp-config.php` legible solo por ti y por el servidor (400 o 440), y solo `wp-content` con escritura para el servidor donde haga falta ([hardening de WordPress, 2026](https://developer.wordpress.org/advanced-administration/security/hardening/));
- **editor de archivos de WordPress:** `define( 'DISALLOW_FILE_EDIT', true );` en `wp-config.php` desactiva el editor de temas y plugins del panel. La guía aclara que esto no impide que alguien suba archivos maliciosos (misma fuente);
- **subidas:** OWASP recomienda guardar los archivos subidos fuera del webroot o, dentro de él, solo con permisos de escritura ([OWASP File Upload Cheat Sheet, consultado en 2026](https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html)). El archivo `uploads-htaccess.txt` bloquea la ejecución de PHP en `wp-content/uploads/` en Apache;
- **Drupal:** el servidor web no debería poder modificar los archivos que ejecuta ([Security in Drupal, consultado en 2026](https://www.drupal.org/docs/administering-a-drupal-site/security-in-drupal)).

## 9. Secretos y configuración

**Qué hacer:** mantén las contraseñas, las claves de API y los salts fuera del código del tema y de los repositorios públicos, y rótalos después de cualquier incidente. OWASP describe los secretos escritos directamente en el código fuente como un problema común y recomienda la rotación automatizada de credenciales y claves estáticas ([OWASP Secrets Management Cheat Sheet, consultado en 2026](https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html)).

- **WordPress:** las claves y los salts de `wp-config.php` se pueden generar en el servicio oficial [api.wordpress.org/secret-key/1.1/salt/](https://api.wordpress.org/secret-key/1.1/salt/). Reemplazarlos forma parte de la limpieza después de una intrusión. Nunca hagas commit de `wp-config.php` ni de archivos `.env` en Git;
- **Drupal:** define `trusted_host_patterns` en `settings.php` para evitar la suplantación del encabezado Host. Las solicitudes con un host fuera del patrón reciben HTTP 400 ([configuración de trusted host de Drupal, 2024](https://www.drupal.org/docs/getting-started/installing-drupal/trusted-host-settings)).

## 10. Copias de seguridad que ya restauraste

**Qué hacer:** haz copias de seguridad de los archivos y de la base de datos de forma programada, guarda copias lejos del servidor y prueba la restauración.

- CISA llama a la regla 3-2-1 una pauta confiable (tres copias, dos tipos de soporte, una copia fuera del sitio) y recomienda el cifrado y las copias offline ([CISA, consultado en 2026](https://www.cisa.gov/back-business-data));
- la #StopRansomware Guide de CISA pide copias de seguridad offline y cifradas de los datos críticos y pruebas periódicas de su disponibilidad e integridad ([CISA, 2023](https://www.cisa.gov/stopransomware/ransomware-guide));
- la guía de hardening de WordPress pide copias de seguridad periódicas que incluyan la base de datos ([hardening de WordPress, 2026](https://developer.wordpress.org/advanced-administration/security/hardening/)).

## 11. WAF y limitación de tasa

**Qué hacer:** activa primero las reglas administradas del WAF, luego agrega un límite de tasa a la página de inicio de sesión y solo después agrega reglas personalizadas.

- El Free Managed Ruleset de Cloudflare está disponible en todos los planes, incluido el Free ([reglas administradas del WAF de Cloudflare, 2026](https://developers.cloudflare.com/waf/managed-rules/));
- el plan Free incluye una regla de limitación de tasa, contada por IP en 10 segundos, que puede filtrar por la ruta, lo que sirve para `/wp-login.php` ([reglas de limitación de tasa de Cloudflare, 2026](https://developers.cloudflare.com/waf/rate-limiting-rules/));
- las dos reglas personalizadas de `cloudflare rules.txt` son una capa extra. Buscan texto plano, así que empieza en modo Log o Managed Challenge y lee los eventos antes de bloquear.

## 12. XML-RPC

**Qué hacer:** si ningún cliente usa XML-RPC (Jetpack, la aplicación móvil de WordPress y algunas herramientas de publicación sí lo usan), bloquea `xmlrpc.php` en el servidor o en el WAF.

El filtro `xmlrpc_enabled` solo controla los métodos de XML-RPC que requieren autenticación, así que los pingbacks siguen activos a menos que también se eliminen ([referencia para desarrolladores de WordPress, consultado en 2026](https://developer.wordpress.org/reference/hooks/xmlrpc_enabled/)). El archivo `functions.php` elimina ambos, y `htaccess.txt` bloquea el archivo antes de que se ejecute PHP.

## 13. REST API y enumeración de usuarios

**Qué hacer:** trata el ocultar los nombres de usuario como reducción de ruido, no como protección. Los nombres de usuario también aparecen en los archivos de autor y en los feeds, y el control que detiene los ataques a contraseñas es la MFA (punto 6).

El archivo `functions.php` oculta los endpoints de usuarios de la REST API a los visitantes que no iniciaron sesión y bloquea los escaneos con `?author=N`, mientras el editor de bloques sigue funcionando para los usuarios con sesión iniciada. La referencia de la REST API para usuarios no describe estos endpoints como un riesgo de seguridad ([referencia de la REST API de WordPress, 2026](https://developer.wordpress.org/rest-api/reference/users/)).

## Joomla y Drupal lado a lado

| Control | WordPress | Joomla | Drupal |
|---|---|---|---|
| Versiones de seguridad | Actualizaciones automáticas de versiones menores del núcleo, opcionales para plugins y temas | Noticias de versiones y anuncios de seguridad | Avisos de seguridad en drupal.org/security |
| Versiones actuales (diciembre de 2026) | Última versión (7.1 en la tabla de compatibilidad del núcleo) | 6.2.x y 5.4.x | Drupal 11 (Drupal 10 termina el 9 de diciembre de 2026) |
| Segundo factor | Plugin Two Factor | MFA integrada | Módulo TFA |
| Passkeys (WebAuthn) | Plugin Two-Factor Provider: WebAuthn | Inicio de sesión con WebAuthn integrado (HTTPS) | No aparece en las páginas leídas para esta revisión |
| Endurecimiento de la configuración | `DISALLOW_FILE_EDIT`, claves y salts | No aparece en las páginas leídas para esta revisión | `trusted_host_patterns`, archivos de código de solo lectura |
| TLS, encabezados, WAF, copias de seguridad | Igual que los puntos 1, 2, 3, 10 y 11 | Igual | Igual |

La versión de WordPress proviene de la tabla de compatibilidad de PHP del núcleo, que lista WordPress 7.1 como la versión más reciente ([compatibilidad de PHP de WordPress, 2026](https://make.wordpress.org/core/handbook/references/php-compatibility-and-wordpress-versions/)).

## Fuentes

Todas las páginas se leyeron el 3 de diciembre de 2026. Cuando una página no muestra fecha, la entrada dice "consultado en 2026".

- Declaración conjunta sobre criptografía poscuántica, 2026-12-02: https://openai.com/index/joint-statement-post-quantum-cryptography/
- CISA, ONCD y NSA, Joint Statement on Recent Advances in Cryptographic and Cybersecurity Capabilities, 2026-12-02: https://www.cisa.gov/news-events/news/joint-statement-recent-advances-cryptographic-and-cybersecurity-capabilities
- Executive Order 14412, 2026-06-22: https://www.whitehouse.gov/presidential-actions/2026/06/securing-the-nation-against-advanced-cryptographic-attacks/
- NIST FIPS 203, 204 y 205, 2024-08-13: https://csrc.nist.gov/pubs/fips/203/final, https://csrc.nist.gov/pubs/fips/204/final, https://csrc.nist.gov/pubs/fips/205/final
- NIST IR 8547 (definitivo), octubre de 2026: https://csrc.nist.gov/pubs/ir/8547/final
- CISA Post-Quantum Cryptography Initiative, consultado en 2026: https://www.cisa.gov/quantum
- Documentación de criptografía poscuántica de Cloudflare, 2026: https://developers.cloudflare.com/ssl/post-quantum-cryptography/
- Notas de la versión 3.5 de OpenSSL, 2025: https://openssl-library.org/news/openssl-3.5-notes
- OWASP HTTP Headers Cheat Sheet, consultado en 2026: https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html
- OWASP Top 10:2025: https://top10.owasp.org/2025
- NIST SP 800-63B-4, 2025: https://pages.nist.gov/800-63-4/sp800-63b.html
- Guía de hardening de WordPress, 2026: https://developer.wordpress.org/advanced-administration/security/hardening/
- Versiones con soporte en php.net, 2026: https://www.php.net/supported-versions.php
- CISA, Back up business data, consultado en 2026: https://www.cisa.gov/back-business-data
- Apache HTTP Server 2.4, mod_access_compat (Order, Allow y Deny obsoletos), consultado en 2026: https://httpd.apache.org/docs/2.4/mod/mod_access_compat.html
- Avisos de seguridad y calendario de versiones de Drupal, 2026: https://www.drupal.org/security, https://www.drupal.org/about/core/policies/core-release-cycles/schedule
- Noticias de versiones de Joomla, 2026: https://www.joomla.org/announcements/release-news.html

¿Encontraste un punto desactualizado o una fuente rota? Abre un issue en [GitHub Issues](https://github.com/LucasFerrazSEO/wordpress-security-tips/issues).
